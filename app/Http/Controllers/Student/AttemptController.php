<?php

namespace App\Http\Controllers\Student;

use App\Enums\AnswerValue;
use App\Enums\AttemptStatus;
use App\Http\Controllers\Controller;
use App\Models\AttemptQuestion;
use App\Models\ExamAttempt;
use App\Models\ExamSetting;
use App\Models\Question;
use App\Services\AttemptLifecycle;
use App\Services\NameNormalizer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AttemptController extends Controller
{
    public function __construct(private readonly AttemptLifecycle $lifecycle) {}

    public function entry()
    {
        return view('student.entry');
    }

    public function start(Request $request, NameNormalizer $normalizer)
    {
        $data = $request->validate(['student_name' => ['required', 'string', 'min:2', 'max:120']]);
        $displayName = preg_replace('/\s+/u', ' ', trim($data['student_name'])) ?? trim($data['student_name']);
        $normalized = $normalizer->normalize($displayName);

        [$attempt, $token] = DB::transaction(function () use ($normalized, $displayName) {
            $settings = ExamSetting::query()->lockForUpdate()->first();
            abort_unless($settings && $settings->is_enabled, 403, 'الاختبار غير متاح حالياً.');

            $existing = ExamAttempt::query()
                ->where('normalized_student_name', $normalized)
                ->where('status', '!=', AttemptStatus::Reset->value)
                ->latest('id')->lockForUpdate()->first();

            if ($existing?->status === AttemptStatus::Completed) {
                throw ValidationException::withMessages(['student_name' => 'تم إرسال محاولة بهذا الاسم. يرجى التواصل مع المعلم.']);
            }

            $token = Str::random(64);
            if ($existing) {
                $existing->session_token_hash = hash('sha256', $token);
                $existing->save();
                return [$existing, $token];
            }

            $questions = Question::query()->with('media')->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
            if ($questions->isEmpty()) {
                throw ValidationException::withMessages(['student_name' => 'لم تتم إضافة أسئلة للاختبار بعد.']);
            }

            $now = now();
            $attempt = ExamAttempt::create([
                'student_name' => $displayName,
                'normalized_student_name' => $normalized,
                'session_token_hash' => hash('sha256', $token),
                'status' => AttemptStatus::InProgress,
                'started_at' => $now,
                'original_expires_at' => $now->copy()->addMinutes($settings->duration_minutes),
                'current_expires_at' => $now->copy()->addMinutes($settings->duration_minutes),
            ]);

            foreach ($questions as $question) {
                $attempt->questions()->create([
                    'source_question_id' => $question->id,
                    'question_text_snapshot' => $question->content,
                    'sort_order' => $question->sort_order,
                    'media_snapshot' => $question->media->map(fn ($media) => [
                        'media_type' => $media->media_type,
                        'disk' => $media->disk,
                        'file_path' => $media->file_path,
                        'original_name' => $media->original_name,
                        'mime_type' => $media->mime_type,
                    ])->values()->all(),
                ]);
            }

            return [$attempt, $token];
        });

        $request->session()->regenerate();
        $request->session()->put('student_attempt_token', $token);
        $request->session()->put('student_current_index', 0);

        return redirect()->route('student.attempt');
    }

    public function show(Request $request)
    {
        $attempt = $this->boundAttempt($request);
        $attempt = $this->lifecycle->refreshExpiry($attempt);
        return view('student.attempt', ['state' => $this->statePayload($request, $attempt)]);
    }

    public function state(Request $request): JsonResponse
    {
        $attempt = $this->lifecycle->refreshExpiry($this->boundAttempt($request));
        return response()->json($this->statePayload($request, $attempt));
    }

    public function answer(Request $request): JsonResponse
    {
        $data = $request->validate([
            'question_id' => ['required', 'integer'],
            'answer' => ['required', Rule::in(['yes', 'no'])],
        ]);
        $attempt = $this->lifecycle->refreshExpiry($this->boundAttempt($request));
        abort_unless($attempt->status === AttemptStatus::InProgress, 409, 'لا يمكن تعديل الإجابة الآن.');

        $questions = $attempt->questions()->orderBy('sort_order')->get();
        $index = (int) $request->session()->get('student_current_index', 0);
        abort_unless(isset($questions[$index]) && $questions[$index]->id === (int) $data['question_id'], 403);
        $this->lifecycle->saveAnswer($attempt, $questions[$index], AnswerValue::from($data['answer']));

        return response()->json($this->statePayload($request, $attempt->fresh()));
    }

    public function navigate(Request $request): JsonResponse
    {
        $data = $request->validate(['index' => ['required', 'integer', 'min:0']]);
        $attempt = $this->lifecycle->refreshExpiry($this->boundAttempt($request));
        abort_unless($attempt->status === AttemptStatus::InProgress, 409, 'الاختبار غير متاح للتنقل.');
        $questions = $attempt->questions()->with('answer')->orderBy('sort_order')->get();
        $current = (int) $request->session()->get('student_current_index', 0);
        $target = (int) $data['index'];
        abort_if($target >= $questions->count(), 422);
        if ($target > $current && ! $questions[$current]->answer) {
            throw ValidationException::withMessages(['navigation' => 'يرجى الإجابة عن السؤال أولاً للمتابعة.']);
        }
        $request->session()->put('student_current_index', $target);

        return response()->json($this->statePayload($request, $attempt));
    }

    public function submit(Request $request): JsonResponse
    {
        $attempt = $this->boundAttempt($request);
        $attempt = $this->lifecycle->submit($attempt);
        return response()->json(['completed' => true, 'message' => 'تم استلام إجاباتك بنجاح. شكراً لك.']);
    }

    public function media(Request $request, int $question, int $index)
    {
        $attempt = $this->boundAttempt($request);
        $snapshot = $attempt->questions()->findOrFail($question);
        $media = $snapshot->media_snapshot[$index] ?? abort(404);
        abort_unless(($media['disk'] ?? null) === 'local', 404);
        abort_unless(Storage::disk('local')->exists($media['file_path']), 404);

        return Storage::disk('local')->response($media['file_path'], null, [
            'Content-Type' => $media['mime_type'],
            'Content-Disposition' => 'inline',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }

    private function boundAttempt(Request $request): ExamAttempt
    {
        $token = $request->session()->get('student_attempt_token');
        abort_unless(is_string($token), 403);
        $attempt = ExamAttempt::query()->where('session_token_hash', hash('sha256', $token))->firstOrFail();
        abort_unless(hash_equals($attempt->session_token_hash, hash('sha256', $token)), 403);
        return $attempt;
    }

    private function statePayload(Request $request, ExamAttempt $attempt): array
    {
        $questions = $attempt->questions()->with('answer')->orderBy('sort_order')->get();
        $index = min((int) $request->session()->get('student_current_index', 0), max(0, $questions->count() - 1));
        $request->session()->put('student_current_index', $index);

        return [
            'studentName' => $attempt->student_name,
            'status' => $attempt->status->value,
            'currentIndex' => $index,
            'extensionCount' => $attempt->extension_count,
            'expiresAt' => $attempt->current_expires_at->toIso8601String(),
            'serverNow' => now()->toIso8601String(),
            'questions' => $questions->map(fn (AttemptQuestion $question) => [
                'id' => $question->id,
                'text' => $question->question_text_snapshot,
                'media' => collect($question->media_snapshot)->map(fn ($media, $index) => [
                    'type' => $media['media_type'],
                    'name' => $media['original_name'],
                    'url' => route('student.media', ['question' => $question->id, 'index' => $index]),
                ])->values(),
                'answer' => $question->answer?->answer->value,
            ])->values(),
            'allAnswered' => $questions->every(fn ($question) => $question->answer !== null),
        ];
    }
}
