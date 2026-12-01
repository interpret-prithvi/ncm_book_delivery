@extends('layouts.admin')

@section('title', 'Returns & Fines')

@section('content')
<div class="py-8" x-data="returnsPage()">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <!-- Toast -->
        <div x-show="toast.show" x-cloak x-transition
             class="fixed top-6 right-6 z-50 flex items-center bg-green-600 text-white px-5 py-3 rounded-lg shadow-lg text-sm max-w-xs">
            <svg class="h-5 w-5 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            <span x-text="toast.message"></span>
        </div>

        <!-- Return Modal -->
        <div x-show="modal.show" x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-40"
             @keydown.escape.window="modal.show = false">
            <div @click.outside="modal.show = false" class="bg-white rounded-lg shadow-xl max-w-md w-full p-6">
                <h3 class="text-base font-semibold text-gray-900 mb-4">Record Return</h3>
                <div class="space-y-3 text-sm mb-5">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Student</span>
                        <span class="font-medium" x-text="modal.student"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Book</span>
                        <span class="font-medium text-right max-w-[220px]" x-text="modal.book"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">Return Date</span>
                        <span class="font-medium">{{ date('Y-m-d') }}</span>
                    </div>
                    <div x-show="modal.fine > 0" class="flex justify-between p-3 bg-red-50 rounded-lg border border-red-200">
                        <span class="text-red-700 font-medium">Outstanding Fine</span>
                        <span class="text-red-700 font-bold" x-text="'NPR ' + modal.fine.toLocaleString()"></span>
                    </div>
                </div>
                <div x-show="modal.fine > 0" class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Fine Payment Status</label>
                    <select x-model="modal.fineStatus"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="paid">Paid</option>
                        <option value="waived">Waived</option>
                        <option value="pending">Pending Collection</option>
                    </select>
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Condition on Return</label>
                    <select x-model="modal.condition"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <option value="good">Good</option>
                        <option value="damaged">Damaged</option>
                        <option value="lost">Lost</option>
                    </select>
                </div>
                <div class="flex justify-end space-x-3">
                    <button @click="modal.show = false" type="button"
                            class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Cancel
                    </button>
                    <button @click="confirmReturn()" type="button"
                            class="px-6 py-2 border border-transparent rounded-md text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
                        Confirm Return
                    </button>
                </div>
            </div>
        </div>

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Returns &amp; Fines</h1>
            <p class="mt-1 text-sm text-gray-600">Record book returns and manage overdue fines</p>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-8">
            <div class="bg-white rounded-lg border border-gray-200 p-4 shadow-sm">
                <p class="text-xs font-medium text-gray-500 uppercase tracking-wide">Active Rentals</p>
                <p class="text-2xl font-bold text-gray-900 mt-1">
                    {{ count(array_filter($activeRentals, fn($r) => $r['status'] === 'active')) }}
                </p>
            </div>
            <div class="bg-white rounded-lg border border-red-200 p-4 shadow-sm">
                <p class="text-xs font-medium text-red-500 uppercase tracking-wide">Overdue Rentals</p>
                <p class="text-2xl font-bold text-red-700 mt-1">
                    {{ count(array_filter($activeRentals, fn($r) => $r['status'] === 'overdue')) }}
                </p>
            </div>
            <div class="bg-white rounded-lg border border-orange-200 p-4 shadow-sm">
                <p class="text-xs font-medium text-orange-500 uppercase tracking-wide">Total Fines Pending</p>
                @php $totalFines = array_sum(array_column($activeRentals, 'fine')); @endphp
                <p class="text-2xl font-bold text-orange-700 mt-1">NPR {{ number_format($totalFines) }}</p>
            </div>
        </div>

        <!-- Overdue Section -->
        @php $overdueRentals  = array_filter($activeRentals, fn($r) => $r['status'] === 'overdue');
             $activeOnlyRentals = array_filter($activeRentals, fn($r) => $r['status'] === 'active');
        @endphp

        @if(count($overdueRentals) > 0)
        <div class="mb-8">
            <h2 class="text-sm font-semibold text-red-700 mb-3 flex items-center uppercase tracking-wide">
                <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                Overdue Rentals
            </h2>
            <div class="bg-white rounded-lg shadow-sm border border-red-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-red-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Book</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Due Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Days Overdue</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fine</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($overdueRentals as $rental)
                            <tr class="bg-red-50 hover:bg-red-100">
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $rental['student'] }}</div>
                                    <div class="text-xs text-gray-500">{{ $rental['email'] }}</div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $rental['book'] }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm text-red-700 font-medium">{{ $rental['due_at'] }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-red-200 text-red-900">
                                        {{ $rental['days_overdue'] }} day(s)
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-bold text-red-700">NPR {{ number_format($rental['fine']) }}</div>
                                    <div class="text-xs text-gray-400">@ NPR 10/day</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <button type="button"
                                            @click="openReturn({{ $rental['id'] }}, @js($rental['student']), @js($rental['book']), {{ $rental['fine'] }})"
                                            class="inline-flex items-center px-3 py-1.5 border border-transparent rounded-md text-xs font-medium text-white bg-red-600 hover:bg-red-700">
                                        Record Return
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif

        <!-- Active Rentals Section -->
        @if(count($activeOnlyRentals) > 0)
        <div>
            <h2 class="text-sm font-semibold text-gray-700 mb-3 flex items-center uppercase tracking-wide">
                <svg class="h-4 w-4 mr-2 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Active Rentals
            </h2>
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Book</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden md:table-cell">Rented On</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Due Date</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Action</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($activeOnlyRentals as $rental)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $rental['student'] }}</div>
                                    <div class="text-xs text-gray-500">{{ $rental['email'] }}</div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-900">{{ $rental['book'] }}</td>
                                <td class="px-6 py-4 whitespace-nowrap hidden md:table-cell text-sm text-gray-600">{{ $rental['rented_at'] }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $rental['due_at'] }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <button type="button"
                                            @click="openReturn({{ $rental['id'] }}, @js($rental['student']), @js($rental['book']), 0)"
                                            class="inline-flex items-center px-3 py-1.5 border border-green-300 text-green-700 rounded-md text-xs font-medium hover:bg-green-50">
                                        Record Return
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @endif

        @if(count($activeRentals) === 0)
            <div class="text-center py-16 bg-white rounded-lg border border-gray-200">
                <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                <p class="mt-3 text-sm text-gray-500">No active or overdue rentals at the moment.</p>
            </div>
        @endif

    </div>
</div>

<style>[x-cloak] { display: none !important; }</style>

<script>
function returnsPage() {
    return {
        modal: {
            show: false, rentalId: null, student: '', book: '', fine: 0,
            fineStatus: 'paid', condition: 'good'
        },
        toast: { show: false, message: '' },
        openReturn(id, student, book, fine) {
            this.modal = { show: true, rentalId: id, student, book, fine, fineStatus: 'paid', condition: 'good' };
        },
        confirmReturn() {
            const msg = this.modal.fine > 0
                ? `Return recorded. Fine of NPR ${this.modal.fine.toLocaleString()} marked as "${this.modal.fineStatus}".`
                : `Return recorded for "${this.modal.book}".`;
            this.modal.show = false;
            this.showToast(msg);
        },
        showToast(message) {
            this.toast = { show: true, message };
            setTimeout(() => this.toast.show = false, 4000);
        }
    };
}
</script>
@endsection
