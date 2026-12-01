@extends('layouts.public')

@section('title', $search ? 'Search: ' . $search : 'Book Catalogue')

@section('content')
<section class="bg-gray-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-2">Book Catalogue</h1>
            <p class="text-gray-500">Browse our collection — buy or rent at affordable prices</p>
        </div>

        {{-- Search --}}
        <div class="max-w-xl mx-auto mb-8">
            <form action="{{ route('books.index') }}" method="GET" class="relative">
                <input type="text" name="search" value="{{ $search }}"
                       placeholder="Search by title, author, or ISBN…"
                       class="w-full px-4 py-3 pl-11 pr-10 border border-gray-300 rounded-lg shadow-sm
                              focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                <svg class="absolute left-3.5 top-3.5 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                @if($search)
                    <a href="{{ route('books.index') }}" class="absolute right-3.5 top-3.5 text-gray-400 hover:text-gray-600">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </a>
                @endif
            </form>
        </div>

        {{-- Results meta --}}
        @if($total > 0)
        <div class="flex items-center justify-between mb-5 text-sm text-gray-500">
            <span>
                @if($search)
                    {{ $total }} result(s) for <strong class="text-gray-800">"{{ $search }}"</strong>
                @else
                    Showing {{ count($books) }} of {{ number_format($total) }} books
                @endif
            </span>
            @if($apiSource === 'fallback')
                <span class="text-xs text-amber-600 bg-amber-50 border border-amber-200 px-2 py-0.5 rounded">
                    Offline catalogue
                </span>
            @endif
        </div>
        @endif

        {{-- Grid --}}
        @if(empty($books))
            <div class="text-center py-16">
                <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                <p class="mt-3 text-gray-500">No books found for "{{ $search }}".</p>
                <a href="{{ route('books.index') }}" class="mt-2 inline-block text-blue-600 text-sm hover:underline">Clear search</a>
            </div>
        @else
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-5">
                @foreach($books as $book)
                    <x-book-card :book="$book"/>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if($totalPages > 1)
            <div class="mt-10 flex items-center justify-center gap-2">
                @if($page > 1)
                    <a href="{{ route('books.index', ['search' => $search, 'page' => $page - 1]) }}"
                       class="px-4 py-2 text-sm border border-gray-300 rounded-lg hover:bg-gray-50 text-gray-700">
                        ← Prev
                    </a>
                @endif

                @php
                    $start = max(1, $page - 2);
                    $end   = min($totalPages, $page + 2);
                @endphp

                @for($p = $start; $p <= $end; $p++)
                    <a href="{{ route('books.index', ['search' => $search, 'page' => $p]) }}"
                       class="px-4 py-2 text-sm rounded-lg border
                              {{ $p === $page
                                 ? 'bg-blue-600 text-white border-blue-600'
                                 : 'border-gray-300 text-gray-700 hover:bg-gray-50' }}">
                        {{ $p }}
                    </a>
                @endfor

                @if($page < $totalPages)
                    <a href="{{ route('books.index', ['search' => $search, 'page' => $page + 1]) }}"
                       class="px-4 py-2 text-sm border border-gray-300 rounded-lg hover:bg-gray-50 text-gray-700">
                        Next →
                    </a>
                @endif
            </div>
            <p class="text-center text-xs text-gray-400 mt-3">Page {{ $page }} of {{ $totalPages }}</p>
            @endif
        @endif

    </div>
</section>
@endsection
