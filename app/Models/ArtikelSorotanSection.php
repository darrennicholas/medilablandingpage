<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArtikelSorotanSection extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'items',
        'detail_category',
        'detail_title',
        'detail_date',
        'detail_body',
        'detail_image',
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
