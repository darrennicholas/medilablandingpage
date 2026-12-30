<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArtikelHeroSection extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'email_placeholder',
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
