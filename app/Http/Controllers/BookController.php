<?php

namespace App\Http\Controllers;

use App\Services\GoogleBooksService;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function __construct(private GoogleBooksService $books) {}

    public function index(Request $request)
    {
        $search  = trim($request->input('search', ''));
        $page    = max(1, (int) $request->input('page', 1));
        $perPage = 20;

        $query  = $search !== '' ? $search : 'subject:fiction';
        $result = $this->books->search($query, $page, $perPage);

        if (empty($result['books'])) {
            $result = $this->fallback($search, $page, $perPage);
        }

        return view('books.index', [
            'books'      => $result['books'],
            'total'      => $result['total'],
            'page'       => $result['page'],
            'perPage'    => $result['per_page'],
            'totalPages' => $result['total_pages'],
            'search'     => $search,
            'apiSource'  => $result['source'] ?? 'fallback',
        ]);
    }

    public function show(Request $request, string $id)
    {
        $book = $this->books->getById($id);

        if (!$book) {
            $book = collect($this->books->getFallback())->firstWhere('id', $id);
        }

        abort_if(!$book, 404);

        return view('books.show', compact('book'));
    }

    private function fallback(string $search, int $page, int $perPage): array
    {
        $all = $this->books->getFallback();

        if ($search !== '') {
            $q   = strtolower($search);
            $all = array_values(array_filter($all, fn($b) =>
                str_contains(strtolower($b['title']),  $q) ||
                str_contains(strtolower($b['author']), $q) ||
                str_contains(strtolower($b['isbn_13'] ?? ''), $q)
            ));
        }

        $total = count($all);
        $paged = array_slice($all, ($page - 1) * $perPage, $perPage);

        return [
            'books'       => $paged,
            'total'       => $total,
            'page'        => $page,
            'per_page'    => $perPage,
            'total_pages' => max(1, (int) ceil($total / $perPage)),
            'query'       => $search,
            'source'      => 'fallback',
        ];
    }
}
