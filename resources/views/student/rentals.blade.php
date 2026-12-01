@extends('layouts.student')

@section('title', 'My Rentals')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">My Rentals</h1>
            <p class="mt-1 text-sm text-gray-600">
                Track your rented books and due dates
            </p>
        </div>

        @if(empty($rentals))
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h3 class="mt-2 text-sm font-semibold text-gray-900">No active rentals</h3>
                <p class="mt-1 text-sm text-gray-500">
                    You haven't rented any books yet.
                </p>
                <div class="mt-6">
                    <a href="{{ route('student.books.index') }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
                        Browse Books
                    </a>
                </div>
            </div>
        @else
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="divide-y divide-gray-200">
                    @foreach($rentals as $rental)
                        <div class="p-6">
                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-20 h-28 bg-gray-100 rounded flex items-center justify-center">
                                    <svg class="h-8 w-8 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>
                                <div class="ml-4 flex-1">
                                    <h3 class="text-lg font-semibold text-gray-900">{{ $rental['title'] }}</h3>
                                    <p class="text-sm text-gray-600">{{ $rental['authors'] }}</p>
                                    <div class="mt-2 grid grid-cols-2 gap-4 text-sm">
                                        <div>
                                            <span class="text-gray-500">Rented On:</span>
                                            <span class="text-gray-900 ml-2">
                                                {{ $rental['rented_at'] instanceof \Carbon\Carbon ? $rental['rented_at']->toDateString() : $rental['rented_at'] }}
                                            </span>
                                        </div>
                                        <div>
                                            <span class="text-gray-500">Due Date:</span>
                                            <span class="ml-2 {{ $rental['is_overdue'] ? 'text-red-600 font-semibold' : 'text-gray-900' }}">
                                                {{ $rental['due_at'] instanceof \Carbon\Carbon ? $rental['due_at']->toDateString() : $rental['due_at'] }}
                                            </span>
                                        </div>
                                        <div>
                                            <span class="text-gray-500">Price Paid:</span>
                                            <span class="text-gray-900 ml-2">NPR {{ number_format($rental['price']) }}</span>
                                        </div>
                                        @if($rental['returned_at'])
                                        <div>
                                            <span class="text-gray-500">Returned:</span>
                                            <span class="text-gray-900 ml-2">
                                                {{ $rental['returned_at'] instanceof \Carbon\Carbon ? $rental['returned_at']->toDateString() : $rental['returned_at'] }}
                                            </span>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                                <div class="ml-4">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium
                                        {{ $rental['status'] === 'active' ? 'bg-green-100 text-green-800' :
                                           ($rental['status'] === 'overdue' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800') }}">
                                        {{ ucfirst($rental['status']) }}
                                    </span>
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
