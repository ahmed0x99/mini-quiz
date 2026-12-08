<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuestionMedia extends Model
{
    use SoftDeletes;

    protected $table = 'question_media';

    protected $fillable = ['question_id', 'media_type', 'disk', 'file_path', 'original_name', 'mime_type', 'file_size', 'sort_order'];

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }
}
