<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    protected $fillable = [
        'name',
        'category',
        'destination',
        'price',
        'price_weekend',
        'price_weekday',
        'includes',
        'status',
        'banner_path',
        'description',
        'routes',
        'specifications',
    ];

    protected $casts = [
        'includes' => 'array',
        'routes' => 'array',
        'specifications' => 'array',
    ];
}
