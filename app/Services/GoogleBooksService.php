<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GoogleBooksService
{
    private string $apiKey;
    private string $baseUrl = 'https://www.googleapis.com/books/v1';

    // Cache duration — long enough to avoid quota burn on page refreshes
    private int $cacheTtlMinutes = 360; // 6 hours

    public function __construct()
    {
        $this->apiKey = config('services.google_books.key', '');
    }

    // ---------------------------------------------------------------
    // Public API
    // ---------------------------------------------------------------

    /**
     * Search books. Returns paginated result with normalised book shapes.
     */
    public function search(string $query = 'bestseller', int $page = 1, int $perPage = 20): array
    {
        $startIndex = ($page - 1) * $perPage;
        $cacheKey   = 'gbv2_' . md5($query . '|' . $page . '|' . $perPage);

        $raw = Cache::remember($cacheKey, now()->addMinutes($this->cacheTtlMinutes), function () use ($query, $perPage, $startIndex) {
            return $this->callApi('volumes', [
                'q'          => $query,
                'startIndex' => $startIndex,
                'maxResults' => min($perPage, 40),
                'printType'  => 'books',
                'orderBy'    => 'relevance',
                'key'        => $this->apiKey,
            ]);
        });

        if (!$raw || empty($raw['items'])) {
            return $this->emptyResult($page, $perPage);
        }

        $total = min((int) ($raw['totalItems'] ?? 0), 1000);

        return [
            'books'       => array_values(array_map(fn($i) => $this->normalise($i), $raw['items'])),
            'total'       => $total,
            'page'        => $page,
            'per_page'    => $perPage,
            'total_pages' => max(1, (int) ceil($total / $perPage)),
            'query'       => $query,
            'source'      => 'api',
        ];
    }

    /**
     * Get a single book by Google volume ID.
     */
    public function getById(string $volumeId): ?array
    {
        if (!$volumeId) return null;

        $cacheKey = 'gbv2_vol_' . $volumeId;

        $raw = Cache::remember($cacheKey, now()->addHours(12), function () use ($volumeId) {
            return $this->callApi("volumes/{$volumeId}", ['key' => $this->apiKey]);
        });

        return $raw ? $this->normalise($raw) : null;
    }

    /**
     * Look up metadata by ISBN — for the admin ISBN lookup button.
     */
    public function getByIsbn(string $isbn): ?array
    {
        $clean  = preg_replace('/[^0-9X]/', '', strtoupper($isbn));
        $result = $this->search("isbn:{$clean}", 1, 1);
        return $result['books'][0] ?? null;
    }

    /**
     * Featured books for the home page hero section.
     * Falls back to static data when the API is unavailable.
     */
    public function featured(int $count = 8): array
    {
        $result = $this->search('subject:classic fiction', 1, $count);

        if (!empty($result['books'])) {
            return $result['books'];
        }

        return array_slice($this->staticFallback(), 0, $count);
    }

    /**
     * Expose fallback so BookController can use it too.
     */
    public function getFallback(): array
    {
        return $this->staticFallback();
    }

    private function staticFallback(): array
    {
        return [
            ['id' => 'gb_gatsby',      'title' => 'The Great Gatsby',                         'subtitle' => null, 'author' => 'F. Scott Fitzgerald', 'isbn' => '9780743273565', 'description' => 'A masterpiece of American fiction set in the Jazz Age, exploring decadence, idealism, and the American Dream through the eyes of Jay Gatsby.',                      'cover_image' => 'https://covers.openlibrary.org/b/isbn/9780743273565-L.jpg', 'publisher' => 'Scribner',          'published_date' => '1925', 'page_count' => 180,  'categories' => ['Fiction'], 'rating' => 3.9, 'ratings_count' => 4200000, 'language' => 'en', 'preview_link' => null, 'purchase_price' => 850,  'rental_price' => 50, 'available' => true],
            ['id' => 'gb_mockingbird', 'title' => 'To Kill a Mockingbird',                    'subtitle' => null, 'author' => 'Harper Lee',           'isbn' => '9780061120084', 'description' => 'A Pulitzer Prize-winning novel about racial injustice and the loss of innocence in the American South, narrated by young Scout Finch.',                       'cover_image' => 'https://covers.openlibrary.org/b/isbn/9780061120084-L.jpg', 'publisher' => 'HarperCollins',     'published_date' => '1960', 'page_count' => 324,  'categories' => ['Fiction'], 'rating' => 4.3, 'ratings_count' => 5100000, 'language' => 'en', 'preview_link' => null, 'purchase_price' => 950,  'rental_price' => 60, 'available' => true],
            ['id' => 'gb_1984',        'title' => '1984',                                     'subtitle' => null, 'author' => 'George Orwell',        'isbn' => '9780451524935', 'description' => 'A dystopian social science fiction novel set in a totalitarian surveillance state where Big Brother watches your every move.',                                 'cover_image' => 'https://covers.openlibrary.org/b/isbn/9780451524935-L.jpg', 'publisher' => 'Signet Classic',    'published_date' => '1949', 'page_count' => 328,  'categories' => ['Fiction'], 'rating' => 4.2, 'ratings_count' => 4900000, 'language' => 'en', 'preview_link' => null, 'purchase_price' => 780,  'rental_price' => 45, 'available' => true],
            ['id' => 'gb_pride',       'title' => 'Pride and Prejudice',                      'subtitle' => null, 'author' => 'Jane Austen',          'isbn' => '9780141439518', 'description' => 'Jane Austen\'s beloved novel of manners and romance, following the spirited Elizabeth Bennet.',                                                               'cover_image' => 'https://covers.openlibrary.org/b/isbn/9780141439518-L.jpg', 'publisher' => 'Penguin Classics',  'published_date' => '1813', 'page_count' => 432,  'categories' => ['Fiction'], 'rating' => 4.3, 'ratings_count' => 3800000, 'language' => 'en', 'preview_link' => null, 'purchase_price' => 680,  'rental_price' => 40, 'available' => true],
            ['id' => 'gb_catcher',     'title' => 'The Catcher in the Rye',                   'subtitle' => null, 'author' => 'J.D. Salinger',        'isbn' => '9780316769488', 'description' => 'The story of Holden Caulfield, a teenager from New York who is expelled from prep school and wanders through the city experiencing alienation.',              'cover_image' => 'https://covers.openlibrary.org/b/isbn/9780316769488-L.jpg', 'publisher' => 'Little Brown',      'published_date' => '1951', 'page_count' => 277,  'categories' => ['Fiction'], 'rating' => 3.8, 'ratings_count' => 2900000, 'language' => 'en', 'preview_link' => null, 'purchase_price' => 890,  'rental_price' => 55, 'available' => true],
            ['id' => 'gb_hobbit',      'title' => 'The Hobbit',                               'subtitle' => null, 'author' => 'J.R.R. Tolkien',       'isbn' => '9780547928227', 'description' => 'Bilbo Baggins is swept into an epic quest to reclaim the Dwarf Kingdom of Erebor from the fearsome dragon Smaug.',                                          'cover_image' => 'https://covers.openlibrary.org/b/isbn/9780547928227-L.jpg', 'publisher' => 'Houghton Mifflin',  'published_date' => '1937', 'page_count' => 310,  'categories' => ['Fantasy'], 'rating' => 4.3, 'ratings_count' => 3300000, 'language' => 'en', 'preview_link' => null, 'purchase_price' => 1100, 'rental_price' => 70, 'available' => true],
            ['id' => 'gb_hp1',         'title' => "Harry Potter and the Philosopher's Stone", 'subtitle' => null, 'author' => 'J.K. Rowling',         'isbn' => '9780439708180', 'description' => 'Young Harry discovers he is a wizard and begins his education at Hogwarts School of Witchcraft and Wizardry.',                                              'cover_image' => 'https://covers.openlibrary.org/b/isbn/9780439708180-L.jpg', 'publisher' => 'Scholastic',        'published_date' => '1997', 'page_count' => 309,  'categories' => ['Fantasy'], 'rating' => 4.5, 'ratings_count' => 9200000, 'language' => 'en', 'preview_link' => null, 'purchase_price' => 1200, 'rental_price' => 80, 'available' => true],
            ['id' => 'gb_alchemist',   'title' => 'The Alchemist',                            'subtitle' => null, 'author' => 'Paulo Coelho',         'isbn' => '9780062315007', 'description' => 'A philosophical novel about Santiago, a shepherd boy who follows his dream across the Sahara to the Egyptian pyramids.',                                    'cover_image' => 'https://covers.openlibrary.org/b/isbn/9780062315007-L.jpg', 'publisher' => 'HarperOne',         'published_date' => '1988', 'page_count' => 208,  'categories' => ['Fiction'], 'rating' => 3.9, 'ratings_count' => 2700000, 'language' => 'en', 'preview_link' => null, 'purchase_price' => 750,  'rental_price' => 45, 'available' => true],
            ['id' => 'gb_lotr',        'title' => 'The Lord of the Rings',                    'subtitle' => null, 'author' => 'J.R.R. Tolkien',       'isbn' => '9780544003415', 'description' => 'The epic tale of the Fellowship of the Ring and their quest to destroy the One Ring before the Dark Lord Sauron.',                                          'cover_image' => 'https://covers.openlibrary.org/b/isbn/9780544003415-L.jpg', 'publisher' => 'Houghton Mifflin',  'published_date' => '1954', 'page_count' => 1178, 'categories' => ['Fantasy'], 'rating' => 4.5, 'ratings_count' => 4600000, 'language' => 'en', 'preview_link' => null, 'purchase_price' => 1280, 'rental_price' => 85, 'available' => true],
            ['id' => 'gb_fahrenheit',  'title' => 'Fahrenheit 451',                           'subtitle' => null, 'author' => 'Ray Bradbury',         'isbn' => '9781451673319', 'description' => 'In a future where books are outlawed, fireman Guy Montag begins to question the system he enforces.',                                                       'cover_image' => 'https://covers.openlibrary.org/b/isbn/9781451673319-L.jpg', 'publisher' => 'Simon & Schuster', 'published_date' => '1953', 'page_count' => 256,  'categories' => ['Fiction'], 'rating' => 3.9, 'ratings_count' => 2100000, 'language' => 'en', 'preview_link' => null, 'purchase_price' => 720,  'rental_price' => 48, 'available' => true],
            ['id' => 'gb_brave_new',   'title' => 'Brave New World',                          'subtitle' => null, 'author' => 'Aldous Huxley',        'isbn' => '9780060850524', 'description' => 'Set in a dystopian future where the World State controls society through conditioning, pleasure, and suppression of individuality.',                          'cover_image' => 'https://covers.openlibrary.org/b/isbn/9780060850524-L.jpg', 'publisher' => 'Harper Perennial',  'published_date' => '1932', 'page_count' => 311,  'categories' => ['Fiction'], 'rating' => 3.9, 'ratings_count' => 1900000, 'language' => 'en', 'preview_link' => null, 'purchase_price' => 710,  'rental_price' => 44, 'available' => true],
            ['id' => 'gb_crime',       'title' => 'Crime and Punishment',                     'subtitle' => null, 'author' => 'Fyodor Dostoevsky',    'isbn' => '9780486454115', 'description' => 'Raskolnikov, a destitute student, commits a murder and struggles with the psychological aftermath in 19th-century St. Petersburg.',                        'cover_image' => 'https://covers.openlibrary.org/b/isbn/9780486454115-L.jpg', 'publisher' => 'Dover Publications','published_date' => '1866', 'page_count' => 551,  'categories' => ['Fiction'], 'rating' => 4.2, 'ratings_count' => 1200000, 'language' => 'en', 'preview_link' => null, 'purchase_price' => 820,  'rental_price' => 52, 'available' => true],
            ['id' => 'gb_jane_eyre',   'title' => 'Jane Eyre',                                'subtitle' => null, 'author' => 'Charlotte Brontë',     'isbn' => '9780141441146', 'description' => 'An orphan girl grows into an independent woman and falls in love with her brooding employer, Mr. Rochester.',                                               'cover_image' => 'https://covers.openlibrary.org/b/isbn/9780141441146-L.jpg', 'publisher' => 'Penguin Classics',  'published_date' => '1847', 'page_count' => 532,  'categories' => ['Fiction'], 'rating' => 4.1, 'ratings_count' => 1700000, 'language' => 'en', 'preview_link' => null, 'purchase_price' => 700,  'rental_price' => 42, 'available' => true],
            ['id' => 'gb_moby',        'title' => 'Moby Dick',                                'subtitle' => null, 'author' => 'Herman Melville',      'isbn' => '9780142437247', 'description' => 'Captain Ahab\'s obsessive quest for the great white whale — an epic adventure that explores fate, free will, and obsession.',                              'cover_image' => 'https://covers.openlibrary.org/b/isbn/9780142437247-L.jpg', 'publisher' => 'Penguin Classics',  'published_date' => '1851', 'page_count' => 720,  'categories' => ['Fiction'], 'rating' => 3.5, 'ratings_count' => 890000,  'language' => 'en', 'preview_link' => null, 'purchase_price' => 760,  'rental_price' => 46, 'available' => true],
            ['id' => 'gb_animal_farm', 'title' => 'Animal Farm',                              'subtitle' => null, 'author' => 'George Orwell',        'isbn' => '9780451526342', 'description' => 'A satirical allegorical novella in which farm animals overthrow their farmer to create an equal society that gradually becomes a dictatorship.',             'cover_image' => 'https://covers.openlibrary.org/b/isbn/9780451526342-L.jpg', 'publisher' => 'Signet Classic',    'published_date' => '1945', 'page_count' => 112,  'categories' => ['Fiction'], 'rating' => 3.9, 'ratings_count' => 3100000, 'language' => 'en', 'preview_link' => null, 'purchase_price' => 600,  'rental_price' => 35, 'available' => true],
            ['id' => 'gb_little_women','title' => 'Little Women',                             'subtitle' => null, 'author' => 'Louisa May Alcott',    'isbn' => '9780147514011', 'description' => 'The coming-of-age story of four sisters — Meg, Jo, Beth, and Amy — growing up in Civil War-era New England.',                                             'cover_image' => 'https://covers.openlibrary.org/b/isbn/9780147514011-L.jpg', 'publisher' => 'Puffin Classics',   'published_date' => '1868', 'page_count' => 759,  'categories' => ['Fiction'], 'rating' => 4.1, 'ratings_count' => 1500000, 'language' => 'en', 'preview_link' => null, 'purchase_price' => 730,  'rental_price' => 44, 'available' => true],
            ['id' => 'gb_wuthering',   'title' => 'Wuthering Heights',                       'subtitle' => null, 'author' => 'Emily Brontë',         'isbn' => '9780141439556', 'description' => 'A wild, tempestuous love story between Heathcliff and Catherine Earnshaw set against the bleak Yorkshire moors.',                                          'cover_image' => 'https://covers.openlibrary.org/b/isbn/9780141439556-L.jpg', 'publisher' => 'Penguin Classics',  'published_date' => '1847', 'page_count' => 342,  'categories' => ['Fiction'], 'rating' => 3.9, 'ratings_count' => 1300000, 'language' => 'en', 'preview_link' => null, 'purchase_price' => 680,  'rental_price' => 41, 'available' => true],
            ['id' => 'gb_don_quixote', 'title' => 'Don Quixote',                              'subtitle' => null, 'author' => 'Miguel de Cervantes',  'isbn' => '9780060934347', 'description' => 'A man who reads too many chivalric romances becomes a self-styled knight errant and sets out on absurd adventures with his squire Sancho Panza.',          'cover_image' => 'https://covers.openlibrary.org/b/isbn/9780060934347-L.jpg', 'publisher' => 'HarperCollins',     'published_date' => '1605', 'page_count' => 863,  'categories' => ['Fiction'], 'rating' => 3.9, 'ratings_count' => 530000,  'language' => 'en', 'preview_link' => null, 'purchase_price' => 900,  'rental_price' => 58, 'available' => true],
            ['id' => 'gb_odyssey',     'title' => 'The Odyssey',                              'subtitle' => null, 'author' => 'Homer',                'isbn' => '9780140268867', 'description' => 'The ancient Greek epic following Odysseus on his ten-year journey home after the fall of Troy, facing gods, monsters, and temptation along the way.',     'cover_image' => 'https://covers.openlibrary.org/b/isbn/9780140268867-L.jpg', 'publisher' => 'Penguin Classics',  'published_date' => '800 BC', 'page_count' => 541, 'categories' => ['Poetry'],  'rating' => 3.8, 'ratings_count' => 910000,  'language' => 'en', 'preview_link' => null, 'purchase_price' => 670,  'rental_price' => 40, 'available' => true],
        ];
    }

    // ---------------------------------------------------------------
    // HTTP helper — returns decoded JSON array or null on any error
    // ---------------------------------------------------------------

    private function callApi(string $path, array $params = []): ?array
    {
        try {
            $url      = "{$this->baseUrl}/{$path}";
            $response = Http::timeout(8)->get($url, $params);

            if ($response->status() === 429) {
                Log::warning('Google Books API quota exceeded — serving from cache/fallback');
                return null;
            }

            if ($response->failed()) {
                Log::error('Google Books API error', [
                    'status' => $response->status(),
                    'url'    => $url,
                ]);
                return null;
            }

            $data = $response->json();

            if (isset($data['error'])) {
                Log::warning('Google Books API returned error', ['error' => $data['error']]);
                return null;
            }

            return $data;
        } catch (\Throwable $e) {
            Log::error('Google Books HTTP exception: ' . $e->getMessage());
            return null;
        }
    }

    // ---------------------------------------------------------------
    // Normalise a raw Google Books volume item → our standard shape
    // ---------------------------------------------------------------

    public function normalise(array $item): array
    {
        $info = $item['volumeInfo'] ?? [];

        // Cover image — prefer larger sizes, force HTTPS
        $images = $info['imageLinks'] ?? [];
        $cover  = $images['extraLarge']
               ?? $images['large']
               ?? $images['medium']
               ?? $images['thumbnail']
               ?? $images['smallThumbnail']
               ?? null;

        if ($cover) {
            $cover = str_replace('http://', 'https://', $cover);
            $cover = preg_replace('/&edge=curl/', '', $cover);
            // Request zoom=1 for a cleaner version
            if (!str_contains($cover, 'zoom=')) {
                $cover .= '&zoom=1';
            }
        }

        // Authors
        $author = implode(', ', $info['authors'] ?? []) ?: 'Unknown Author';

        // ISBN — prefer 13
        $isbn = '';
        foreach ($info['industryIdentifiers'] ?? [] as $id) {
            if ($id['type'] === 'ISBN_13') { $isbn = $id['identifier']; break; }
            if ($id['type'] === 'ISBN_10') { $isbn = $id['identifier']; }
        }

        // Deterministic prices from volume ID hash
        $hash          = abs(crc32($item['id'] ?? 'x'));
        $purchasePrice = 600 + ($hash % 800);       // NPR 600–1400
        $rentalPrice   = 30  + (($hash >> 4) % 60); // NPR 30–90

        return [
            'id'             => $item['id'] ?? uniqid('gb_'),
            'title'          => $info['title'] ?? 'Untitled',
            'subtitle'       => $info['subtitle'] ?? null,
            'author'         => $author,
            'isbn'           => $isbn,
            'description'    => $this->truncate($info['description'] ?? 'No description available.', 600),
            'cover_image'    => $cover,
            'publisher'      => $info['publisher'] ?? null,
            'published_date' => $info['publishedDate'] ?? null,
            'page_count'     => $info['pageCount'] ?? null,
            'categories'     => $info['categories'] ?? [],
            'rating'         => $info['averageRating'] ?? null,
            'ratings_count'  => $info['ratingsCount'] ?? 0,
            'language'       => $info['language'] ?? 'en',
            'preview_link'   => $info['previewLink'] ?? null,
            'purchase_price' => $purchasePrice,
            'rental_price'   => $rentalPrice,
            'available'      => true,
        ];
    }

    private function truncate(string $text, int $max): string
    {
        if (mb_strlen($text) <= $max) return $text;
        return mb_substr($text, 0, $max - 1) . '…';
    }

    private function emptyResult(int $page, int $perPage): array
    {
        return [
            'books'       => [],
            'total'       => 0,
            'page'        => $page,
            'per_page'    => $perPage,
            'total_pages' => 0,
            'query'       => '',
            'source'      => 'empty',
        ];
    }
}
