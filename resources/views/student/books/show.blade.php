@extends('layouts.student')

@section('title', $book['title'])

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <a href="{{ route('student.books.index') }}" class="inline-flex items-center text-blue-600 hover:text-blue-700 mb-6">
            <svg class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Books
        </a>

        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3500)"
                 class="mb-6 flex items-center justify-between bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
                <span class="text-sm">{{ session('success') }}</span>
                <button @click="show = false" class="ml-4 text-green-600">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif

        @php
            $thumbnail  = $book['thumbnail_url'] ?? $book['cover_image'] ?? null;
            $authors    = is_array($book['authors'] ?? null)
                            ? implode(', ', $book['authors'])
                            : ($book['author'] ?? 'Unknown Author');
            $isbn       = $book['isbn_13'] ?? $book['isbn'] ?? null;
            $price      = $book['price'] ?? $book['purchase_price'] ?? 0;
            $restricted = ($stats['has_overdue'] ?? false) || ($stats['has_unpaid_fines'] ?? false);
            $available  = $book['available'] ?? $book['is_active'] ?? true;
        @endphp

        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 p-8">

                {{-- Cover --}}
                <div class="aspect-[3/4] bg-gray-100 rounded-lg overflow-hidden flex items-center justify-center">
                    @if($thumbnail)
                        <img src="{{ $thumbnail }}" alt="{{ $book['title'] }}"
                             class="w-full h-full object-cover"
                             onerror="this.style.display='none'">
                    @else
                        <svg class="h-32 w-32 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    @endif
                </div>

                {{-- Details --}}
                <div class="flex flex-col justify-center">
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ $book['title'] }}</h1>
                    <p class="text-lg text-gray-600 mb-4">by {{ $authors }}</p>

                    <div class="space-y-2 mb-6 text-sm">
                        @if($isbn)
                        <div class="flex items-center">
                            <span class="text-gray-500 w-28">ISBN-13:</span>
                            <span class="text-gray-900 font-medium font-mono">{{ $isbn }}</span>
                        </div>
                        @endif
                        @if(!empty($book['publisher']))
                        <div class="flex items-center">
                            <span class="text-gray-500 w-28">Publisher:</span>
                            <span class="text-gray-900">{{ $book['publisher'] }}</span>
                        </div>
                        @endif
                        @if(!empty($book['published_date']))
                        <div class="flex items-center">
                            <span class="text-gray-500 w-28">Published:</span>
                            <span class="text-gray-900">{{ $book['published_date'] }}</span>
                        </div>
                        @endif
                        @if(!empty($book['page_count']))
                        <div class="flex items-center">
                            <span class="text-gray-500 w-28">Pages:</span>
                            <span class="text-gray-900">{{ $book['page_count'] }}</span>
                        </div>
                        @endif
                    </div>

                    {{-- Price --}}
                    <div class="border-t border-gray-200 pt-5 mb-5">
                        <div class="flex items-baseline gap-3">
                            <span class="text-3xl font-bold text-gray-900">NPR {{ number_format($price) }}</span>
                            <span class="text-gray-400 text-sm">purchase price</span>
                        </div>
                    </div>

                    {{-- Restriction warning --}}
                    @if($restricted)
                        <div class="mb-4 bg-yellow-50 border border-yellow-200 rounded-md p-3">
                            <p class="text-sm text-yellow-800">
                                You cannot purchase due to
                                @if($stats['has_overdue'] ?? false) overdue rentals@endif
                                @if(($stats['has_overdue'] ?? false) && ($stats['has_unpaid_fines'] ?? false)) and @endif
                                @if($stats['has_unpaid_fines'] ?? false) unpaid fines@endif.
                                <a href="{{ route('student.fines') }}" class="underline ml-1">View fines →</a>
                            </p>
                        </div>
                    @endif

                    {{-- Add to Cart --}}
                    @if(!$restricted && $available)
                        <form action="{{ route('student.cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="book_id"   value="{{ $book['id'] }}">
                            <input type="hidden" name="title"     value="{{ $book['title'] }}">
                            <input type="hidden" name="price"     value="{{ $price }}">
                            <input type="hidden" name="thumbnail" value="{{ $thumbnail }}">
                            <button type="submit"
                                    class="w-full bg-blue-600 text-white px-6 py-3 rounded-md font-semibold hover:bg-blue-700 transition-colors flex items-center justify-center gap-2">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                Add to Cart
                            </button>
                        </form>
                    @else
                        <button disabled
                                class="w-full bg-gray-200 text-gray-500 px-6 py-3 rounded-md font-semibold cursor-not-allowed">
                            {{ $restricted ? 'Account Restricted' : 'Currently Unavailable' }}
                        </button>
                    @endif

                    {{-- View Cart link --}}
                    <a href="{{ route('student.cart') }}"
                       class="mt-3 block text-center text-sm text-blue-600 hover:underline">
                        View Cart →
                    </a>
                </div>
            </div>

            {{-- Description --}}
            @if(!empty($book['description']))
            <div class="border-t border-gray-200 p-8">
                <h2 class="text-xl font-semibold text-gray-900 mb-4">Description</h2>
                <p class="text-gray-600 leading-relaxed">{{ $book['description'] }}</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
