@extends('layouts.student')

@section('title', 'Dashboard')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Welcome --}}
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Welcome back, {{ Auth::user()->name }}!</h1>
            <p class="mt-1 text-sm text-gray-500">Here's an overview of your account activity.</p>
        </div>

        {{-- Account restriction warning --}}
        @if($stats['has_overdue'] || $stats['has_unpaid_fines'])
        <div class="mb-6 flex gap-3 bg-yellow-50 border border-yellow-200 rounded-lg p-4">
            <svg class="h-5 w-5 text-yellow-500 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <div>
                <p class="text-sm font-medium text-yellow-800">Account Restricted</p>
                <p class="text-sm text-yellow-700 mt-0.5">
                    You have
                    @if($stats['has_overdue']) <strong>overdue rentals</strong>@endif
                    @if($stats['has_overdue'] && $stats['has_unpaid_fines']) and @endif
                    @if($stats['has_unpaid_fines']) <strong>unpaid fines</strong>@endif.
                    Please clear these to rent or purchase new books.
                    <a href="{{ route('student.fines') }}" class="underline ml-1">View fines →</a>
                </p>
            </div>
        </div>
        @endif

        {{-- Stat Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-8">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 flex items-center gap-4">
                <div class="h-11 w-11 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                    <svg class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-gray-500 font-medium">Active Rentals</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['active_rentals'] }}</p>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 flex items-center gap-4">
                <div class="h-11 w-11 bg-red-100 rounded-full flex items-center justify-center flex-shrink-0">
                    <svg class="h-5 w-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-gray-500 font-medium">Outstanding Fines</p>
                    <p class="text-2xl font-bold text-gray-900">NPR {{ number_format($stats['outstanding_fines']) }}</p>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 flex items-center gap-4">
                <div class="h-11 w-11 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                    <svg class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-gray-500 font-medium">Total Orders</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $stats['total_orders'] }}</p>
                </div>
            </div>
        </div>

        {{-- Two-column: Recent activity + Quick links --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10">

            {{-- Recent activity --}}
            <div class="lg:col-span-2 bg-white rounded-xl shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <h2 class="text-sm font-semibold text-gray-900">Recent Activity</h2>
                    <a href="{{ route('student.rentals') }}" class="text-xs text-blue-600 hover:underline">View all</a>
                </div>
                <div class="divide-y divide-gray-100">
                    @forelse($recentRentals as $rental)
                    @php
                        $statusClass = match($rental->status ?? 'active') {
                            'overdue'  => 'bg-red-100 text-red-800',
                            'returned' => 'bg-gray-100 text-gray-600',
                            default    => 'bg-green-100 text-green-800',
                        };
                        $title  = $rental->book?->title ?? 'Unknown Book';
                        $due    = $rental->due_at instanceof \Carbon\Carbon ? $rental->due_at->toDateString() : $rental->due_at;
                        $status = $rental->status;
                    @endphp
                    <div class="px-6 py-4 flex items-center justify-between">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-gray-900 truncate">{{ $title }}</p>
                            <p class="text-xs text-gray-400 mt-0.5">Due: {{ $due }}</p>
                        </div>
                        <span class="ml-4 flex-shrink-0 inline-flex px-2 py-0.5 rounded text-xs font-medium {{ $statusClass }}">
                            {{ ucfirst($status) }}
                        </span>
                    </div>
                    @empty
                    <div class="px-6 py-8 text-center text-sm text-gray-400">No rental activity yet.</div>
                    @endforelse
                </div>
            </div>

            {{-- Quick links --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                <h2 class="text-sm font-semibold text-gray-900 mb-4">Quick Links</h2>
                <div class="space-y-2">
                    <a href="{{ route('student.books.index') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-blue-50 text-sm font-medium text-gray-700 hover:text-blue-700 transition-colors">
                        <svg class="h-4 w-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        Browse Books
                    </a>
                    <a href="{{ route('student.cart') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-blue-50 text-sm font-medium text-gray-700 hover:text-blue-700 transition-colors">
                        <svg class="h-4 w-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        My Cart
                    </a>
                    <a href="{{ route('student.rentals') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-blue-50 text-sm font-medium text-gray-700 hover:text-blue-700 transition-colors">
                        <svg class="h-4 w-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        My Rentals
                    </a>
                    <a href="{{ route('student.fines') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-red-50 text-sm font-medium text-gray-700 hover:text-red-600 transition-colors">
                        <svg class="h-4 w-4 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Fines & Payments
                    </a>
                    <a href="{{ route('student.profile') }}"
                       class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-blue-50 text-sm font-medium text-gray-700 hover:text-blue-700 transition-colors">
                        <svg class="h-4 w-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        My Profile
                    </a>
                </div>
            </div>
        </div>

        {{-- Featured Books from Google Books API --}}
        @if(!empty($featuredBooks))
        <div>
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-xl font-bold text-gray-900">Browse Books</h2>
                    <p class="text-sm text-gray-500 mt-0.5">Popular titles available to buy or rent</p>
                </div>
                <a href="{{ route('student.books.index') }}"
                   class="text-sm text-blue-600 font-medium hover:underline">
                    View all →
                </a>
            </div>

            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-4 gap-5">
                @foreach($featuredBooks as $book)
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow flex flex-col">
                    {{-- Cover --}}
                    <a href="{{ route('student.books.show', $book['id']) }}" class="block bg-gray-100 overflow-hidden" style="aspect-ratio:2/3">
                        @if(!empty($book['cover_image']) || !empty($book['thumbnail_url']))
                            <img src="{{ $book['thumbnail_url'] ?? $book['cover_image'] }}"
                                 alt="{{ $book['title'] }}"
                                 class="w-full h-full object-cover"
                                 loading="lazy"
                                 onerror="this.parentElement.innerHTML='<div class=\'w-full h-full flex items-center justify-center\'><svg class=\'h-14 w-14 text-gray-300\' fill=\'none\' viewBox=\'0 0 24 24\' stroke=\'currentColor\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'1\' d=\'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13\'/></svg></div>'">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <svg class="h-14 w-14 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                            </div>
                        @endif
                    </a>

                    {{-- Info --}}
                    <div class="p-3 flex flex-col flex-1">
                        <h3 class="text-sm font-semibold text-gray-900 line-clamp-2 leading-snug mb-1">
                            {{ $book['title'] }}
                        </h3>
                        <p class="text-xs text-gray-500 mb-2">{{ $book['author'] }}</p>

                        @if(!empty($book['rating']))
                        <div class="flex items-center gap-1 mb-2">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="h-3 w-3 {{ $i <= round($book['rating']) ? 'text-yellow-400' : 'text-gray-200' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                            <span class="text-xs text-gray-400 ml-0.5">{{ number_format($book['rating'], 1) }}</span>
                        </div>
                        @endif

                        <div class="mt-auto">
                            <p class="text-xs font-bold text-gray-900 mb-0.5">NPR {{ number_format($book['purchase_price'] ?? $book['price'] ?? 0) }}</p>
                            <a href="{{ route('student.books.show', $book['id']) }}"
                               class="block w-full text-center py-1.5 text-xs font-medium bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

    </div>
</div>
@endsection
