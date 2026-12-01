<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\BookCopy;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $books = [
            ['title' => 'The Great Gatsby',                    'author' => 'F. Scott Fitzgerald', 'isbn' => '978-0743273565', 'purchase_price' => 850,  'rental_price_per_day' => 50, 'copies' => 3],
            ['title' => 'To Kill a Mockingbird',               'author' => 'Harper Lee',          'isbn' => '978-0061120084', 'purchase_price' => 950,  'rental_price_per_day' => 60, 'copies' => 3],
            ['title' => '1984',                                'author' => 'George Orwell',       'isbn' => '978-0451524935', 'purchase_price' => 780,  'rental_price_per_day' => 45, 'copies' => 4],
            ['title' => 'Pride and Prejudice',                 'author' => 'Jane Austen',         'isbn' => '978-0141439518', 'purchase_price' => 680,  'rental_price_per_day' => 40, 'copies' => 2],
            ['title' => 'The Catcher in the Rye',              'author' => 'J.D. Salinger',       'isbn' => '978-0316769488', 'purchase_price' => 890,  'rental_price_per_day' => 55, 'copies' => 3],
            ['title' => 'The Hobbit',                          'author' => 'J.R.R. Tolkien',      'isbn' => '978-0547928227', 'purchase_price' => 1100, 'rental_price_per_day' => 70, 'copies' => 3],
            ['title' => "Harry Potter and the Philosopher's Stone", 'author' => 'J.K. Rowling',  'isbn' => '978-0439708180', 'purchase_price' => 1200, 'rental_price_per_day' => 80, 'copies' => 4],
            ['title' => 'The Alchemist',                       'author' => 'Paulo Coelho',        'isbn' => '978-0062315007', 'purchase_price' => 750,  'rental_price_per_day' => 45, 'copies' => 2],
        ];

        foreach ($books as $idx => $data) {
            $copyCount = $data['copies'];
            unset($data['copies']);

            $book = Book::updateOrCreate(
                ['isbn' => $data['isbn']],
                array_merge($data, ['is_available' => true])
            );

            // Seed copies if none exist yet
            if ($book->copies()->count() === 0) {
                $bookNum = str_pad($idx + 1, 3, '0', STR_PAD_LEFT);
                for ($c = 0; $c < $copyCount; $c++) {
                    $letter = chr(65 + $c); // A, B, C …
                    BookCopy::create([
                        'book_id'   => $book->id,
                        'copy_code' => "BK-{$bookNum}-{$letter}",
                        'status'    => 'available',
                    ]);
                }
            }
        }

        $this->command->info('Books seeded: ' . count($books) . ' books with copies');
    }
}
