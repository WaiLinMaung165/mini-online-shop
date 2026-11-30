<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'order_code',
        'total_amount',
        'currency',
        'exchange_rate',
        'total_amount_mmk',
        'payment_method',
        'payment_status',
        'payment_slip',
        'transaction_id',
        'status',
        'shipping_address',
        'phone',
    ];

    protected $casts = [
        'total_amount'     => 'decimal:2',
        'exchange_rate'    => 'decimal:2',
        'total_amount_mmk' => 'decimal:2',
    ];
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    // public function payment()
    // {
    //     return $this->hasOne(Payment::class);
    // }
}
