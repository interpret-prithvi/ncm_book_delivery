@extends('layouts.admin')

@section('title', 'Manage Orders')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                 class="mb-6 flex items-center justify-between bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
                <span class="text-sm">{{ session('success') }}</span>
                <button @click="show = false" class="text-green-600 hover:text-green-800 ml-4">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Manage Orders</h1>
            <p class="mt-1 text-sm text-gray-600">View purchase orders, payment and delivery status</p>
        </div>

        <!-- Filter Tabs -->
        <div class="flex space-x-1 mb-6 overflow-x-auto">
            @php
                $filters = [
                    'all'             => 'All',
                    'pending_payment' => 'Pending Payment',
                    'paid'            => 'Paid',
                    'processing'      => 'Processing',
                    'shipped'         => 'Shipped',
                    'delivered'       => 'Delivered',
                    'cancelled'       => 'Cancelled',
                ];
            @endphp
            @foreach($filters as $value => $label)
                <a href="{{ route('admin.orders.index') }}?status={{ $value }}"
                   class="flex-shrink-0 px-4 py-2 rounded-md text-sm font-medium {{ request('status', 'all') === $value ? 'bg-blue-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <!-- Orders Table -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden sm:table-cell">Books</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden md:table-cell">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Payment</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Delivery</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($orders as $order)
                            @php
                                $isPaid = in_array($order['status'], ['paid','processing','shipped','delivered']);
                                $paymentClass = $isPaid ? 'bg-green-100 text-green-800' : ($order['status'] === 'payment_failed' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800');
                                $statusClass = match($order['status']) {
                                    'delivered'       => 'bg-green-100 text-green-800',
                                    'shipped'         => 'bg-blue-100 text-blue-800',
                                    'processing'      => 'bg-yellow-100 text-yellow-800',
                                    'paid'            => 'bg-teal-100 text-teal-800',
                                    'cancelled'       => 'bg-red-100 text-red-800',
                                    'payment_failed'  => 'bg-red-100 text-red-800',
                                    default           => 'bg-gray-100 text-gray-600',
                                };
                            @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-semibold text-gray-900">#{{ $order['id'] }}</div>
                                    <div class="text-xs text-gray-500">{{ $order['order_date'] }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $order['student'] }}</div>
                                    <div class="text-xs text-gray-500">{{ $order['email'] }}</div>
                                </td>
                                <td class="px-6 py-4 hidden sm:table-cell">
                                    <div class="text-sm text-gray-900">{{ count($order['books']) }} book(s)</div>
                                    <div class="text-xs text-gray-500 truncate max-w-[180px]">
                                        {{ collect($order['books'])->pluck('title')->implode(', ') }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap hidden md:table-cell">
                                    <div class="text-sm font-medium text-gray-900">NPR {{ number_format($order['total']) }}</div>
                                    @if($order['shipping_charge'] > 0)
                                        <div class="text-xs text-gray-400">+NPR {{ number_format($order['shipping_charge']) }} shipping</div>
                                    @else
                                        <div class="text-xs text-green-600">Free shipping</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $paymentClass }}">
                                        {{ $isPaid ? 'Paid' : 'Unpaid' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $statusClass }}">
                                        {{ ucfirst(str_replace('_', ' ', $order['status'])) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <a href="{{ route('admin.orders.show', $order['id']) }}" class="text-blue-600 hover:text-blue-900 text-sm font-medium">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-sm text-gray-500">No orders found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-3 bg-gray-50 border-t border-gray-200 text-xs text-gray-500">
                Showing {{ count($orders) }} order(s)
            </div>
        </div>

    </div>
</div>
@endsection
