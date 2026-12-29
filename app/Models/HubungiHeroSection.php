<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HubungiHeroSection extends Model
{
    protected $table = 'hubungi_hero_sections';

    protected $fillable = [
        'image',
        'title',
        'subtitle',
        'phone',
        'button_label',
        'button_url',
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
