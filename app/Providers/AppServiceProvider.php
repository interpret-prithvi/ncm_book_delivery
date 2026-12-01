<?php

namespace App\Providers;

use App\Models\Fine;
use App\Models\Order;
use App\Models\Rental;
use Illuminate\Database\Eloquent\Relations\Relation;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Enforce short morph names so payable_type / invoiceable_type
        // store 'order', 'rental', 'fine' instead of full class paths.
        Relation::enforceMorphMap([
            'order'  => Order::class,
            'rental' => Rental::class,
            'fine'   => Fine::class,
        ]);
    }
}
