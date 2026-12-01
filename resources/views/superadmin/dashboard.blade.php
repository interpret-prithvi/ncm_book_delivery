@extends('layouts.superadmin')

@section('title', 'Superadmin Dashboard')

@section('content')
<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                 class="mb-6 flex items-center justify-between bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
                <span class="text-sm">{{ session('success') }}</span>
                <button @click="show = false" class="ml-4 text-green-600 hover:text-green-800">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif

        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900">Superadmin Dashboard</h1>
            <p class="mt-1 text-sm text-gray-600">System-wide user and role overview</p>
        </div>

        {{-- ── Stat Cards ── --}}
        <div class="grid grid-cols-2 md:grid-cols-3 gap-4 mb-8">

            {{-- Total Users --}}
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
                <div class="flex items-center gap-3">
                    <div class="flex-shrink-0 h-11 w-11 bg-slate-100 rounded-full flex items-center justify-center">
                        <svg class="h-5 w-5 text-slate-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500">Total Users</p>
                        <p class="text-3xl font-bold text-gray-900 leading-none mt-0.5">{{ $stats['total_users'] }}</p>
                    </div>
                </div>
                <a href="{{ route('superadmin.users.index') }}" class="mt-4 block text-xs text-violet-600 hover:underline">View all →</a>
            </div>

            {{-- Students --}}
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
                <div class="flex items-center gap-3">
                    <div class="flex-shrink-0 h-11 w-11 bg-blue-100 rounded-full flex items-center justify-center">
                        <svg class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500">Students</p>
                        <p class="text-3xl font-bold text-gray-900 leading-none mt-0.5">{{ $stats['total_students'] }}</p>
                    </div>
                </div>
                <a href="{{ route('superadmin.users.index') }}?role=student" class="mt-4 block text-xs text-violet-600 hover:underline">View →</a>
            </div>

            {{-- Admins --}}
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
                <div class="flex items-center gap-3">
                    <div class="flex-shrink-0 h-11 w-11 bg-orange-100 rounded-full flex items-center justify-center">
                        <svg class="h-5 w-5 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500">Admins</p>
                        <p class="text-3xl font-bold text-gray-900 leading-none mt-0.5">{{ $stats['total_admins'] }}</p>
                    </div>
                </div>
                <a href="{{ route('superadmin.users.index') }}?role=admin" class="mt-4 block text-xs text-violet-600 hover:underline">View →</a>
            </div>

            {{-- Superadmins --}}
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
                <div class="flex items-center gap-3">
                    <div class="flex-shrink-0 h-11 w-11 bg-violet-100 rounded-full flex items-center justify-center">
                        <svg class="h-5 w-5 text-violet-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500">Superadmins</p>
                        <p class="text-3xl font-bold text-gray-900 leading-none mt-0.5">{{ $stats['total_superadmins'] }}</p>
                    </div>
                </div>
                <a href="{{ route('superadmin.users.index') }}?role=superadmin" class="mt-4 block text-xs text-violet-600 hover:underline">View →</a>
            </div>

            {{-- Active --}}
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-5">
                <div class="flex items-center gap-3">
                    <div class="flex-shrink-0 h-11 w-11 bg-green-100 rounded-full flex items-center justify-center">
                        <svg class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500">Active</p>
                        <p class="text-3xl font-bold text-gray-900 leading-none mt-0.5">{{ $stats['active_users'] }}</p>
                    </div>
                </div>
                <a href="{{ route('superadmin.users.index') }}?status=active" class="mt-4 block text-xs text-violet-600 hover:underline">View →</a>
            </div>

            {{-- Suspended --}}
            <div class="bg-white rounded-lg shadow-sm border border-red-100 p-5">
                <div class="flex items-center gap-3">
                    <div class="flex-shrink-0 h-11 w-11 bg-red-100 rounded-full flex items-center justify-center">
                        <svg class="h-5 w-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-gray-500">Suspended</p>
                        <p class="text-3xl font-bold text-red-700 leading-none mt-0.5">{{ $stats['suspended_users'] }}</p>
                    </div>
                </div>
                <a href="{{ route('superadmin.users.index') }}?status=suspended" class="mt-4 block text-xs text-red-600 hover:underline">Review →</a>
            </div>
        </div>

        {{-- ── Role distribution + Recent users ── --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Role Distribution --}}
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                <h2 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-5">Role Distribution</h2>

                @php
                    $total = $stats['total_users'] ?: 1;
                    $bars = [
                        ['label' => 'Students',    'count' => $stats['total_students'],    'bar' => 'bg-blue-500',   'pct' => round($stats['total_students']    / $total * 100)],
                        ['label' => 'Admins',      'count' => $stats['total_admins'],      'bar' => 'bg-orange-400', 'pct' => round($stats['total_admins']      / $total * 100)],
                        ['label' => 'Superadmins', 'count' => $stats['total_superadmins'], 'bar' => 'bg-violet-500', 'pct' => round($stats['total_superadmins'] / $total * 100)],
                    ];
                @endphp

                <div class="space-y-4">
                    @foreach($bars as $b)
                    <div>
                        <div class="flex justify-between text-sm mb-1.5">
                            <span class="font-medium text-gray-700">{{ $b['label'] }}</span>
                            <span class="text-gray-400">{{ $b['count'] }} &bull; {{ $b['pct'] }}%</span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-2">
                            <div class="{{ $b['bar'] }} h-2 rounded-full transition-all" style="width: {{ $b['pct'] }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="mt-6 pt-5 border-t border-gray-100">
                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Account Status</h3>
                    <div class="flex flex-wrap gap-4">
                        <div class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-full bg-green-500"></span>
                            <span class="text-sm text-gray-600">Active <strong class="text-gray-900">{{ $stats['active_users'] }}</strong></span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="h-2.5 w-2.5 rounded-full bg-red-500"></span>
                            <span class="text-sm text-gray-600">Suspended <strong class="text-gray-900">{{ $stats['suspended_users'] }}</strong></span>
                        </div>
                    </div>
                </div>

                <div class="mt-5 pt-4 border-t border-gray-100 grid grid-cols-2 gap-2">
                    <a href="{{ route('superadmin.users.index') }}"
                       class="flex items-center justify-center px-3 py-2 bg-violet-50 text-violet-700 rounded-lg text-xs font-medium hover:bg-violet-100 transition-colors">
                        All Users
                    </a>
                    <a href="{{ route('superadmin.roles.index') }}"
                       class="flex items-center justify-center px-3 py-2 bg-slate-50 text-slate-700 rounded-lg text-xs font-medium hover:bg-slate-100 transition-colors">
                        Manage Roles
                    </a>
                </div>
            </div>

            {{-- Recent Users --}}
            <div class="lg:col-span-2 bg-white rounded-lg shadow-sm border border-gray-200 flex flex-col">
                <div class="px-6 py-4 border-b border-gray-200 flex justify-between items-center">
                    <h2 class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Recent Users</h2>
                    <a href="{{ route('superadmin.users.index') }}" class="text-xs text-violet-600 hover:underline">View all</a>
                </div>
                <div class="divide-y divide-gray-100 flex-1">
                    @forelse($recentUsers as $user)
                    @php
                        // Hardcoded maps — no dynamic class concatenation
                        $roleBadge = match($user['role']) {
                            'superadmin' => 'bg-violet-100 text-violet-800',
                            'admin'      => 'bg-orange-100 text-orange-800',
                            default      => 'bg-blue-100 text-blue-800',
                        };
                        $avatarBg = match($user['role']) {
                            'superadmin' => 'bg-violet-600',
                            'admin'      => 'bg-orange-500',
                            default      => 'bg-blue-500',
                        };
                        $statusBadge = match($user['status']) {
                            'active'    => 'bg-green-100 text-green-700',
                            'suspended' => 'bg-red-100 text-red-700',
                            default     => 'bg-gray-100 text-gray-500',
                        };
                    @endphp
                    <div class="px-6 py-3.5 flex items-center justify-between hover:bg-gray-50 transition-colors">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="h-9 w-9 rounded-full flex-shrink-0 flex items-center justify-center text-sm font-bold text-white {{ $avatarBg }}">
                                {{ strtoupper(substr($user['name'], 0, 1)) }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">{{ $user['name'] }}</p>
                                <p class="text-xs text-gray-400 truncate">{{ $user['email'] }}</p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 ml-3 flex-shrink-0">
                            <span class="inline-flex px-2 py-0.5 rounded text-xs font-medium {{ $roleBadge }}">
                                {{ ucfirst($user['role']) }}
                            </span>
                            <span class="inline-flex px-2 py-0.5 rounded text-xs font-medium {{ $statusBadge }}">
                                {{ ucfirst($user['status']) }}
                            </span>
                            <a href="{{ route('superadmin.users.show', $user['id']) }}"
                               class="ml-1 text-xs text-violet-600 hover:underline font-medium">View</a>
                        </div>
                    </div>
                    @empty
                    <div class="px-6 py-12 text-center text-sm text-gray-400">No users found.</div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
