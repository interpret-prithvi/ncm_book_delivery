<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    const STATUS_CREATED   = 'created';
    const STATUS_SHIPPED   = 'shipped';
    const STATUS_DELIVERED = 'delivered';
    const STATUS_FAILED    = 'failed';

    protected $fillable = [
        'order_id',
        'ncm_order_id',
        'tracking_number',
        'status',
        'ncm_response',
        'last_synced_at',
        'shipped_at',
        'delivered_at',
    ];

    protected function casts(): array
    {
        return [
            'ncm_response'  => 'array',
            'last_synced_at'=> 'datetime',
            'shipped_at'    => 'datetime',
            'delivered_at'  => 'datetime',
        ];
    }

    // ---------------------------------------------------------------
    // Relationships
    // ---------------------------------------------------------------

    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}
