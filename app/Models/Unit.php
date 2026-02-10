<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Unit extends Model
{
    protected $fillable = [
        'name',
        'category',
        'image_path',
        'price',
        'price_weekday',
        'price_weekend',
        'status',
        'short_description',
        'description',
        'features',
        'routes',
        'specifications',
        'cc',
        'passenger_capacity',
        'fuel_type',
        'transmission',
    ];

    protected $casts = [
        'features' => 'array',
        'routes' => 'array',
        'specifications' => 'array',
    ];
}
