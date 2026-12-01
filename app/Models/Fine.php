<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Fine extends Model
{
    const STATUS_UNPAID = 'unpaid';
    const STATUS_PAID   = 'paid';
    const STATUS_WAIVED = 'waived';

    protected $fillable = [
        'rental_id',
        'user_id',
        'amount',
        'days_overdue',
        'status',
        'payment_id',
        'waived_by',
        'waived_reason',
        'assessed_at',
    ];

    protected function casts(): array
    {
        return [
            'amount'      => 'decimal:2',
            'assessed_at' => 'datetime',
        ];
    }

    // ---------------------------------------------------------------
    // Relationships
    // ---------------------------------------------------------------

    public function rental()
    {
        return $this->belongsTo(Rental::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    public function waiver()
    {
        return $this->belongsTo(User::class, 'waived_by');
    }

    public function invoice()
    {
        return $this->morphOne(Invoice::class, 'invoiceable');
    }
}
