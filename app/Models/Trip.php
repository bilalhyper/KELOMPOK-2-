<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Review;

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

    public function orders()
    {
        return $this->hasMany(Order::class, 'trip_id');
    }

    public function getAverageRatingAttribute()
    {
        $id = $this->id;
        $name = $this->name;

        $avg = Review::whereHas('order', function ($query) use ($id, $name) {
            $query->where('trip_id', $id)
                ->orWhere(function ($sub) use ($name) {
                    $sub->whereNull('trip_id')->where('unit_name', $name);
                });
        })->avg('rating');

        return $avg ? round($avg, 1) : null;
    }

    public function getReviewCountAttribute()
    {
        $id = $this->id;
        $name = $this->name;

        return Review::whereHas('order', function ($query) use ($id, $name) {
            $query->where('trip_id', $id)
                ->orWhere(function ($sub) use ($name) {
                    $sub->whereNull('trip_id')->where('unit_name', $name);
                });
        })->count();
    }
}
