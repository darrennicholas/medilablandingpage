<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Promo extends Model
{
    protected $fillable = [
        'image',
        'title',
        'location',
        'normal_price',
        'promo_price',
        'start_date',
        'end_date',
        'description',
        'sort',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'normal_price' => 'integer',
            'promo_price' => 'integer',
            'start_date' => 'date',
            'end_date' => 'date',
            'sort' => 'integer',
        ];
    }
}
