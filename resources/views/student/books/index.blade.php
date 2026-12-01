@extends('layouts.student')

@section('title', 'Browse Books')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Browse Books</h1>
            <p class="mt-1 text-sm text-gray-600">
                Find books to purchase or rent
            </p>
        </div>

        <!-- Search -->
        <div class="max-w-md mb-8">
            <form action="{{ route('student.books.index') }}" method="GET" class="relative">
                <input
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search books by title or author..."
                    class="w-full px-4 py-3 pl-10 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                >
                <svg class="absolute left-3 top-3.5 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
                @if(request('search'))
                    <a href="{{ route('student.books.index') }}" class="absolute right-3 top-3.5 text-gray-400 hover:text-gray-600">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </a>
                @endif
            </form>
        </div>

        <!-- Account Restriction Warning -->
        @if(($stats['has_overdue'] ?? false) || ($stats['has_unpaid_fines'] ?? false))
            <div class="mb-6 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <div class="flex">
                    <svg class="h-5 w-5 text-yellow-400 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <div class="flex-1">
                        <h3 class="text-sm font-medium text-yellow-800">Account Restricted</h3>
                        <p class="mt-1 text-sm text-yellow-700">
                            You cannot rent or purchase books due to {{ ($stats['has_overdue'] ?? false) ? 'overdue rentals' : '' }}{{ ($stats['has_overdue'] ?? false) && ($stats['has_unpaid_fines'] ?? false) ? ' and ' : '' }}{{ ($stats['has_unpaid_fines'] ?? false) ? 'unpaid fines' : '' }}.
                        </p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Book Grid -->
        @if(empty($books))
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
                <h3 class="mt-2 text-sm font-semibold text-gray-900">No books found</h3>
                <p class="mt-1 text-sm text-gray-500">
                    Try adjusting your search terms.
                </p>
                <div class="mt-6">
                    <a href="{{ route('student.books.index') }}" class="text-blue-600 hover:text-blue-700 text-sm font-medium">
                        Clear search
                    </a>
                </div>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($books as $book)
                    <x-book-card :book="$book" />
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
