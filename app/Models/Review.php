<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = [
        'user_id',
        'food_id',
        'restaurant_id',
        'rating',
        'comment',
        'approved',
    ];

    protected $casts = [
        'rating'   => 'integer',
        'approved' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function food()
    {
        return $this->belongsTo(Food::class);
    }

    public function restaurant()
    {
        return $this->belongsTo(Restaurant::class);
    }

    public function scopeApproved($query)
    {
        return $query->where('approved', true);
    }
}
