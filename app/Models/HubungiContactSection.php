<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HubungiContactSection extends Model
{
    protected $table = 'hubungi_contact_sections';

    protected $fillable = [
        'heading',
        'description',
        'clinics',
        'emails',
        'phones',
        'socials',
        'social_logos',
        'cta_image',
        'cta_url',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'clinics' => 'array',
            'emails' => 'array',
            'phones' => 'array',
            'socials' => 'array',
            'social_logos' => 'array',
            'published_at' => 'datetime',
        ];
    }
}
