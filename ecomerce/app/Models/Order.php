<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'customer_name',
        'phone',
        'address',
        'status',
    ];

    /**
     * Get the user that owns the order.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the items for the order.
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Get the total amount for this order.
     */
    public function getTotalAttribute()
    {
        return $this->items->sum(function ($item) {
            return $item->price * $item->quantity;
        });
    }

    /**
     * Get formatted total with currency.
     */
    public function getFormattedTotalAttribute()
    {
        return 'Rs ' . number_format($this->total, 2);
    }

    /**
     * Check if order is cancellable.
     */
    public function isCancellable()
    {
        return in_array($this->status, ['pending', 'confirmed']);
    }
}
