@extends('layouts.admin')

@section('title', 'Order #{{ $order[\'id\'] }}')

@section('content')
<div class="py-8" x-data="orderActions()">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Toast -->
        <div x-show="toast.show" x-cloak x-transition
             class="fixed top-6 right-6 z-50 flex items-center bg-green-600 text-white px-5 py-3 rounded-lg shadow-lg text-sm max-w-xs">
            <svg class="h-5 w-5 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <span x-text="toast.message"></span>
        </div>

        <div class="mb-6">
            <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center text-sm text-blue-600 hover:text-blue-700 mb-4">
                <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to Orders
            </a>
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Order #{{ $order['id'] }}</h1>
                    <p class="mt-1 text-sm text-gray-600">Placed on {{ $order['order_date'] }}</p>
                </div>
                @php
                    $isPaid = in_array($order['status'], ['paid','processing','shipped','delivered']);
                    $statusClass = match($order['status']) {
                        'delivered'      => 'bg-green-100 text-green-800',
                        'shipped'        => 'bg-blue-100 text-blue-800',
                        'processing'     => 'bg-yellow-100 text-yellow-800',
                        'paid'           => 'bg-teal-100 text-teal-800',
                        'cancelled'      => 'bg-red-100 text-red-800',
                        'payment_failed' => 'bg-red-100 text-red-800',
                        default          => 'bg-gray-100 text-gray-600',
                    };
                    $paymentClass = $isPaid ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800';
                @endphp
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $paymentClass }}">
                        Payment: {{ $isPaid ? 'Paid' : 'Unpaid' }}
                    </span>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium {{ $statusClass }}">
                        {{ ucfirst(str_replace('_', ' ', $order['status'])) }}
                    </span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Order Items -->
            <div class="lg:col-span-2 space-y-4">
                <div class="bg-white rounded-lg shadow-sm border border-gray-200">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h2 class="text-sm font-semibold text-gray-900 uppercase tracking-wide">Books Ordered</h2>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @foreach($order['books'] as $book)
                        <div class="px-6 py-4 flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="h-10 w-8 bg-gray-100 rounded flex items-center justify-center flex-shrink-0">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $book['title'] }}</div>
                                    <div class="text-xs text-gray-500">Qty: {{ $book['qty'] }}</div>
                                </div>
                            </div>
                            <div class="text-sm font-medium text-gray-900">NPR {{ number_format($book['price'] * $book['qty']) }}</div>
                        </div>
                        @endforeach
                    </div>
                    <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 space-y-2">
                        <div class="flex justify-between text-sm text-gray-600">
                            <span>Subtotal</span>
                            <span>NPR {{ number_format($order['subtotal']) }}</span>
                        </div>
                        <div class="flex justify-between text-sm text-gray-600">
                            <span>Shipping Charge</span>
                            <span>{{ $order['shipping_charge'] > 0 ? 'NPR ' . number_format($order['shipping_charge']) : 'Free' }}</span>
                        </div>
                        <div class="flex justify-between text-base font-bold text-gray-900 pt-2 border-t border-gray-200">
                            <span>Total</span>
                            <span>NPR {{ number_format($order['total']) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar: Student + Actions -->
            <div class="space-y-4">
                <!-- Student Info -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
                    <h2 class="text-sm font-semibold text-gray-900 uppercase tracking-wide mb-4">Student Details</h2>
                    <div class="space-y-2">
                        <div class="flex items-center space-x-2">
                            <div class="h-9 w-9 bg-blue-100 rounded-full flex items-center justify-center flex-shrink-0">
                                <span class="text-sm font-bold text-blue-700">{{ substr($order['student'], 0, 1) }}</span>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-900">{{ $order['student'] }}</p>
                                <p class="text-xs text-gray-500">{{ $order['email'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Update Order Status -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
                    <h2 class="text-sm font-semibold text-gray-900 uppercase tracking-wide mb-4">Update Status</h2>
                    <form action="{{ route('admin.orders.show', $order['id']) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="space-y-3">
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">Order Status</label>
                                <select name="status"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    @foreach(['pending_payment','paid','processing','shipped','delivered','cancelled','payment_failed'] as $s)
                                    <option value="{{ $s }}" {{ $order['status'] === $s ? 'selected' : '' }}>
                                        {{ ucfirst(str_replace('_', ' ', $s)) }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="w-full px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700">
                                Save Changes
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Order Timeline -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
                    <h2 class="text-sm font-semibold text-gray-900 uppercase tracking-wide mb-4">Order Timeline</h2>
                    <ol class="relative border-l border-gray-200 ml-2 space-y-4">
                        <li class="ml-4">
                            <div class="absolute -left-1.5 h-3 w-3 rounded-full bg-green-500 border-2 border-white"></div>
                            <div class="text-xs font-medium text-gray-900">Order Placed</div>
                            <div class="text-xs text-gray-500">{{ $order['order_date'] }}</div>
                        </li>
                        @if(in_array($order['status'], ['processing', 'shipped', 'delivered']))
                        <li class="ml-4">
                            <div class="absolute -left-1.5 h-3 w-3 rounded-full bg-blue-500 border-2 border-white"></div>
                            <div class="text-xs font-medium text-gray-900">Processing</div>
                        </li>
                        @endif
                        @if(in_array($order['status'], ['shipped', 'delivered']))
                        <li class="ml-4">
                            <div class="absolute -left-1.5 h-3 w-3 rounded-full bg-blue-500 border-2 border-white"></div>
                            <div class="text-xs font-medium text-gray-900">Shipped</div>
                            @if($order['tracking_number'])
                            <div class="text-xs text-gray-400">Tracking: {{ $order['tracking_number'] }}</div>
                            @endif
                        </li>
                        @endif
                        @if($order['status'] === 'delivered')
                        <li class="ml-4">
                            <div class="absolute -left-1.5 h-3 w-3 rounded-full bg-green-600 border-2 border-white"></div>
                            <div class="text-xs font-medium text-green-700">Delivered</div>
                        </li>
                        @else
                        <li class="ml-4 opacity-40">
                            <div class="absolute -left-1.5 h-3 w-3 rounded-full bg-gray-300 border-2 border-white"></div>
                            <div class="text-xs font-medium text-gray-400">Delivery Pending</div>
                        </li>
                        @endif
                    </ol>
                </div>
            </div>
        </div>

    </div>
</div>

<style>[x-cloak] { display: none !important; }</style>

<script>
function orderActions() {
    return {
        deliveryStatus: '{{ $order['delivery_status'] }}',
        paymentStatus: '{{ $order['payment_status'] }}',
        toast: { show: false, message: '' },
        updateStatus() {
            this.showToast('Order #{{ $order['id'] }} status updated successfully.');
        },
        showToast(message) {
            this.toast = { show: true, message };
            setTimeout(() => this.toast.show = false, 3500);
        }
    };
}
</script>
@endsection
