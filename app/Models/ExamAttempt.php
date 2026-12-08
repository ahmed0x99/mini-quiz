<?php

namespace App\Models;

use App\Enums\AttemptStatus;
use App\Enums\OverallResult;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamAttempt extends Model
{
    protected $fillable = [
        'student_name', 'normalized_student_name', 'session_token_hash', 'status', 'started_at',
        'original_expires_at', 'current_expires_at', 'extension_count', 'final_expired_at',
        'submitted_at', 'overall_result', 'reset_at', 'reset_by_user_id', 'reset_reason',
    ];

    protected function casts(): array
    {
        return [
            'status' => AttemptStatus::class,
            'overall_result' => OverallResult::class,
            'started_at' => 'immutable_datetime',
            'original_expires_at' => 'immutable_datetime',
            'current_expires_at' => 'immutable_datetime',
            'final_expired_at' => 'immutable_datetime',
            'submitted_at' => 'immutable_datetime',
            'reset_at' => 'immutable_datetime',
        ];
    }

    public function questions(): HasMany
    {
        return $this->hasMany(AttemptQuestion::class, 'attempt_id')->orderBy('sort_order');
    }

    public function answers(): HasMany
    {
        return $this->hasMany(AttemptAnswer::class, 'attempt_id');
    }

    public function reopens(): HasMany
    {
        return $this->hasMany(AttemptQuestionReopen::class, 'attempt_id');
    }
}
