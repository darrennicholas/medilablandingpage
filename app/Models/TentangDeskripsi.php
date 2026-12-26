<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TentangDeskripsi extends Model
{
    protected $table = 'tentang_deskripsi';

    protected $fillable = [
        'description',
        'stats',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'stats' => 'array',
            'published_at' => 'datetime',
        ];
    }
}
