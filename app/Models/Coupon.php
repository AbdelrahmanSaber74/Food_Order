<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

class Coupon extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = [
        'code', 'type', 'value', 'expiry_date', 'limit', 'used', 'active',
    ];

    protected $casts = [
        'value'       => 'decimal:2',
        'expiry_date' => 'date',
        'limit'       => 'integer',
        'used'        => 'integer',
    ];

    public function scopeActive($query)
    {
        return $query->where('active', 'Yes');
    }

    public function scopeValid($query)
    {
        return $query->active()
            ->where('expiry_date', '>=', Carbon::today())
            ->whereColumn('used', '<', 'limit');
    }

    public function isValid(): bool
    {
        return $this->active === 'Yes'
            && $this->expiry_date >= Carbon::today()
            && $this->used < $this->limit;
    }
}
