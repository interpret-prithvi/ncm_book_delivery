@extends('layouts.public')

@section('title', $book['title'])

@section('content')
<section class="bg-gray-50 py-12">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

        <a href="{{ route('books.index') }}" class="inline-flex items-center text-blue-600 hover:text-blue-700 mb-6 text-sm">
            <svg class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Back to Books
        </a>

        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-0">

                {{-- Cover --}}
                <div class="bg-gray-100 flex items-center justify-center p-8 md:min-h-[420px]">
                    @if(!empty($book['cover_image']))
                        <img src="{{ $book['cover_image'] }}"
                             alt="{{ $book['title'] }}"
                             class="max-h-80 w-auto rounded-md shadow-lg object-contain"
                             onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
                        <div class="hidden items-center justify-center">
                            <svg class="h-24 w-24 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                            </svg>
                        </div>
                    @else
                        <svg class="h-24 w-24 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    @endif
                </div>

                {{-- Details --}}
                <div class="md:col-span-2 p-8 flex flex-col justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 mb-1">{{ $book['title'] }}</h1>
                        @if(!empty($book['subtitle']))
                            <p class="text-base text-gray-500 mb-2">{{ $book['subtitle'] }}</p>
                        @endif
                        <p class="text-gray-600 mb-4">by <span class="font-medium">{{ $book['author'] }}</span></p>

                        {{-- Rating --}}
                        @if(!empty($book['rating']))
                        <div class="flex items-center gap-2 mb-4">
                            <div class="flex">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="h-4 w-4 {{ $i <= round($book['rating']) ? 'text-yellow-400' : 'text-gray-200' }}"
                                         fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                            </div>
                            <span class="text-sm text-gray-600">{{ number_format($book['rating'], 1) }}
                                @if(!empty($book['ratings_count']))
                                    <span class="text-gray-400">({{ number_format($book['ratings_count']) }} ratings)</span>
                                @endif
                            </span>
                        </div>
                        @endif

                        {{-- Metadata --}}
                        <dl class="grid grid-cols-2 gap-x-6 gap-y-2 text-sm mb-5">
                            @if(!empty($book['isbn']))
                            <div><dt class="text-gray-400">ISBN</dt><dd class="font-mono font-medium">{{ $book['isbn'] }}</dd></div>
                            @endif
                            @if(!empty($book['publisher']))
                            <div><dt class="text-gray-400">Publisher</dt><dd class="font-medium">{{ $book['publisher'] }}</dd></div>
                            @endif
                            @if(!empty($book['published_date']))
                            <div><dt class="text-gray-400">Published</dt><dd class="font-medium">{{ $book['published_date'] }}</dd></div>
                            @endif
                            @if(!empty($book['page_count']))
                            <div><dt class="text-gray-400">Pages</dt><dd class="font-medium">{{ number_format($book['page_count']) }}</dd></div>
                            @endif
                            @if(!empty($book['categories']))
                            <div class="col-span-2"><dt class="text-gray-400">Category</dt><dd class="font-medium">{{ implode(', ', (array)$book['categories']) }}</dd></div>
                            @endif
                            <div><dt class="text-gray-400">Status</dt>
                                <dd><span class="inline-flex px-2 py-0.5 rounded text-xs font-medium {{ $book['available'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ $book['available'] ? 'Available' : 'Unavailable' }}
                                </span></dd>
                            </div>
                        </dl>

                        {{-- Pricing --}}
                        <div class="flex items-baseline gap-6 border-t border-gray-100 pt-5 mb-6">
                            <div>
                                <p class="text-xs text-gray-400 mb-0.5">Purchase</p>
                                <p class="text-2xl font-bold text-gray-900">NPR {{ number_format($book['purchase_price']) }}</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-400 mb-0.5">Rental / day</p>
                                <p class="text-xl font-bold text-blue-600">NPR {{ number_format($book['rental_price']) }}</p>
                            </div>
                        </div>
                    </div>

                    {{-- CTA --}}
                    @guest
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 text-sm text-yellow-800">
                            <a href="{{ route('login') }}" class="font-semibold hover:underline">Login</a> or
                            <a href="{{ route('register') }}" class="font-semibold hover:underline">Register</a>
                            to purchase or rent this book.
                        </div>
                    @else
                        <div class="flex flex-col sm:flex-row gap-3">
                            <button {{ $book['available'] ? '' : 'disabled' }}
                                    class="flex-1 py-3 rounded-lg font-semibold text-sm transition-colors
                                           {{ $book['available'] ? 'bg-blue-600 text-white hover:bg-blue-700' : 'bg-gray-200 text-gray-400 cursor-not-allowed' }}">
                                {{ $book['available'] ? 'Purchase Book' : 'Unavailable' }}
                            </button>
                            <button {{ $book['available'] ? '' : 'disabled' }}
                                    class="flex-1 py-3 rounded-lg font-semibold text-sm transition-colors
                                           {{ $book['available'] ? 'bg-white border-2 border-blue-600 text-blue-600 hover:bg-blue-50' : 'bg-gray-200 text-gray-400 cursor-not-allowed' }}">
                                {{ $book['available'] ? 'Rent Book' : 'Unavailable' }}
                            </button>
                        </div>
                        @if(!empty($book['preview_link']))
                        <a href="{{ $book['preview_link'] }}" target="_blank" rel="noopener"
                           class="mt-3 text-center text-sm text-blue-500 hover:underline">
                            Preview on Google Books →
                        </a>
                        @endif
                    @endguest
                </div>
            </div>

            {{-- Description --}}
            <div class="border-t border-gray-100 p-8">
                <h2 class="text-base font-semibold text-gray-900 mb-3">About this book</h2>
                <p class="text-gray-600 leading-relaxed text-sm">{{ $book['description'] }}</p>
            </div>
        </div>

    </div>
</section>
@endsection
