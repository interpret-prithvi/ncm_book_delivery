@extends('layouts.superadmin')

@section('title', 'Manage Users')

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

        @if(session('error'))
            <div class="mb-6 flex items-center bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg">
                <svg class="h-4 w-4 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                <span class="text-sm">{{ session('error') }}</span>
            </div>
        @endif

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Manage Users</h1>
                <p class="mt-1 text-sm text-gray-500">View, edit, and manage all system accounts</p>
            </div>
        </div>

        {{-- Search + Filters --}}
        <form action="{{ route('superadmin.users.index') }}" method="GET" class="flex flex-wrap gap-3 mb-6">
            <div class="relative flex-1 min-w-[180px] max-w-sm">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search name or email…"
                       class="w-full pl-9 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
                <svg class="absolute left-3 top-3 h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <select name="role" onchange="this.form.submit()" class="px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-violet-500 bg-white">
                <option value="all"        {{ request('role','all') === 'all'        ? 'selected' : '' }}>All Roles</option>
                <option value="student"    {{ request('role') === 'student'    ? 'selected' : '' }}>Student</option>
                <option value="admin"      {{ request('role') === 'admin'      ? 'selected' : '' }}>Admin</option>
                <option value="superadmin" {{ request('role') === 'superadmin' ? 'selected' : '' }}>Superadmin</option>
            </select>
            <select name="status" onchange="this.form.submit()" class="px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-violet-500 bg-white">
                <option value="all"       {{ request('status','all') === 'all'       ? 'selected' : '' }}>All Status</option>
                <option value="active"    {{ request('status') === 'active'    ? 'selected' : '' }}>Active</option>
                <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
            </select>
            <button type="submit" class="px-4 py-2.5 bg-violet-600 text-white text-sm font-medium rounded-lg hover:bg-violet-700">Search</button>
            @if(request('search') || (request('role') && request('role') !== 'all') || (request('status') && request('status') !== 'all'))
                <a href="{{ route('superadmin.users.index') }}" class="px-3 py-2.5 border border-gray-300 rounded-lg text-sm text-gray-600 hover:bg-gray-50">Clear</a>
            @endif
        </form>

        @if($users->isEmpty())
            <div class="text-center py-16 bg-white rounded-xl border border-gray-200">
                <p class="text-sm text-gray-500">No users match your filters.</p>
                <a href="{{ route('superadmin.users.index') }}" class="mt-2 inline-block text-xs text-violet-600 hover:underline">Clear filters</a>
            </div>
        @else
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden sm:table-cell">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden md:table-cell">Joined</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($users as $user)
                        @php
                            $roleBadge = match($user->role) {
                                'superadmin' => 'bg-violet-100 text-violet-800',
                                'admin'      => 'bg-orange-100 text-orange-800',
                                default      => 'bg-blue-100 text-blue-800',
                            };
                            $statusBadge = match($user->status) {
                                'active'    => 'bg-green-100 text-green-800',
                                'suspended' => 'bg-red-100 text-red-800',
                                default     => 'bg-gray-100 text-gray-600',
                            };
                            $avatarBg = match($user->role) {
                                'superadmin' => 'bg-violet-600',
                                'admin'      => 'bg-orange-500',
                                default      => 'bg-blue-500',
                            };
                        @endphp
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="h-9 w-9 rounded-full flex-shrink-0 flex items-center justify-center text-sm font-bold text-white {{ $avatarBg }}">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-sm font-medium text-gray-900">{{ $user->name }}</div>
                                        <div class="text-xs text-gray-400 sm:hidden truncate">{{ $user->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap hidden sm:table-cell">
                                <div class="text-sm text-gray-600">{{ $user->email }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium {{ $roleBadge }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusBadge }}">
                                    {{ ucfirst($user->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap hidden md:table-cell">
                                <div class="text-sm text-gray-500">{{ $user->created_at?->toDateString() }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-3">
                                <a href="{{ route('superadmin.users.show', $user->id) }}" class="text-violet-600 hover:text-violet-900">View</a>
                                <a href="{{ route('superadmin.users.edit', $user->id) }}" class="text-blue-600 hover:text-blue-900">Edit</a>
                                <span x-data="{ open: false }">
                                    <button @click="open = true" type="button" class="text-red-500 hover:text-red-700">Delete</button>
                                    <div x-show="open" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-40" @keydown.escape.window="open = false">
                                        <div @click.outside="open = false" class="bg-white rounded-xl shadow-xl max-w-sm w-full p-6">
                                            <p class="text-sm text-gray-600 mb-6">Delete <strong>"{{ $user->name }}"</strong>? This cannot be undone.</p>
                                            <div class="flex justify-end gap-3">
                                                <button @click="open = false" type="button" class="px-4 py-2 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">Cancel</button>
                                                <form action="{{ route('superadmin.users.destroy', $user->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="px-4 py-2 bg-red-600 text-white rounded-lg text-sm font-medium hover:bg-red-700">Yes, Delete</button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Footer: count + pagination --}}
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <p class="text-xs text-gray-500">
                    Showing {{ $users->firstItem() }}–{{ $users->lastItem() }} of {{ $users->total() }} user(s)
                </p>
                {{ $users->links() }}
            </div>
        </div>
        @endif

    </div>
</div>
@endsection
