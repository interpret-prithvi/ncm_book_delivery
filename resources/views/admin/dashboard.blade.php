@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                 class="mb-6 flex items-center justify-between bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
                <span class="text-sm">{{ session('success') }}</span>
                <button @click="show = false" class="text-green-600 hover:text-green-800">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif

        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Admin Dashboard</h1>
            <p class="mt-1 text-sm text-gray-600">Overview of bookstore operations</p>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-8">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-blue-100 rounded-full p-3">
                        <svg class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-xs font-medium text-gray-500">Total Books</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['total_books'] }}</p>
                    </div>
                </div>
                <a href="{{ route('admin.books.index') }}" class="mt-3 block text-xs text-blue-600 hover:underline">Manage →</a>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-green-100 rounded-full p-3">
                        <svg class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-xs font-medium text-gray-500">Unpaid Fines</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['unpaid_fines'] }}</p>
                    </div>
                </div>
                <a href="{{ route('admin.returns') }}" class="mt-3 block text-xs text-blue-600 hover:underline">Review →</a>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-yellow-100 rounded-full p-3">
                        <svg class="h-5 w-5 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-xs font-medium text-gray-500">Active Rentals</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['active_rentals'] }}</p>
                    </div>
                </div>
                <a href="{{ route('admin.rentals.index') }}?status=active" class="mt-3 block text-xs text-blue-600 hover:underline">View →</a>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-red-100 rounded-full p-3">
                        <svg class="h-5 w-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-xs font-medium text-gray-500">Overdue</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['overdue_rentals'] }}</p>
                    </div>
                </div>
                <a href="{{ route('admin.returns') }}" class="mt-3 block text-xs text-red-600 hover:underline">Review →</a>
            </div>

            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0 bg-purple-100 rounded-full p-3">
                        <svg class="h-5 w-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-xs font-medium text-gray-500">Total Orders</p>
                        <p class="text-2xl font-bold text-gray-900">{{ $stats['total_orders'] }}</p>
                    </div>
                </div>
                <a href="{{ route('admin.orders.index') }}" class="mt-3 block text-xs text-blue-600 hover:underline">Manage →</a>
            </div>
        </div>

        <!-- Recent Activity -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Recent Rentals -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <h2 class="text-base font-semibold text-gray-900">Recent Rentals</h2>
                    <a href="{{ route('admin.rentals.index') }}" class="text-xs text-blue-600 hover:underline">View all</a>
                </div>
                <div class="divide-y divide-gray-100">
                    @foreach($recentRentals as $rental)
                    <div class="px-6 py-4 flex items-center justify-between">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-gray-900 truncate">{{ $rental['book'] }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">{{ $rental['student'] }} &mdash; Due: {{ $rental['due_at'] }}</p>
                        </div>
                        @php
                            $statusMap = ['active' => 'bg-green-100 text-green-800', 'overdue' => 'bg-red-100 text-red-800', 'returned' => 'bg-gray-100 text-gray-600'];
                        @endphp
                        <span class="ml-3 flex-shrink-0 inline-flex items-center px-2 py-1 rounded text-xs font-medium {{ $statusMap[$rental['status']] ?? 'bg-gray-100 text-gray-600' }}">
                            {{ ucfirst($rental['status']) }}
                        </span>
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Recent Orders -->
            <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <h2 class="text-base font-semibold text-gray-900">Recent Orders</h2>
                    <a href="{{ route('admin.orders.index') }}" class="text-xs text-blue-600 hover:underline">View all</a>
                </div>
                <div class="divide-y divide-gray-100">
                    @foreach($recentOrders as $order)
                    <div class="px-6 py-4 flex items-center justify-between">
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-gray-900">Order #{{ $order['id'] }}</p>
                            <p class="text-xs text-gray-500 mt-0.5">{{ count($order['books']) }} book(s) &mdash; NPR {{ number_format($order['total']) }} &mdash; {{ $order['student'] }}</p>
                        </div>
                        @php
                            $statusMap = ['processing' => 'bg-blue-100 text-blue-800', 'shipped' => 'bg-yellow-100 text-yellow-800', 'delivered' => 'bg-green-100 text-green-800', 'pending_payment' => 'bg-gray-100 text-gray-600', 'paid' => 'bg-green-100 text-green-800', 'cancelled' => 'bg-red-100 text-red-800'];
                        @endphp
                        <span class="ml-3 flex-shrink-0 inline-flex items-center px-2 py-1 rounded text-xs font-medium {{ $statusMap[$order['status']] ?? 'bg-gray-100 text-gray-600' }}">
                            {{ ucfirst(str_replace('_', ' ', $order['status'])) }}
                        </span>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
