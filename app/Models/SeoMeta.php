<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeoMeta extends Model
{
    protected $fillable = [
        'page_key',
        'title',
        'description',
        'canonical',
        'is_index',
    ];

    protected function casts(): array
    {
        return [
            'is_index' => 'boolean',
        ];
    }
}
