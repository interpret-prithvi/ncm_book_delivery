@extends('layouts.admin')

@section('title', 'Manage Rentals')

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
            <h1 class="text-2xl font-bold text-gray-900">Manage Rentals</h1>
            <p class="mt-1 text-sm text-gray-600">View and manage all book rental records</p>
        </div>

        <!-- Filters -->
        <div class="flex flex-col sm:flex-row gap-3 mb-6">
            <form action="{{ route('admin.rentals.index') }}" method="GET" class="flex flex-wrap gap-2 flex-1">
                <div class="relative flex-1 min-w-[200px] max-w-md">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Search student or book…"
                           class="w-full px-4 py-2.5 pl-10 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <svg class="absolute left-3 top-3 h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <select name="status" onchange="this.form.submit()"
                        class="px-3 py-2.5 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="all"      {{ request('status', 'all') === 'all'      ? 'selected' : '' }}>All Status</option>
                    <option value="active"   {{ request('status') === 'active'   ? 'selected' : '' }}>Active</option>
                    <option value="overdue"  {{ request('status') === 'overdue'  ? 'selected' : '' }}>Overdue</option>
                    <option value="returned" {{ request('status') === 'returned' ? 'selected' : '' }}>Returned</option>
                </select>
                @if(request('search') || (request('status') && request('status') !== 'all'))
                    <a href="{{ route('admin.rentals.index') }}" class="px-3 py-2.5 border border-gray-300 rounded-md text-sm text-gray-600 hover:bg-gray-50">Clear</a>
                @endif
            </form>
            <a href="{{ route('admin.returns') }}" class="inline-flex items-center px-4 py-2.5 border border-orange-300 text-orange-700 rounded-md text-sm font-medium hover:bg-orange-50 flex-shrink-0">
                <svg class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Returns & Fines
            </a>
        </div>

        <!-- Rentals Table -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Student</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Book</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden md:table-cell">Rented On</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Due Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($rentals as $rental)
                            @php
                                $statusClass = match($rental['status']) {
                                    'active'   => 'bg-green-100 text-green-800',
                                    'overdue'  => 'bg-red-100 text-red-800',
                                    'returned' => 'bg-gray-100 text-gray-600',
                                    default    => 'bg-gray-100 text-gray-600',
                                };
                                $rowClass = $rental['status'] === 'overdue' ? 'bg-red-50' : '';
                            @endphp
                            <tr class="hover:bg-gray-50 {{ $rowClass }}">
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $rental['id'] }}</td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900">{{ $rental['student'] }}</div>
                                    <div class="text-xs text-gray-500">{{ $rental['email'] }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900">{{ $rental['book'] }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap hidden md:table-cell">
                                    <div class="text-sm text-gray-600">{{ $rental['rented_at'] }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm {{ $rental['status'] === 'overdue' ? 'text-red-600 font-medium' : 'text-gray-600' }}">
                                        {{ $rental['due_at'] }}
                                    </div>
                                    @if($rental['status'] === 'returned')
                                        <div class="text-xs text-gray-400">Returned: {{ $rental['returned_at'] }}</div>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $statusClass }}">
                                        {{ ucfirst($rental['status']) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm">
                                    @if(in_array($rental['status'], ['active', 'overdue']))
                                        <a href="{{ route('admin.returns') }}" class="text-orange-600 hover:text-orange-800 text-xs font-medium">
                                            Process Return
                                        </a>
                                    @else
                                        <span class="text-gray-400 text-xs">Completed</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center text-sm text-gray-500">No rental records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-3 bg-gray-50 border-t border-gray-200 text-xs text-gray-500">
                Showing {{ count($rentals) }} rental(s)
            </div>
        </div>

    </div>
</div>
@endsection
