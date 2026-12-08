<?php

namespace App\Services;

use App\Enums\AnswerValue;
use App\Enums\AttemptStatus;
use App\Enums\OverallResult;
use App\Models\ActivityLog;
use App\Models\AttemptAnswer;
use App\Models\AttemptQuestion;
use App\Models\ExamAttempt;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AttemptLifecycle
{
    public function refreshExpiry(ExamAttempt $attempt): ExamAttempt
    {
        return DB::transaction(function () use ($attempt) {
            $attempt = ExamAttempt::query()->lockForUpdate()->findOrFail($attempt->id);
            if ($attempt->status !== AttemptStatus::InProgress || $attempt->current_expires_at->isFuture()) {
                return $attempt->load(['questions.answer']);
            }

            $unanswered = $attempt->questions()->whereDoesntHave('answer')->exists();
            if (! $unanswered) {
                $this->finalize($attempt);
                return $attempt->fresh(['questions.answer']);
            }

            if ($attempt->extension_count < 2) {
                $attempt->extension_count++;
                $attempt->current_expires_at = $attempt->current_expires_at->addMinutes(2);
                $attempt->save();
                ActivityLog::create([
                    'action' => 'timer.extension_granted', 'subject_type' => ExamAttempt::class,
                    'subject_id' => $attempt->id, 'metadata' => ['extension_count' => $attempt->extension_count],
                ]);
            } else {
                $attempt->status = AttemptStatus::AwaitingTeacher;
                $attempt->final_expired_at = Carbon::now();
                $attempt->save();
            }

            return $attempt->fresh(['questions.answer']);
        });
    }

    public function saveAnswer(ExamAttempt $attempt, AttemptQuestion $question, AnswerValue $answer): void
    {
        DB::transaction(function () use ($attempt, $question, $answer) {
            $locked = ExamAttempt::query()->lockForUpdate()->findOrFail($attempt->id);
            if ($locked->status !== AttemptStatus::InProgress || $locked->current_expires_at->isPast()) {
                throw ValidationException::withMessages(['answer' => 'انتهى الوقت المسموح للإجابة.']);
            }

            $question = AttemptQuestion::query()->where('attempt_id', $locked->id)->findOrFail($question->id);
            AttemptAnswer::updateOrCreate(
                ['attempt_question_id' => $question->id],
                ['attempt_id' => $locked->id, 'answer' => $answer, 'answered_at' => Carbon::now()],
            );
        });
    }

    public function submit(ExamAttempt $attempt): ExamAttempt
    {
        return DB::transaction(function () use ($attempt) {
            $attempt = ExamAttempt::query()->lockForUpdate()->findOrFail($attempt->id);
            if ($attempt->status !== AttemptStatus::InProgress || $attempt->current_expires_at->isPast()) {
                throw ValidationException::withMessages(['submit' => 'لا يمكن إرسال الاختبار في حالته الحالية.']);
            }
            if ($attempt->questions()->whereDoesntHave('answer')->exists()) {
                throw ValidationException::withMessages(['submit' => 'يرجى الإجابة عن جميع الأسئلة أولاً.']);
            }

            $this->finalize($attempt);
            return $attempt->fresh();
        });
    }

    private function finalize(ExamAttempt $attempt): void
    {
        if ($attempt->status === AttemptStatus::Completed) {
            return;
        }

        $hasNo = $attempt->answers()->where('answer', AnswerValue::No->value)->exists();
        $attempt->status = AttemptStatus::Completed;
        $attempt->overall_result = $hasNo ? OverallResult::NonCompliant : OverallResult::Compliant;
        $attempt->submitted_at = Carbon::now();
        $attempt->save();
    }
}
