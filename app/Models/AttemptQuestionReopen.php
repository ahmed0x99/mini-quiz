<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AttemptQuestionReopen extends Model
{
    protected $fillable = ['attempt_id', 'attempt_question_id', 'opened_by_user_id', 'opened_at', 'closed_by_user_id', 'closed_at', 'status', 'reason'];

    protected function casts(): array
    {
        return ['opened_at' => 'immutable_datetime', 'closed_at' => 'immutable_datetime'];
    }
}
