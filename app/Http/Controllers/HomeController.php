<?php

namespace App\Http\Controllers;

use App\Services\GoogleBooksService;

class HomeController extends Controller
{
    public function __construct(private GoogleBooksService $books) {}

    public function index()
    {
        // featured() already falls back internally when the API is unavailable
        $featuredBooks = $this->books->featured(8);

        return view('home', compact('featuredBooks'));
    }
}
