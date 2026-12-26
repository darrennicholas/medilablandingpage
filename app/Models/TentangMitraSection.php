<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TentangMitraSection extends Model
{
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
