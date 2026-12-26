<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TentangSertifikatSection extends Model
{
    protected $table = 'tentang_sertifikat_sections';

    protected $fillable = [
        'title',
        'subtitle',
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
