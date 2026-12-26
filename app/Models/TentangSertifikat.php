<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TentangSertifikat extends Model
{
    protected $table = 'tentang_sertifikat';

    protected $fillable = [
        'image',
        'name',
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
