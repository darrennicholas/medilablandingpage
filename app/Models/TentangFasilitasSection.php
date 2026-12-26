<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TentangFasilitasSection extends Model
{
    protected $table = 'tentang_fasilitas_sections';

    protected $fillable = [
        'label',
        'title',
        'description',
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
