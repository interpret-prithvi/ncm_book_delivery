@extends('layouts.student')

@section('title', 'Payment History')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Payment History</h1>
            <p class="mt-1 text-sm text-gray-600">
                View your past transactions
            </p>
        </div>

        @if($payments->isEmpty())
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                </svg>
                <h3 class="mt-2 text-sm font-semibold text-gray-900">No payment history</h3>
                <p class="mt-1 text-sm text-gray-500">
                    You haven't made any payments yet.
                </p>
            </div>
        @else
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="divide-y divide-gray-200">
                    @foreach($payments as $payment)
                        <div class="p-6">
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="flex items-center space-x-3">
                                        <h3 class="text-lg font-semibold text-gray-900">
                                            {{ ucfirst($payment['provider']) }} Payment
                                        </h3>
                                        @php
                                            $statusClass = match($payment['status']) {
                                                'paid'     => 'bg-green-100 text-green-800',
                                                'pending'  => 'bg-yellow-100 text-yellow-800',
                                                'failed'   => 'bg-red-100 text-red-800',
                                                'refunded' => 'bg-blue-100 text-blue-800',
                                                default    => 'bg-gray-100 text-gray-600',
                                            };
                                        @endphp
                                        <span class="inline-flex items-center px-2 py-1 rounded text-xs font-medium {{ $statusClass }}">
                                            {{ ucfirst($payment['status']) }}
                                        </span>
                                    </div>
                                    @if($payment['ref_id'])
                                    <p class="text-sm text-gray-500 mt-1">Ref: {{ $payment['ref_id'] }}</p>
                                    @endif
                                    <p class="text-sm text-gray-500 mt-1">{{ $payment['date'] }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-2xl font-bold text-gray-900">NPR {{ number_format($payment['amount']) }}</p>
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
