<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DokterSection extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'items',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'items' => 'array',
            'published_at' => 'datetime',
        ];
    }
}
