<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HubungiQuestionSection extends Model
{
    protected $table = 'hubungi_question_sections';

    protected $fillable = [
        'heading',
        'subtitle',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
        ];
    }
}
