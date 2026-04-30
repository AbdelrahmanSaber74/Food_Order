<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\LogsActivity;

class Order extends Model
{
    use HasFactory, LogsActivity, SoftDeletes;

    protected $fillable = [
        'food', 'price', 'qty', 'total', 'order_date', 'status',
        'customer_name', 'customer_contact', 'customer_email', 'customer_address',
        'delivery_fee', 'coupon_discount', 'restaurant_id', 'user_id',
    ];

    protected $casts = [
        'price'           => 'decimal:2',
        'total'           => 'decimal:2',
        'delivery_fee'    => 'decimal:2',
        'coupon_discount' => 'decimal:2',
        'order_date'      => 'datetime',
    ];

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }

    public function supportTickets()
    {
        return $this->hasMany(SupportTicket::class);
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeDelivered($query)
    {
        return $query->where('status', 'Delivered');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'Pending');
    }

    public function scopeForDriver($query, int $driverId)
    {
        return $query->where('driver_id', $driverId);
    }
}
