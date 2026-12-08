<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttemptQuestion extends Model
{
    protected $fillable = ['attempt_id', 'source_question_id', 'question_text_snapshot', 'sort_order', 'media_snapshot'];

    protected function casts(): array
    {
        return ['media_snapshot' => 'array'];
    }

    public function attempt(): BelongsTo
    {
        return $this->belongsTo(ExamAttempt::class, 'attempt_id');
    }

    public function answer()
    {
        return $this->hasOne(AttemptAnswer::class);
    }
}
