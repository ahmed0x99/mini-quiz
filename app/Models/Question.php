<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    use SoftDeletes;

    protected $fillable = ['content', 'is_active', 'sort_order', 'admin_notes'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function media(): HasMany
    {
        return $this->hasMany(QuestionMedia::class)->orderBy('sort_order');
    }
}
