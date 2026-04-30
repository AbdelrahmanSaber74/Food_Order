<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasApiTokens, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'wallet_balance'    => 'decimal:2',
        ];
    }

    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    public function restaurant()
    {
        return $this->hasOne(Restaurant::class);
    }

    public function walletTransactions()
    {
        return $this->hasMany(WalletTransaction::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class, 'user_id');
    }

    public function driverOrders()
    {
        return $this->hasMany(Order::class, 'driver_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function favorites()
    {
        return $this->hasMany(Favorite::class);
    }

    public function supportTickets()
    {
        return $this->hasMany(SupportTicket::class);
    }

    public function creditWallet(float $amount, string $description): void
    {
        $this->increment('wallet_balance', $amount);

        $this->walletTransactions()->create([
            'amount'      => $amount,
            'type'        => 'credit',
            'description' => $description,
        ]);
    }

    public function debitWallet(float $amount, string $description): void
    {
        $this->decrement('wallet_balance', $amount);

        $this->walletTransactions()->create([
            'amount'      => $amount,
            'type'        => 'debit',
            'description' => $description,
        ]);
    }
}
