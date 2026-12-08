<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Question;
use App\Models\QuestionMedia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class QuestionController extends Controller
{
    public function index()
    {
        return view('admin.questions.index', ['questions' => Question::with('media')->orderBy('sort_order')->orderBy('id')->get()]);
    }

    public function create()
    {
        return view('admin.questions.form', ['question' => new Question()]);
    }

    public function store(Request $request)
    {
        $data = $this->validateQuestion($request);
        $question = Question::create($data);
        $this->storeMedia($request, $question);
        $this->log($request, 'question.created', $question);

        return redirect()->route('admin.questions.index')->with('status', 'تمت إضافة السؤال.');
    }

    public function edit(Question $question)
    {
        $question->load('media');
        return view('admin.questions.form', compact('question'));
    }

    public function update(Request $request, Question $question)
    {
        $data = $this->validateQuestion($request, $question);
        $wasActive = $question->is_active;
        $question->update($data);
        $this->storeMedia($request, $question);
        $this->log($request, $wasActive !== $question->is_active ? 'question.activation_changed' : 'question.updated', $question);

        return redirect()->route('admin.questions.index')->with('status', 'تم حفظ التغييرات.');
    }

    public function destroy(Request $request, Question $question)
    {
        $question->delete();
        $this->log($request, 'question.deleted', $question);
        return redirect()->route('admin.questions.index')->with('status', 'تم إخفاء السؤال من المحاولات الجديدة.');
    }

    public function destroyMedia(Request $request, Question $question, QuestionMedia $media)
    {
        abort_unless($media->question_id === $question->id, 404);
        if (blank($question->content) && $question->media()->count() === 1) {
            throw ValidationException::withMessages(['media' => 'أضف نصاً للسؤال أو مرفقاً بديلاً قبل إزالة هذا الملف.']);
        }
        $media->delete();
        $this->log($request, 'question.media_removed', $question, ['media_id' => $media->id]);
        return back()->with('status', 'تمت إزالة المرفق من السؤال. تبقى نسخه في المحاولات السابقة.');
    }

    private function validateQuestion(Request $request, ?Question $question = null): array
    {
        $data = $request->validate([
            'content' => ['nullable', 'string', 'max:10000'],
            'admin_notes' => ['nullable', 'string', 'max:5000'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:100000'],
            'is_active' => ['nullable', 'boolean'],
            'media' => ['nullable', 'array', 'max:20'],
            'media.*' => ['file'],
        ]);
        $existingMedia = $question?->media()->exists() ?? false;
        if (blank($data['content'] ?? null) && ! $existingMedia && empty($request->file('media'))) {
            throw ValidationException::withMessages(['content' => 'أضف نصاً للسؤال أو ملفاً واحداً على الأقل.']);
        }
        foreach ($request->file('media', []) as $file) {
            $mime = $file->getMimeType() ?? '';
            $type = collect(config('exam.media_mimes'))->search(fn ($types) => in_array($mime, $types, true));
            if ($type === false || $file->getSize() > config("exam.media_limits_bytes.{$type}")) {
                throw ValidationException::withMessages(['media' => 'نوع ملف غير مدعوم أو تجاوز الملف الحد الأقصى للحجم.']);
            }
        }
        // Uploads are handled separately; do not pass UploadedFile objects to Eloquent.
        unset($data['media']);
        $data['is_active'] = $request->boolean('is_active');
        return $data;
    }

    private function storeMedia(Request $request, Question $question): void
    {
        foreach ($request->file('media', []) as $file) {
            $mime = $file->getMimeType() ?? '';
            $type = collect(config('exam.media_mimes'))->search(fn ($types) => in_array($mime, $types, true));
            if ($type === false || $file->getSize() > config("exam.media_limits_bytes.{$type}")) {
                throw ValidationException::withMessages(['media' => 'نوع ملف غير مدعوم أو تجاوز الملف الحد الأقصى للحجم.']);
            }
            $extension = strtolower($file->extension());
            abort_unless(preg_match('/^[a-z0-9]{1,8}$/', $extension), 422);
            $path = $file->storeAs('question-media', Str::uuid().'.'.$extension, 'local');
            $question->media()->create([
                'media_type' => $type,
                'disk' => 'local',
                'file_path' => $path,
                'original_name' => mb_substr($file->getClientOriginalName(), 0, 255),
                'mime_type' => $mime,
                'file_size' => $file->getSize(),
                'sort_order' => ($question->media()->max('sort_order') ?? -1) + 1,
            ]);
        }
    }

    private function log(Request $request, string $action, Question $question, array $metadata = []): void
    {
        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => $action,
            'subject_type' => Question::class,
            'subject_id' => $question->id,
            'metadata' => $metadata,
            'ip_address' => $request->ip(),
        ]);
    }
}
