<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'user_id',
        'unit_name',
        'category',
        'total_price',
        'status',
        'start_date',
        'end_date',
        'payment_method',
        'payment_proof',
        'cancellation_reason',
        'snap_token'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
