<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    const STATUS_PENDING  = 'pending';
    const STATUS_PAID     = 'paid';
    const STATUS_FAILED   = 'failed';
    const STATUS_REFUNDED = 'refunded';

    const PROVIDER_ESEWA  = 'esewa';
    const PROVIDER_KHALTI = 'khalti';

    protected $fillable = [
        'user_id',
        'payable_type',
        'payable_id',
        'provider',
        'transaction_uuid',
        'amount',
        'status',
        'ref_id',
        'response',
    ];

    protected function casts(): array
    {
        return [
            'amount'   => 'decimal:2',
            'response' => 'array',
        ];
    }

    // ---------------------------------------------------------------
    // Relationships
    // ---------------------------------------------------------------

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function payable()
    {
        return $this->morphTo();
    }

    public function fines()
    {
        return $this->hasMany(Fine::class);
    }

    public function invoice()
    {
        return $this->hasOne(Invoice::class);
    }
}
