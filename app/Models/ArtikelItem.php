<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ArtikelItem extends Model
{
    protected $fillable = [
        'slug',
        'category',
        'title',
        'date',
        'image',
        'featured_image',
        'alt',
        'featured_alt',
        'detail_category',
        'detail_body',
        'detail_image',
        'status',
        'sort',
    ];
}
