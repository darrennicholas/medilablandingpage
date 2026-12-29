<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LayananHeroSection extends Model
{
    protected $table = 'layanan_hero_sections';

    protected $fillable = [
        'image',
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
