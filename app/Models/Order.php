<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_number',
        'user_id',
        'assigned_to',
        'customer_name',
        'customer_phone',
        'delivery_address',
        'delivery_zone',
        'delivery_charge',
        'subtotal',
        'total',
        'payment_method',
        'order_source',
        'payment_status',
        'status',
        'is_incomplete',
        'notes',
        'internal_notes',
        'courier_name',
        'tracking_code',
        'items_snapshot',
    ];

    protected $casts = [
        'delivery_charge' => 'integer',
        'subtotal' => 'integer',
        'total' => 'integer',
        'is_incomplete' => 'boolean',
        'items_snapshot' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class)->latest();
    }
}
