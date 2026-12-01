@props(['book'])

<div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow duration-200 flex flex-col">

    {{-- Cover --}}
    <a href="{{ route('books.show', $book['id']) }}" class="block bg-gray-100 overflow-hidden" style="aspect-ratio:2/3">
        @if(!empty($book['cover_image']))
            <img src="{{ $book['cover_image'] }}"
                 alt="{{ $book['title'] }}"
                 class="w-full h-full object-cover"
                 loading="lazy"
                 onerror="this.style.display='none';this.nextElementSibling.style.display='flex'">
            <div class="w-full h-full hidden items-center justify-center bg-gray-100">
                <svg class="h-16 w-16 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
        @else
            <div class="w-full h-full flex items-center justify-center">
                <svg class="h-16 w-16 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
            </div>
        @endif
    </a>

    {{-- Info --}}
    <div class="p-4 flex flex-col flex-1">
        <h3 class="font-semibold text-gray-900 text-sm leading-snug mb-1 line-clamp-2">
            {{ $book['title'] }}
        </h3>
        <p class="text-gray-500 text-xs mb-2">{{ $book['author'] }}</p>

        {{-- Rating --}}
        @if(!empty($book['rating']))
        <div class="flex items-center gap-1 mb-2">
            <div class="flex">
                @for($i = 1; $i <= 5; $i++)
                    <svg class="h-3 w-3 {{ $i <= round($book['rating']) ? 'text-yellow-400' : 'text-gray-200' }}"
                         fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                @endfor
            </div>
            <span class="text-xs text-gray-400">{{ number_format($book['rating'], 1) }}</span>
        </div>
        @endif

        <div class="mt-auto">
            <div class="flex flex-wrap gap-x-3 gap-y-0.5 text-xs mb-3">
                <span class="font-bold text-gray-900">NPR {{ number_format($book['purchase_price']) }}</span>
                <span class="text-blue-600 font-semibold">NPR {{ number_format($book['rental_price']) }}/day</span>
            </div>

            <div class="flex items-center justify-between">
                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                    {{ $book['available'] ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ $book['available'] ? 'Available' : 'Unavailable' }}
                </span>
                <a href="{{ route('books.show', $book['id']) }}"
                   class="text-blue-600 hover:text-blue-700 text-xs font-medium">
                    View Details →
                </a>
            </div>
        </div>
    </div>
</div>
