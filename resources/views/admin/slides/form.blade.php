@extends('admin.layouts.app')

@section('title', $slide->exists ? 'Edit Slide' : 'Add Slide')

@section('content')

<div class="mb-5">
    <a href="{{ route('admin.slides.index') }}" class="text-sm text-gray-500 hover:text-orange-500">
        ← Back to Slides
    </a>
</div>

<div class="max-w-xl">
    <div class="bg-white rounded-xl border border-gray-200 p-6">

        <form method="POST"
            action="{{ $slide->exists ? route('admin.slides.update', $slide) : route('admin.slides.store') }}"
            enctype="multipart/form-data">
            @csrf
            @if ($slide->exists) @method('PUT') @endif

            <div class="space-y-4">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Image {{ $slide->exists ? '' : '*' }}
                    </label>
                    @if ($slide->exists && $slide->img)
                    <img src="{{ asset($slide->img) }}" class="w-full h-40 object-cover rounded-lg mb-2 bg-gray-100">
                    <p class="text-xs text-gray-400 mb-2">Upload a new image to replace.</p>
                    @endif
                    <input type="file" name="img" accept="image/*"
                        {{ $slide->exists ? '' : 'required' }}
                        class="w-full text-sm text-gray-500 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100">
                    @error('img') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alt Text</label>
                    <input type="text" name="alt" value="{{ old('alt', $slide->alt) }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                    @error('alt') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Caption</label>
                    <input type="text" name="caption" value="{{ old('caption', $slide->caption) }}"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400"
                        placeholder="Text shown below the image">
                    @error('caption') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Link to Article</label>
                    <select name="article_id"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                        <option value="">— No article —</option>
                        @foreach ($articles as $article)
                        <option value="{{ $article->id }}"
                            {{ old('article_id', $slide->article_id) == $article->id ? 'selected' : '' }}>
                            {{ $article->title }}
                        </option>
                        @endforeach
                    </select>
                    @error('article_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sort Order</label>
                    <input type="number" name="sort_order" min="0"
                        value="{{ old('sort_order', $slide->sort_order ?? 0) }}"
                        class="w-32 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                    @error('sort_order') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center gap-3">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" id="is_active"
                        {{ old('is_active', $slide->is_active ?? true) ? 'checked' : '' }}
                        class="w-4 h-4 rounded border-gray-300 text-orange-500 focus:ring-orange-400">
                    <label for="is_active" class="text-sm font-medium text-gray-700">Active (visible on site)</label>
                </div>

            </div>

            <div class="flex gap-3 mt-6 pt-5 border-t border-gray-100">
                <button type="submit"
                    class="flex-1 py-2.5 rounded-lg text-sm font-semibold text-white"
                    style="background-color: #FF6900;">
                    {{ $slide->exists ? 'Update Slide' : 'Add Slide' }}
                </button>
                <a href="{{ route('admin.slides.index') }}"
                    class="flex-1 py-2.5 rounded-lg text-sm font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 text-center">
                    Cancel
                </a>
            </div>

        </form>
    </div>
</div>

@endsection