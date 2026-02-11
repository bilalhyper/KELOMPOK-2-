<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Review;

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

    public function orders()
    {
        return $this->hasMany(Order::class, 'unit_id');
    }

    public function getAverageRatingAttribute()
    {
        $id = $this->id;
        $name = $this->name;

        $avg = Review::whereHas('order', function ($query) use ($id, $name) {
            $query->where('unit_id', $id)
                ->orWhere(function ($sub) use ($name) {
                    $sub->whereNull('unit_id')->where('unit_name', $name);
                });
        })->avg('rating');

        return $avg ? round($avg, 1) : null;
    }

    public function getReviewCountAttribute()
    {
        $id = $this->id;
        $name = $this->name;

        return Review::whereHas('order', function ($query) use ($id, $name) {
            $query->where('unit_id', $id)
                ->orWhere(function ($sub) use ($name) {
                    $sub->whereNull('unit_id')->where('unit_name', $name);
                });
        })->count();
    }
}
