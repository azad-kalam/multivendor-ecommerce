<?php

namespace App\Models;

use App\Models\Cart;
use App\Models\EmailNotification;
use App\Models\Product;
use App\Models\Profile;
use App\Models\Transaction;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'role',
        'status',
        'last_login_time',
        'last_ip_address'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_time' => 'datetime',
        'password' => 'hashed',
    ];


    // User has many carts
    public function carts(): HasMany
    {
        return $this->hasMany(Cart::class, 'user_id', 'id');
    }

    // User has many Products
    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'user_id', 'id');
    }

    // User has one profile
    public function profile(): HasOne
    {
        return $this->hasOne(Profile::class, 'user_id', 'id');
    }

    // User has one email notification
    public function emailNotification(): HasOne
    {
        return $this->hasOne(EmailNotification::class, 'user_id', 'id');
    }

    // public function checkouts(): HasMany
    // {
    //     return $this->hasMany(Checkout::class);
    // }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function transactions(): HasMany
    {
        return $this->hasMany(Transaction::class);
    }





    public function shippingAddresses(): HasMany
    {
        return $this->hasMany(ShippingAddress::class);
    }
    public function billingAddresses(): HasMany
    {
        return $this->hasMany(BillingAddress::class);
    }
}
