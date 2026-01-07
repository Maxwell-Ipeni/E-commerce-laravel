<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_admin',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class)->latest();
    }

    public function paidOrders(): HasMany
    {
        return $this->hasMany(Order::class)->paid();
    }

    public function completedOrders(): HasMany
    {
        return $this->hasMany(Order::class)->completed();
    }

    public function pendingOrders(): HasMany
    {
        return $this->hasMany(Order::class)->pending();
    }

    public function orderItems(): HasManyThrough
    {
        return $this->hasManyThrough(OrderItem::class, Order::class);
    }

    public function isAdmin(): bool
    {
        return $this->is_admin;
    }

    public function getTotalSpentAttribute(): float
    {
        return $this->paidOrders()->sum('total_amount');
    }

    public function getOrderCountAttribute(): int
    {
        return $this->orders()->count();
    }

    public function getCompletedOrderCountAttribute(): int
    {
        return $this->completedOrders()->count();
    }

    public function getPendingOrderCountAttribute(): int
    {
        return $this->pendingOrders()->count();
    }

    public function getLastOrderAttribute(): ?Order
    {
        return $this->orders()->first();
    }
}
