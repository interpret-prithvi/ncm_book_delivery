@extends('layouts.superadmin')

@section('title', 'Edit — ' . $user['name'])

@section('content')
<div class="py-8">
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Breadcrumb --}}
        <div class="mb-6">
            <a href="{{ route('superadmin.users.show', $user['id']) }}"
               class="inline-flex items-center text-sm text-violet-600 hover:text-violet-700 mb-3">
                <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to User Details
            </a>
            <h1 class="text-2xl font-bold text-gray-900">Edit User</h1>
            <p class="mt-1 text-sm text-gray-500">Updating account for <strong class="text-gray-700">{{ $user['name'] }}</strong></p>
        </div>

        @if($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                <p class="text-sm font-medium text-red-800 mb-1">Please fix the following errors:</p>
                <ul class="text-sm text-red-700 list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-xl shadow-sm border border-gray-200">
            <form action="{{ route('superadmin.users.update', $user['id']) }}" method="POST" class="p-6 space-y-5">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                    {{-- Name --}}
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">
                            Full Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" id="name" name="name"
                               value="{{ old('name', $user['name']) }}" required
                               class="w-full px-3 py-2.5 border {{ $errors->has('name') ? 'border-red-400' : 'border-gray-300' }} rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
                        @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    {{-- Email --}}
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1">
                            Email Address <span class="text-red-500">*</span>
                        </label>
                        <input type="email" id="email" name="email"
                               value="{{ old('email', $user['email']) }}" required
                               class="w-full px-3 py-2.5 border {{ $errors->has('email') ? 'border-red-400' : 'border-gray-300' }} rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
                        @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    {{-- Phone --}}
                    <div class="sm:col-span-2">
                        <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                        <input type="text" id="phone" name="phone"
                               value="{{ old('phone', $user['phone'] ?? '') }}"
                               class="w-full px-3 py-2.5 border border-gray-300 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-violet-500">
                    </div>
                </div>

                {{-- Account Status — hardcoded cards, no dynamic classes --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">
                        Account Status <span class="text-red-500">*</span>
                    </label>
                    <div class="grid grid-cols-2 gap-3" x-data="{ status: '{{ old('status', $user['status']) }}' }">

                        {{-- Active --}}
                        <label class="cursor-pointer">
                            <input type="radio" name="status" value="active"
                                   x-model="status" class="sr-only">
                            <div :class="status === 'active'
                                    ? 'border-green-500 bg-green-50 ring-1 ring-green-500'
                                    : 'border-gray-200 hover:border-gray-300'"
                                 class="border-2 rounded-lg p-3 transition-colors">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="h-2.5 w-2.5 rounded-full bg-green-500 flex-shrink-0"></span>
                                    <span class="text-sm font-medium text-gray-900">Active</span>
                                </div>
                                <p class="text-xs text-gray-500">User can log in normally</p>
                            </div>
                        </label>

                        {{-- Suspended --}}
                        <label class="cursor-pointer">
                            <input type="radio" name="status" value="suspended"
                                   x-model="status" class="sr-only">
                            <div :class="status === 'suspended'
                                    ? 'border-red-500 bg-red-50 ring-1 ring-red-500'
                                    : 'border-gray-200 hover:border-gray-300'"
                                 class="border-2 rounded-lg p-3 transition-colors">
                                <div class="flex items-center gap-2 mb-1">
                                    <span class="h-2.5 w-2.5 rounded-full bg-red-500 flex-shrink-0"></span>
                                    <span class="text-sm font-medium text-gray-900">Suspended</span>
                                </div>
                                <p class="text-xs text-gray-500">Blocked for violations</p>
                            </div>
                        </label>
                    </div>
                    @error('status')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                {{-- Info note --}}
                <div class="flex items-start gap-2 bg-blue-50 border border-blue-200 rounded-lg p-3">
                    <svg class="h-4 w-4 text-blue-500 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="text-xs text-blue-700">Password changes must be done via the <strong>Forgot Password</strong> flow.</p>
                </div>

                {{-- Actions --}}
                <div class="pt-2 flex justify-end gap-3">
                    <a href="{{ route('superadmin.users.show', $user['id']) }}"
                       class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Cancel
                    </a>
                    <button type="submit"
                            class="px-6 py-2.5 bg-violet-600 text-white rounded-lg text-sm font-medium hover:bg-violet-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-violet-500">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>

    </div>
</div>
@endsection
