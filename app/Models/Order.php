<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    const STATUS_PENDING_PAYMENT = 'pending_payment';
    const STATUS_PAID            = 'paid';
    const STATUS_PROCESSING      = 'processing';
    const STATUS_SHIPPED         = 'shipped';
    const STATUS_DELIVERED       = 'delivered';
    const STATUS_CANCELLED       = 'cancelled';
    const STATUS_PAYMENT_FAILED  = 'payment_failed';

    protected $fillable = [
        'order_number',
        'user_id',
        'subtotal',
        'shipping_charge',
        'total',
        'ship_name',
        'ship_phone',
        'ship_address',
        'ncm_branch',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'subtotal'        => 'decimal:2',
            'shipping_charge' => 'decimal:2',
            'total'           => 'decimal:2',
        ];
    }

    // ---------------------------------------------------------------
    // Relationships
    // ---------------------------------------------------------------

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function shipment()
    {
        return $this->hasOne(Shipment::class);
    }

    public function payments()
    {
        return $this->morphMany(Payment::class, 'payable');
    }

    public function invoice()
    {
        return $this->morphOne(Invoice::class, 'invoiceable');
    }
}
