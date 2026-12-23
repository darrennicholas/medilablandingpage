<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LayananSection extends Model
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
