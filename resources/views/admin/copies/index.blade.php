@extends('layouts.admin')

@section('title', 'Manage Copies')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Manage Copies</h1>
            <p class="mt-1 text-sm text-gray-600">Track physical book copies and their current status</p>
        </div>

        <!-- Search + Filter -->
        <div class="flex flex-col sm:flex-row gap-3 mb-6">
            <form action="{{ route('admin.copies.index') }}" method="GET" class="flex gap-2 flex-1">
                <div class="relative flex-1 max-w-md">
                    <input type="text" name="search" value="{{ request('search') }}"
                           placeholder="Search by copy ID, title, or status…"
                           class="w-full px-4 py-2.5 pl-10 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <svg class="absolute left-3 top-3 h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <select name="status" onchange="this.form.submit()"
                        class="px-3 py-2.5 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <option value="all" {{ request('status', 'all') === 'all' ? 'selected' : '' }}>All Status</option>
                    <option value="available"   {{ request('status') === 'available'   ? 'selected' : '' }}>Available</option>
                    <option value="rented"      {{ request('status') === 'rented'      ? 'selected' : '' }}>Rented</option>
                    <option value="unavailable" {{ request('status') === 'unavailable' ? 'selected' : '' }}>Unavailable</option>
                </select>
                @if(request('search') || (request('status') && request('status') !== 'all'))
                    <a href="{{ route('admin.copies.index') }}" class="px-3 py-2.5 border border-gray-300 rounded-md text-sm text-gray-600 hover:bg-gray-50 flex-shrink-0">Clear</a>
                @endif
            </form>
        </div>

        <!-- Status Summary Badges -->
        <div class="flex gap-3 mb-6 flex-wrap">
            @php
                $allCopies = $copies; // already filtered; total shown below
            @endphp
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                Available: {{ count(array_filter($copies, fn($c) => $c['status'] === 'available')) }}
            </span>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                Rented: {{ count(array_filter($copies, fn($c) => $c['status'] === 'rented')) }}
            </span>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                Unavailable: {{ count(array_filter($copies, fn($c) => $c['status'] === 'unavailable')) }}
            </span>
        </div>

        <!-- Copies Table -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Copy ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Book Title</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden sm:table-cell">ISBN</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden md:table-cell">Current Renter</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden lg:table-cell">Due Date</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($copies as $copy)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-mono font-medium text-gray-900">{{ $copy['copy_id'] }}</div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="text-sm text-gray-900">{{ $copy['title'] }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap hidden sm:table-cell">
                                    <div class="text-xs text-gray-500 font-mono">{{ $copy['isbn'] }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $statusClass = match($copy['status']) {
                                            'available'   => 'bg-green-100 text-green-800',
                                            'rented'      => 'bg-yellow-100 text-yellow-800',
                                            'unavailable' => 'bg-red-100 text-red-800',
                                            default       => 'bg-gray-100 text-gray-600',
                                        };
                                    @endphp
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium {{ $statusClass }}">
                                        {{ ucfirst($copy['status']) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap hidden md:table-cell">
                                    <div class="text-sm text-gray-600">{{ $copy['renter'] ?? '—' }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap hidden lg:table-cell">
                                    @if($copy['due_date'])
                                        <div class="text-sm text-gray-600">{{ $copy['due_date'] }}</div>
                                    @else
                                        <span class="text-gray-400">—</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <span x-data="{ open: false }">
                                        <button @click="open = true" type="button" class="text-blue-600 hover:text-blue-900 text-xs">Details</button>
                                        <!-- Details modal -->
                                        <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-40"
                                             @keydown.escape.window="open = false">
                                            <div @click.outside="open = false" class="bg-white rounded-lg shadow-xl max-w-sm w-full p-6">
                                                <div class="flex items-center justify-between mb-4">
                                                    <h3 class="text-base font-semibold text-gray-900">Copy Details</h3>
                                                    <button @click="open = false" class="text-gray-400 hover:text-gray-600">
                                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                                                    </button>
                                                </div>
                                                <dl class="space-y-3 text-sm">
                                                    <div class="flex justify-between"><dt class="text-gray-500">Copy ID</dt><dd class="font-mono font-medium">{{ $copy['copy_id'] }}</dd></div>
                                                    <div class="flex justify-between"><dt class="text-gray-500">Book</dt><dd class="font-medium text-right max-w-[180px]">{{ $copy['title'] }}</dd></div>
                                                    <div class="flex justify-between"><dt class="text-gray-500">ISBN</dt><dd class="font-mono">{{ $copy['isbn'] }}</dd></div>
                                                    <div class="flex justify-between"><dt class="text-gray-500">Status</dt>
                                                        <dd><span class="inline-flex px-2 py-0.5 rounded text-xs font-medium {{ $statusClass }}">{{ ucfirst($copy['status']) }}</span></dd>
                                                    </div>
                                                    <div class="flex justify-between"><dt class="text-gray-500">Renter</dt><dd>{{ $copy['renter'] ?? '—' }}</dd></div>
                                                    <div class="flex justify-between"><dt class="text-gray-500">Due Date</dt><dd>{{ $copy['due_date'] ?? '—' }}</dd></div>
                                                </dl>
                                                <div class="mt-6 flex justify-end">
                                                    <button @click="open = false" class="px-4 py-2 bg-gray-100 text-gray-700 rounded-md text-sm hover:bg-gray-200">Close</button>
                                                </div>
                                            </div>
                                        </div>
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-12 text-center text-sm text-gray-500">No copies found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-3 bg-gray-50 border-t border-gray-200 text-xs text-gray-500">
                Showing {{ count($copies) }} copy/copies
            </div>
        </div>
    </div>
</div>

<style>[x-cloak] { display: none !important; }</style>
@endsection
