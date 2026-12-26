<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TentangMitra extends Model
{
    protected $table = 'tentang_mitra';

    protected $fillable = [
        'logo',
        'name',
        'website',
        'height',
        'sort',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'height' => 'integer',
            'sort' => 'integer',
        ];
    }
}
