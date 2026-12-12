<?php

namespace App\Models;

use App\Models\Coupon;
use App\Models\CouponUsage;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

// class Order extends Model
// {
//     use HasFactory;

//     protected $fillable = [
//         'user_id',
//         'coupon_id',
//         'shipping_address_id',
//         'billing_address_id',
//         'order_number',
//         'order_status',
//         'subtotal',
//         'product_discount',
//         'coupon_discount',
//         'total_amount',
//     ];


//     public function user(): BelongsTo
//     {
//         return $this->belongsTo(User::class);
//     }

//     public function coupon(): BelongsTo
//     {
//         return $this->belongsTo(Coupon::class);
//     }

//     public function couponUsage(): HasOne
//     {
//         return $this->hasOne(CouponUsage::class);
//     }

//     public function transaction(): HasOne
//     {
//         return $this->hasOne(Transaction::class);
//     }
// }


class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'coupon_id',
        'shipping_address_id',
        'billing_address_id',
        'order_number',
        'order_status',
        'subtotal',
        'product_discount',
        'coupon_discount',
        'total_amount',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function coupon(): BelongsTo
    {
        return $this->belongsTo(Coupon::class);
    }

    public function shippingAddress(): BelongsTo
    {
        return $this->belongsTo(ShippingAddress::class, 'shipping_address_id');
    }

    public function billingAddress(): BelongsTo
    {
        return $this->belongsTo(BillingAddress::class, 'billing_address_id');
    }

    public function couponUsage(): HasOne
    {
        return $this->hasOne(CouponUsage::class);
    }

    public function transaction(): HasOne
    {
        return $this->hasOne(Transaction::class);
    }
}
