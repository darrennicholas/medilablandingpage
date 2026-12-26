<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TentangFasilitas extends Model
{
    protected $table = 'tentang_fasilitas';

    protected $fillable = [
        'image',
        'name',
        'alt',
        'sort',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'sort' => 'integer',
        ];
    }
}
