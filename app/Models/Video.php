<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    protected $fillable = [
        'title',
        'description',
        'video_url',
        'thumbnail_path',
        'category',
        'duration',
        'is_featured',
        'is_highlight',
        'order',
    ];

    protected $casts = [
        'is_featured' => 'boolean',
        'is_highlight' => 'boolean',
    ];
}
