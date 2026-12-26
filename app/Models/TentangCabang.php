<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TentangCabang extends Model
{
    protected $table = 'tentang_cabang';

    protected $fillable = [
        'image',
        'name',
        'link',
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
