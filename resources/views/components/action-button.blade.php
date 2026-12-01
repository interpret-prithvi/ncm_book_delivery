@props(['href', 'type' => 'button', 'variant' => 'primary'])

@php
$classes = match($variant) {
    'primary' => 'bg-blue-600 text-white hover:bg-blue-700 focus:ring-blue-500',
    'secondary' => 'bg-gray-200 text-gray-900 hover:bg-gray-300 focus:ring-gray-500',
    'danger' => 'bg-red-600 text-white hover:bg-red-700 focus:ring-red-500',
    default => 'bg-blue-600 text-white hover:bg-blue-700 focus:ring-blue-500',
};
@endphp

@if(isset($href))
    <a href="{{ $href }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md text-sm font-medium {{ $classes }} focus:outline-none focus:ring-2 focus:ring-offset-2 transition-colors duration-150">
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" class="inline-flex items-center px-4 py-2 border border-transparent rounded-md text-sm font-medium {{ $classes }} focus:outline-none focus:ring-2 focus:ring-offset-2 transition-colors duration-150">
        {{ $slot }}
    </button>
@endif
