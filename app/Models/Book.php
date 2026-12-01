<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'google_books_id',
        'title',
        'authors',
        'isbn_13',
        'publisher',
        'description',
        'thumbnail_url',
        'price',
        'is_active',
        'updated_by',
    ];

    protected function casts(): array
    {
        return [
            'authors'   => 'array',
            'price'     => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    // ---------------------------------------------------------------
    // Relationships
    // ---------------------------------------------------------------

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function rentals()
    {
        return $this->hasMany(Rental::class);
    }
}
