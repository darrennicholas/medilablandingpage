<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LayananItem extends Model
{
    protected $table = 'layanan_items';

    protected $fillable = [
        'slug',
        'name',
        'description',
        'tags',
        'locations',
        'tint',
        'image',
        'jenis_title',
        'jenis_subtitle',
        'jenis',
        'support_title',
        'support_subtitle',
        'support',
        'doctors',
        'faqs',
        'sort',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'tags' => 'array',
            'locations' => 'array',
            'jenis' => 'array',
            'support' => 'array',
            'doctors' => 'array',
            'faqs' => 'array',
            'sort' => 'integer',
            'published_at' => 'datetime',
        ];
    }
}
