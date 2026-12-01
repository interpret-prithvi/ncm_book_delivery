<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    const TYPE_PURCHASE = 'purchase';
    const TYPE_RENTAL   = 'rental';
    const TYPE_FINE     = 'fine';

    const STATUS_ISSUED = 'issued';
    const STATUS_PAID   = 'paid';
    const STATUS_VOID   = 'void';

    protected $fillable = [
        'invoice_number',
        'user_id',
        'type',
        'invoiceable_type',
        'invoiceable_id',
        'payment_id',
        'subtotal',
        'total',
        'status',
        'billing_snapshot',
        'issued_at',
        'paid_at',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'billing_snapshot' => 'array',
            'issued_at'        => 'datetime',
            'paid_at'          => 'datetime',
            'subtotal'         => 'decimal:2',
            'total'            => 'decimal:2',
        ];
    }

    // ---------------------------------------------------------------
    // Relationships
    // ---------------------------------------------------------------

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function invoiceable()
    {
        return $this->morphTo();
    }

    public function items()
    {
        return $this->hasMany(InvoiceItem::class);
    }
}
