<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DokterItem extends Model
{
    protected $table = 'dokter_items';

    protected $fillable = [
        'slug',
        'name',
        'specialization',
        'sip',
        'years',
        'locations',
        'image',
        'hero_image',
        'hero_bg',
        'schedules',
        'testimonials',
        'recommendations',
        'faqs',
        'sort',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'locations' => 'array',
            'schedules' => 'array',
            'testimonials' => 'array',
            'recommendations' => 'array',
            'faqs' => 'array',
            'sort' => 'integer',
            'published_at' => 'datetime',
        ];
    }
}
