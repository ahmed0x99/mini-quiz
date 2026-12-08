<?php

namespace App\Models;

use App\Enums\AnswerValue;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AttemptAnswer extends Model
{
    protected $fillable = ['attempt_id', 'attempt_question_id', 'answer', 'answered_at'];

    protected function casts(): array
    {
        return ['answer' => AnswerValue::class, 'answered_at' => 'immutable_datetime'];
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(AttemptQuestion::class, 'attempt_question_id');
    }
}
