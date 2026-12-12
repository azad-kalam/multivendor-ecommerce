<?php

namespace App\Models;

use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BillingAddress extends Model
{
    protected $table = 'billing_addresses';

    protected $fillable = [
        'user_id',
        'name',
        'phone',
        'country',
        'division',
        'district',
        'thana',
        'area',
        'postal_code',
        'street_address',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'billing_address_id', 'id');
    }
}
