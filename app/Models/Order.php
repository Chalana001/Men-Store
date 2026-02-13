<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Enums\OrderStatus;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'tracking_no', 
        'billing_name', 
        'billing_email', 
        'billing_phone', 
        'billing_address', 
        'billing_city', 
        'total_price', 
        'payment_method', 
        'status', 
        'notes'
    ];
    protected $casts = [
        'status' => OrderStatus::class,
    ];
    public function items(){
        return $this->hasMany(OrderItem::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }
}
