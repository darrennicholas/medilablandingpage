<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TentangVisiMisi extends Model
{
    protected $table = 'tentang_visi_misi';

    protected $fillable = [
        'image_1',
        'image_2',
        'image_3',
        'visi',
        'misi',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'misi' => 'array',
            'published_at' => 'datetime',
        ];
    }
}
