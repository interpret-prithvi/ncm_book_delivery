@extends('layouts.admin')

@section('title', 'Edit Book')

@section('content')
<div class="py-8">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-6">
            <a href="{{ route('admin.books.index') }}" class="inline-flex items-center text-sm text-blue-600 hover:text-blue-700 mb-4">
                <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                </svg>
                Back to Books
            </a>
            <h1 class="text-2xl font-bold text-gray-900">Edit Book</h1>
            <p class="mt-1 text-sm text-gray-600">Update information for <strong>{{ $book->title }}</strong></p>
        </div>

        @if($errors->any())
            <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                <div class="flex">
                    <svg class="h-5 w-5 text-red-400 mr-2 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                    <div>
                        <p class="text-sm font-medium text-red-800">Please fix the following errors:</p>
                        <ul class="mt-1 text-sm text-red-700 list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <div x-data="{
            isbnLookupLoading: false,
            isbnLookupDone: false,
            simulateLookup() {
                this.isbnLookupLoading = true;
                this.isbnLookupDone = false;
                setTimeout(() => { this.isbnLookupLoading = false; this.isbnLookupDone = true; }, 800);
            }
        }" class="bg-white rounded-lg shadow-sm border border-gray-200">
            <form action="{{ route('admin.books.update', $book->id) }}" method="POST" enctype="multipart/form-data" class="p-6">
                @csrf
                @method('PUT')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    <!-- Title -->
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Title <span class="text-red-500">*</span></label>
                        <input type="text" id="title" name="title" value="{{ old('title', $book->title) }}" required
                               class="w-full px-3 py-2 border {{ $errors->has('title') ? 'border-red-400' : 'border-gray-300' }} rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Author -->
                    <div>
                        <label for="author" class="block text-sm font-medium text-gray-700 mb-1">Author <span class="text-red-500">*</span></label>
                        <input type="text" id="author" name="author" value="{{ old('author', $book->author) }}" required
                               class="w-full px-3 py-2 border {{ $errors->has('author') ? 'border-red-400' : 'border-gray-300' }} rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('author') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- ISBN + Lookup -->
                    <div>
                        <label for="isbn" class="block text-sm font-medium text-gray-700 mb-1">ISBN <span class="text-red-500">*</span></label>
                        <div class="flex space-x-2">
                            <input type="text" id="isbn" name="isbn" value="{{ old('isbn', $book->isbn) }}" required
                                   class="flex-1 px-3 py-2 border {{ $errors->has('isbn') ? 'border-red-400' : 'border-gray-300' }} rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <button type="button" @click="simulateLookup()"
                                    class="px-4 py-2 bg-gray-100 text-gray-700 border border-gray-300 rounded-md hover:bg-gray-200 text-sm font-medium flex items-center space-x-1 flex-shrink-0">
                                <svg x-show="!isbnLookupLoading" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                                </svg>
                                <svg x-show="isbnLookupLoading" class="h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                </svg>
                                <span x-text="isbnLookupLoading ? 'Looking...' : 'Lookup'"></span>
                            </button>
                        </div>
                        <p x-show="isbnLookupDone" class="mt-1 text-xs text-green-600">✓ ISBN lookup simulated.</p>
                        @error('isbn') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Purchase Price -->
                    <div>
                        <label for="purchase_price" class="block text-sm font-medium text-gray-700 mb-1">Purchase Price (NPR) <span class="text-red-500">*</span></label>
                        <input type="number" id="purchase_price" name="purchase_price" value="{{ old('purchase_price', $book->purchase_price) }}" required min="0" step="0.01"
                               class="w-full px-3 py-2 border {{ $errors->has('purchase_price') ? 'border-red-400' : 'border-gray-300' }} rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('purchase_price') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Rental Price -->
                    <div>
                        <label for="rental_price" class="block text-sm font-medium text-gray-700 mb-1">Rental Price (NPR/day) <span class="text-red-500">*</span></label>
                        <input type="number" id="rental_price" name="rental_price" value="{{ old('rental_price', $book->rental_price_per_day) }}" required min="0" step="0.01"
                               class="w-full px-3 py-2 border {{ $errors->has('rental_price') ? 'border-red-400' : 'border-gray-300' }} rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                        @error('rental_price') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <!-- Availability -->
                    <div>
                        <label for="available" class="block text-sm font-medium text-gray-700 mb-1">Availability</label>
                        <select id="available" name="is_available"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="1" {{ old('is_available', $book->is_available ? '1' : '0') == '1' ? 'selected' : '' }}>Available</option>
                            <option value="0" {{ old('is_available', $book->is_available ? '1' : '0') == '0' ? 'selected' : '' }}>Unavailable</option>
                        </select>
                    </div>

                    <!-- Description -->
                    <div class="md:col-span-2">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Description</label>
                        <textarea id="description" name="description" rows="4"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('description', $book->description) }}</textarea>
                    </div>

                    <!-- Cover Image -->
                    <div class="md:col-span-2" x-data="{ preview: null }">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Cover Image</label>
                        <div class="flex items-start space-x-4">
                            <div class="flex-1">
                                <input type="file" name="cover_image" accept="image/*"
                                       @change="const f = $event.target.files[0]; if(f){ const r = new FileReader(); r.onload = e => preview = e.target.result; r.readAsDataURL(f); } else { preview = null; }"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-md text-sm text-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
                                @if($book->cover_image ?? false)
                                    <p class="mt-1 text-xs text-gray-400">Current image on file. Upload a new one to replace it.</p>
                                @else
                                    <p class="mt-1 text-xs text-gray-400">PNG, JPG, GIF up to 2 MB</p>
                                @endif
                            </div>
                            <div x-show="preview" class="flex-shrink-0">
                                <img :src="preview" class="h-24 w-16 object-cover rounded-md border border-gray-200" alt="New preview">
                            </div>
                            <div x-show="!preview" class="flex-shrink-0 h-24 w-16 bg-gray-100 rounded-md border border-gray-200 flex items-center justify-center">
                                <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        </div>
                    </div>

                </div>

                <div class="mt-8 pt-6 border-t border-gray-100 flex justify-end space-x-3">
                    <a href="{{ route('admin.books.index') }}" class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Cancel
                    </a>
                    <button type="submit" class="px-6 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Update Book
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
