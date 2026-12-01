@extends('layouts.superadmin')

@section('title', $user['name'] . ' — User Details')

@section('content')
<div class="py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
                 class="mb-6 flex items-center justify-between bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
                <span class="text-sm">{{ session('success') }}</span>
                <button @click="show = false" class="ml-4 text-green-600 hover:text-green-800">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        @endif

        {{-- Breadcrumb + header --}}
        <div class="mb-6">
            <a href="{{ route('superadmin.users.index') }}"
               class="inline-flex items-center text-sm text-violet-600 hover:text-violet-700 mb-3">
                <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to Users
            </a>
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <h1 class="text-2xl font-bold text-gray-900">User Details</h1>
                <div class="flex gap-2">
                    <a href="{{ route('superadmin.users.edit', $user['id']) }}"
                       class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 bg-white hover:bg-gray-50">
                        <svg class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        Edit User
                    </a>
                    <a href="{{ route('superadmin.roles.index') }}?search={{ urlencode($user['email']) }}"
                       class="inline-flex items-center px-4 py-2 bg-violet-600 text-white rounded-lg text-sm font-medium hover:bg-violet-700">
                        <svg class="h-4 w-4 mr-1.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        Manage Role
                    </a>
                </div>
            </div>
        </div>

        @php
            $roleBadge = match($user['role']) {
                'superadmin' => 'bg-violet-100 text-violet-800',
                'admin'      => 'bg-orange-100 text-orange-800',
                default      => 'bg-blue-100 text-blue-800',
            };
            $statusBadge = match($user['status']) {
                'active'    => 'bg-green-100 text-green-800',
                'suspended' => 'bg-red-100 text-red-800',
                default     => 'bg-gray-100 text-gray-600',
            };
            $avatarBg = match($user['role']) {
                'superadmin' => 'bg-violet-600',
                'admin'      => 'bg-orange-500',
                default      => 'bg-blue-500',
            };
        @endphp

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Profile card --}}
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 flex flex-col items-center text-center">
                <div class="h-20 w-20 rounded-full flex items-center justify-center text-2xl font-bold text-white mb-4 {{ $avatarBg }}">
                    {{ strtoupper(substr($user['name'], 0, 1)) }}
                </div>
                <h2 class="text-lg font-semibold text-gray-900">{{ $user['name'] }}</h2>
                <p class="text-sm text-gray-400 mt-0.5 break-all">{{ $user['email'] }}</p>
                <div class="flex flex-wrap justify-center gap-2 mt-3">
                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium {{ $roleBadge }}">
                        {{ ucfirst($user['role']) }}
                    </span>
                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-medium {{ $statusBadge }}">
                        {{ ucfirst($user['status']) }}
                    </span>
                </div>
                <div class="mt-6 w-full pt-5 border-t border-gray-100 space-y-2 text-left">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500">Joined</span>
                        <span class="font-medium text-gray-800">{{ $user['joined'] }}</span>
                    </div>
                </div>
            </div>

            {{-- Account info + danger zone --}}
            <div class="lg:col-span-2 space-y-5">
                <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
                    <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-5">Account Information</h3>
                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-x-8 gap-y-5 text-sm">
                        <div>
                            <dt class="text-gray-400 mb-0.5">Full Name</dt>
                            <dd class="font-medium text-gray-900">{{ $user['name'] }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-400 mb-0.5">Email</dt>
                            <dd class="font-medium text-gray-900 break-all">{{ $user['email'] }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-400 mb-0.5">Phone</dt>
                            <dd class="font-medium text-gray-900">{{ $user['phone'] ?: '—' }}</dd>
                        </div>
                        <div>
                            <dt class="text-gray-400 mb-0.5">Role</dt>
                            <dd><span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium {{ $roleBadge }}">{{ ucfirst($user['role']) }}</span></dd>
                        </div>
                        <div>
                            <dt class="text-gray-400 mb-0.5">Status</dt>
                            <dd><span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusBadge }}">{{ ucfirst($user['status']) }}</span></dd>
                        </div>
                        <div>
                            <dt class="text-gray-400 mb-0.5">Member Since</dt>
                            <dd class="font-medium text-gray-900">{{ $user['joined'] }}</dd>
                        </div>
                    </dl>
                </div>

                {{-- Danger zone --}}
                <div class="bg-white rounded-xl shadow-sm border border-red-200 p-6">
                    <h3 class="text-xs font-semibold text-red-600 uppercase tracking-wider mb-3">Danger Zone</h3>
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div>
                            <p class="text-sm font-medium text-gray-900">Delete this account</p>
                            <p class="text-xs text-gray-500 mt-0.5">Permanently remove this user. This cannot be undone.</p>
                        </div>
                        <span x-data="{ open: false }" class="flex-shrink-0">
                            <button @click="open = true" type="button"
                                    class="inline-flex items-center px-4 py-2 border border-red-300 text-red-600 rounded-lg text-sm font-medium hover:bg-red-50">
                                Delete Account
                            </button>
                            <div x-show="open" x-cloak
                                 class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-40"
                                 @keydown.escape.window="open = false">
                                <div @click.outside="open = false" class="bg-white rounded-xl shadow-xl max-w-sm w-full p-6">
                                    <div class="flex items-center mb-4">
                                        <div class="flex-shrink-0 bg-red-100 rounded-full p-2 mr-3">
                                            <svg class="h-5 w-5 text-red-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                                            </svg>
                                        </div>
                                        <h3 class="text-base font-semibold text-gray-900">Confirm Delete</h3>
                                    </div>
                                    <p class="text-sm text-gray-600 mb-6">Delete <strong class="text-gray-900">"{{ $user['name'] }}"</strong>? This is permanent.</p>
                                    <div class="flex justify-end gap-3">
                                        <button @click="open = false" type="button"
                                                class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">
                                            Cancel
                                        </button>
                                        <form action="{{ route('superadmin.users.destroy', $user['id']) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-medium hover:bg-red-700">
                                                Yes, Delete
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
