<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Fine;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\User;
use Illuminate\Database\Seeder;

class RentalOrderSeeder extends Seeder
{
    public function run(): void
    {
        $students = User::role('student')->where('status', 'active')->get();

        if ($students->isEmpty()) {
            $this->command->warn('No active students found — skipping rental/order seed.');
            return;
        }

        $this->seedRentals($students);
        $this->seedOrders($students);

        $this->command->info('Rentals, fines, orders, and payments seeded.');
    }

    private function seedRentals($students): void
    {
        // Scenario 1: active rental — Karan on The Great Gatsby copy B
        $karan = $students->firstWhere('email', 'karan.shrestha@example.com');
        $copyB = BookCopy::where('copy_code', 'BK-001-B')->first();
        if ($karan && $copyB && !Rental::where('book_copy_id', $copyB->id)->exists()) {
            Rental::create([
                'user_id'      => $karan->id,
                'book_copy_id' => $copyB->id,
                'rental_date'  => now()->subDays(5),
                'due_date'     => now()->addDays(9),
                'status'       => 'active',
            ]);
            $copyB->update(['status' => 'rented']);
        }

        // Scenario 2: active rental — Sita on Mockingbird copy A
        $sita  = $students->firstWhere('email', 'sita.rai@example.com');
        $copyA = BookCopy::where('copy_code', 'BK-002-A')->first();
        if ($sita && $copyA && !Rental::where('book_copy_id', $copyA->id)->exists()) {
            Rental::create([
                'user_id'      => $sita->id,
                'book_copy_id' => $copyA->id,
                'rental_date'  => now()->subDays(8),
                'due_date'     => now()->addDays(6),
                'status'       => 'active',
            ]);
            $copyA->update(['status' => 'rented']);
        }

        // Scenario 3: overdue — Pranjal on 1984 copy A (overdue 10 days)
        $pranjal = $students->firstWhere('email', 'pranjal.adhikari@example.com');
        $copy3A  = BookCopy::where('copy_code', 'BK-003-A')->first();
        if ($pranjal && $copy3A && !Rental::where('book_copy_id', $copy3A->id)->exists()) {
            $rental = Rental::create([
                'user_id'      => $pranjal->id,
                'book_copy_id' => $copy3A->id,
                'rental_date'  => now()->subDays(24),
                'due_date'     => now()->subDays(10),
                'status'       => 'overdue',
            ]);
            $copy3A->update(['status' => 'rented']);

            Fine::create([
                'rental_id'    => $rental->id,
                'user_id'      => $pranjal->id,
                'days_overdue' => 10,
                'rate_per_day' => 10.00,
                'amount'       => 100.00,
                'status'       => 'pending',
            ]);
        }

        // Scenario 4: overdue — Roshan on The Hobbit copy A (overdue 3 days, fine paid)
        $roshan = $students->firstWhere('email', 'roshan.maharjan@example.com');
        $copy6A = BookCopy::where('copy_code', 'BK-006-A')->first();
        if ($roshan && $copy6A && !Rental::where('book_copy_id', $copy6A->id)->exists()) {
            $rental = Rental::create([
                'user_id'      => $roshan->id,
                'book_copy_id' => $copy6A->id,
                'rental_date'  => now()->subDays(17),
                'due_date'     => now()->subDays(3),
                'status'       => 'overdue',
            ]);
            $copy6A->update(['status' => 'rented']);

            $fine = Fine::create([
                'rental_id'    => $rental->id,
                'user_id'      => $roshan->id,
                'days_overdue' => 3,
                'rate_per_day' => 10.00,
                'amount'       => 30.00,
                'status'       => 'paid',
                'paid_at'      => now()->subDay(),
            ]);

            Payment::create([
                'user_id'      => $roshan->id,
                'payable_type' => Fine::class,
                'payable_id'   => $fine->id,
                'amount'       => 30.00,
                'method'       => 'cash',
                'status'       => 'completed',
                'paid_at'      => now()->subDay(),
            ]);
        }

        // Scenario 5: returned — Karan on Pride copy A
        $copy4A = BookCopy::where('copy_code', 'BK-004-A')->first();
        if ($karan && $copy4A && !Rental::where('book_copy_id', $copy4A->id)->whereNotNull('returned_date')->exists()) {
            Rental::create([
                'user_id'         => $karan->id,
                'book_copy_id'    => $copy4A->id,
                'rental_date'     => now()->subDays(30),
                'due_date'        => now()->subDays(16),
                'returned_date'   => now()->subDays(15),
                'status'          => 'returned',
                'return_condition'=> 'good',
            ]);
            // copy4A stays available
        }

        // Sync book availability
        Book::all()->each(fn($b) => $b->syncAvailability());
    }

    private function seedOrders($students): void
    {
        $karan = $students->firstWhere('email', 'karan.shrestha@example.com');
        $sita  = $students->firstWhere('email', 'sita.rai@example.com');

        $gatsby = Book::where('isbn', '978-0743273565')->first();
        $b1984  = Book::where('isbn', '978-0451524935')->first();
        $hobbit = Book::where('isbn', '978-0547928227')->first();
        $hp     = Book::where('isbn', '978-0439708180')->first();

        // Order 1 — Karan: 2 books, paid, processing
        if ($karan && $gatsby && $b1984 && Order::where('user_id', $karan->id)->doesntExist()) {
            $order = Order::create([
                'user_id'          => $karan->id,
                'subtotal'         => $gatsby->purchase_price + ($b1984->purchase_price * 2),
                'delivery_charge'  => 100,
                'total'            => $gatsby->purchase_price + ($b1984->purchase_price * 2) + 100,
                'delivery_status'  => 'processing',
                'delivery_address' => 'Bhaktapur, Bagmati',
            ]);

            OrderItem::create([
                'order_id'   => $order->id,
                'book_id'    => $gatsby->id,
                'quantity'   => 1,
                'unit_price' => $gatsby->purchase_price,
                'subtotal'   => $gatsby->purchase_price,
            ]);
            OrderItem::create([
                'order_id'   => $order->id,
                'book_id'    => $b1984->id,
                'quantity'   => 2,
                'unit_price' => $b1984->purchase_price,
                'subtotal'   => $b1984->purchase_price * 2,
            ]);

            Payment::create([
                'user_id'      => $karan->id,
                'payable_type' => Order::class,
                'payable_id'   => $order->id,
                'amount'       => $order->total,
                'method'       => 'esewa',
                'status'       => 'completed',
                'paid_at'      => now()->subDay(),
            ]);
        }

        // Order 2 — Sita: 1 book, pending payment, pending delivery
        if ($sita && $hobbit && Order::where('user_id', $sita->id)->doesntExist()) {
            $order = Order::create([
                'user_id'          => $sita->id,
                'subtotal'         => $hobbit->purchase_price,
                'delivery_charge'  => 100,
                'total'            => $hobbit->purchase_price + 100,
                'delivery_status'  => 'pending',
                'delivery_address' => 'Biratnagar, Koshi',
            ]);

            OrderItem::create([
                'order_id'   => $order->id,
                'book_id'    => $hobbit->id,
                'quantity'   => 1,
                'unit_price' => $hobbit->purchase_price,
                'subtotal'   => $hobbit->purchase_price,
            ]);

            Payment::create([
                'user_id'      => $sita->id,
                'payable_type' => Order::class,
                'payable_id'   => $order->id,
                'amount'       => $order->total,
                'method'       => 'cash',
                'status'       => 'pending',
            ]);
        }
    }
}
