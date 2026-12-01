@extends('layouts.student')

@section('title', 'Fines')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Outstanding Fines</h1>
            <p class="mt-1 text-sm text-gray-600">
                View and pay your outstanding fines
            </p>
        </div>

        <!-- Total Fines Summary -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500">Total Outstanding Fines</p>
                    <p class="text-3xl font-bold text-gray-900">NPR {{ number_format($totalFines ?? 150) }}</p>
                </div>
                <button class="bg-blue-600 text-white px-6 py-3 rounded-md font-semibold hover:bg-blue-700 transition-colors duration-150">
                    Pay All Fines
                </button>
            </div>
        </div>

        @if($fines->isEmpty())
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <h3 class="mt-2 text-sm font-semibold text-gray-900">No outstanding fines</h3>
                <p class="mt-1 text-sm text-gray-500">
                    You have no unpaid fines.
                </p>
            </div>
        @else
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="divide-y divide-gray-200">
                    @foreach($fines as $fine)
                        <div class="p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h3 class="text-lg font-semibold text-gray-900">
                                        {{ $fine['reason'] }}
                                    </h3>
                                    <p class="text-sm text-gray-600">{{ $fine['book_title'] }}</p>
                                    <p class="text-sm text-gray-500 mt-1">
                                        Issued: {{ $fine['issued_date'] }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="text-2xl font-bold text-gray-900">NPR {{ number_format($fine['amount']) }}</p>
                                    <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium {{ $fine['status'] === 'unpaid' ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                        {{ ucfirst($fine['status']) }}
                                    </span>
                                </div>
                            </div>
                            @if($fine['status'] === 'unpaid')
                                <div class="mt-4 flex justify-end">
                                    <button class="bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium hover:bg-blue-700 transition-colors duration-150">
                                        Pay Fine
                                    </button>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
