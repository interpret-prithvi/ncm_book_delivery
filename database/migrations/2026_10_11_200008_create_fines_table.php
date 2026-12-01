<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rental_id')->constrained('rentals')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->decimal('amount', 10, 2);
            $table->unsignedInteger('days_overdue');
            $table->string('status')->default('unpaid');
            $table->foreignId('payment_id')->nullable()
                  ->constrained('payments')->nullOnDelete();
            $table->foreignId('waived_by')->nullable()
                  ->constrained('users')->nullOnDelete();
            $table->string('waived_reason')->nullable();
            $table->dateTime('assessed_at');
            $table->timestamps();

            $table->index(['user_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fines');
    }
};
