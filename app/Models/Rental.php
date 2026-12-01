<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    const STATUS_ACTIVE   = 'active';
    const STATUS_RETURNED = 'returned';
    const STATUS_OVERDUE  = 'overdue';

    protected $fillable = [
        'user_id',
        'book_id',
        'price_snapshot',
        'rented_at',
        'due_at',
        'returned_at',
        'status',
        'issued_by',
        'received_by',
    ];

    protected function casts(): array
    {
        return [
            'rented_at'      => 'datetime',
            'due_at'         => 'datetime',
            'returned_at'    => 'datetime',
            'price_snapshot' => 'decimal:2',
        ];
    }

    // ---------------------------------------------------------------
    // Relationships
    // ---------------------------------------------------------------

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function issuer()
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'received_by');
    }

    public function fines()
    {
        return $this->hasMany(Fine::class);
    }

    public function invoice()
    {
        return $this->morphOne(Invoice::class, 'invoiceable');
    }

    // ---------------------------------------------------------------
    // Helpers
    // ---------------------------------------------------------------

    public function isOverdue(): bool
    {
        return $this->status !== self::STATUS_RETURNED
            && now()->isAfter($this->due_at);
    }
}
