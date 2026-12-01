@extends('layouts.superadmin')

@section('title', 'Manage Roles')

@section('content')
<div class="py-8" x-data="rolesPage()">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Hidden form submitted by Alpine when confirmed --}}
        <form id="role-form" method="POST" action="" class="hidden">
            @csrf
            @method('PUT')
            <input type="hidden" name="role" id="role-form-value">
        </form>

        <!-- Confirmation modal -->
        <div x-show="modal.show" x-cloak
             class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black bg-opacity-40"
             @keydown.escape.window="modal.show = false">
            <div @click.outside="modal.show = false" class="bg-white rounded-lg shadow-xl max-w-sm w-full p-6">
                <div class="flex items-center mb-4">
                    <div class="flex-shrink-0 bg-violet-100 rounded-full p-2 mr-3">
                        <svg class="h-5 w-5 text-violet-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>
                    <h3 class="text-base font-semibold text-gray-900">Confirm Role Change</h3>
                </div>
                <p class="text-sm text-gray-600 mb-2">
                    Change <strong x-text="modal.userName"></strong>'s role from
                    <strong x-text="modal.oldRole"></strong> to
                    <strong x-text="modal.newRole"></strong>?
                </p>
                <div class="flex justify-end space-x-3 mt-4">
                    <button @click="modal.show = false" type="button"
                            class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Cancel
                    </button>
                    <button @click="submitRoleChange()" type="button"
                            class="px-4 py-2 border border-transparent rounded-md text-sm font-medium text-white bg-violet-600 hover:bg-violet-700">
                        Confirm
                    </button>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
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

        <div class="mb-6">
            <h1 class="text-2xl font-bold text-gray-900">Manage Roles</h1>
            <p class="mt-1 text-sm text-gray-600">Assign Student or Admin roles to users</p>
        </div>

        <!-- Role legend -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-6">
            @foreach([
                ['role' => 'student', 'desc' => 'Browse books, rent, and purchase.'],
                ['role' => 'admin',   'desc' => 'Manage books, rentals, and orders.'],
            ] as $def)
            <div class="bg-white rounded-lg border border-gray-200 p-4">
                <p class="text-sm font-semibold text-gray-900 capitalize">{{ $def['role'] }}</p>
                <p class="text-xs text-gray-500 mt-0.5">{{ $def['desc'] }}</p>
            </div>
            @endforeach
        </div>

        <!-- Search + Filter -->
        <form action="{{ route('superadmin.roles.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3 mb-6">
            <div class="relative flex-1 max-w-md">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Search by name or email…"
                       class="w-full px-4 py-2.5 pl-10 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
                <svg class="absolute left-3 top-3 h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
            <select name="role" onchange="this.form.submit()"
                    class="px-3 py-2.5 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
                <option value="all"        {{ request('role','all') === 'all'        ? 'selected' : '' }}>All Roles</option>
                <option value="student"    {{ request('role') === 'student'    ? 'selected' : '' }}>Student</option>
                <option value="admin"      {{ request('role') === 'admin'      ? 'selected' : '' }}>Admin</option>
                <option value="superadmin" {{ request('role') === 'superadmin' ? 'selected' : '' }}>Superadmin</option>
            </select>
            @if(request('search') || (request('role') && request('role') !== 'all'))
                <a href="{{ route('superadmin.roles.index') }}"
                   class="px-3 py-2.5 border border-gray-300 rounded-md text-sm text-gray-600 hover:bg-gray-50">Clear</a>
            @endif
        </form>

        <!-- Table -->
        <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider hidden sm:table-cell">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Current Role</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Assign Role</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Apply</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($users as $user)
                        @php
                            $roleColors   = ['superadmin' => 'bg-violet-100 text-violet-800', 'admin' => 'bg-orange-100 text-orange-800', 'student' => 'bg-blue-100 text-blue-800'];
                            $avatarColors = ['superadmin' => 'bg-violet-600', 'admin' => 'bg-orange-500', 'student' => 'bg-blue-500'];
                        @endphp
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="flex items-center space-x-3">
                                    <div class="h-9 w-9 rounded-full flex-shrink-0 flex items-center justify-center text-sm font-bold text-white {{ $avatarColors[$user['role']] ?? 'bg-gray-400' }}">
                                        {{ strtoupper(substr($user['name'], 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="text-sm font-medium text-gray-900">{{ $user['name'] }}</div>
                                        <div class="text-xs text-gray-500 sm:hidden">{{ $user['email'] }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap hidden sm:table-cell text-sm text-gray-600">{{ $user['email'] }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex px-2 py-0.5 rounded text-xs font-medium {{ $roleColors[$user['role']] ?? 'bg-gray-100 text-gray-600' }}">
                                    {{ ucfirst($user['role']) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                <select id="role_select_{{ $user['id'] }}"
                                        class="px-3 py-1.5 border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
                                    <option value="student"    {{ $user['role'] === 'student' ? 'selected' : '' }}>Student</option>
                                    <option value="admin"      {{ $user['role'] === 'admin'   ? 'selected' : '' }}>Admin</option>
                                </select>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                <button type="button"
                                        @click="openModal(
                                            {{ $user['id'] }},
                                            @js($user['name']),
                                            @js($user['role']),
                                            document.getElementById('role_select_{{ $user['id'] }}').value
                                        )"
                                        data-action="{{ route('superadmin.roles.update', $user['id']) }}"
                                        class="inline-flex items-center px-3 py-1.5 border border-violet-300 text-violet-700 rounded-md text-xs font-medium hover:bg-violet-50">
                                    Apply
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-sm text-gray-500">No users found.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-6 py-3 bg-gray-50 border-t border-gray-200 text-xs text-gray-500">
                Showing {{ count($users) }} user(s)
            </div>
        </div>

    </div>
</div>

<script>
function rolesPage() {
    return {
        modal: { show: false, userId: null, userName: '', oldRole: '', newRole: '', formAction: '' },
        openModal(userId, userName, oldRole, newRole) {
            if (oldRole === newRole) return; // nothing to change
            // get the form action from the button's data attribute
            const btn = document.querySelector(`[data-action*="${userId}"]`);
            this.modal = {
                show: true,
                userId,
                userName,
                oldRole: this.cap(oldRole),
                newRole: this.cap(newRole),
                formAction: btn ? btn.dataset.action : '',
                roleValue: newRole,
            };
        },
        submitRoleChange() {
            const form = document.getElementById('role-form');
            form.action = this.modal.formAction;
            document.getElementById('role-form-value').value = this.modal.roleValue;
            this.modal.show = false;
            form.submit();
        },
        cap(s) { return s.charAt(0).toUpperCase() + s.slice(1); }
    };
}
</script>
@endsection
