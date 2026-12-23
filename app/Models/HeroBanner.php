<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HeroBanner extends Model
{
    protected $fillable = [
        'image',
        'title',
        'subtitle',
        'actions',
        'achievements',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'actions' => 'array',
            'achievements' => 'array',
            'published_at' => 'datetime',
        ];
    }
}
