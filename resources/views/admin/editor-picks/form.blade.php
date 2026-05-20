@extends('admin.layouts.app')

@section('title', $pick->exists ? "Edit Editor's Pick" : "Add Editor's Pick")

@section('content')

<div class="mb-5">
    <a href="{{ route('admin.editor-picks.index') }}" class="text-sm text-gray-500 hover:text-orange-500">
        ← Back to Editor's Choice
    </a>
</div>

<div class="max-w-xl">
    <div class="bg-white rounded-xl border border-gray-200 p-6">

        <form method="POST"
            action="{{ $pick->exists ? route('admin.editor-picks.update', $pick) : route('admin.editor-picks.store') }}">
            @csrf
            @if ($pick->exists) @method('PUT') @endif

            <div class="space-y-4">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Article <span class="text-red-500">*</span></label>
                    <select name="article_id" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                        <option value="">— Select an article —</option>
                        @foreach ($articles as $article)
                        <option value="{{ $article->id }}"
                            {{ old('article_id', $pick->article_id) == $article->id ? 'selected' : '' }}>
                            {{ $article->title }} — {{ $article->brand }}
                        </option>
                        @endforeach
                    </select>
                    @error('article_id') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Sort Order</label>
                    <input type="number" name="sort_order" min="0"
                        value="{{ old('sort_order', $pick->sort_order ?? 0) }}"
                        class="w-32 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
                    @error('sort_order') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center gap-3">
                    <input type="hidden" name="is_active" value="0">
                    <input type="checkbox" name="is_active" value="1" id="is_active"
                        {{ old('is_active', $pick->is_active ?? true) ? 'checked' : '' }}
                        class="w-4 h-4 rounded border-gray-300 text-orange-500 focus:ring-orange-400">
                    <label for="is_active" class="text-sm font-medium text-gray-700">Active (visible in carousel)</label>
                </div>

            </div>

            <div class="flex gap-3 mt-6 pt-5 border-t border-gray-100">
                <button type="submit"
                    class="flex-1 py-2.5 rounded-lg text-sm font-semibold text-white"
                    style="background-color: #FF6900;">
                    {{ $pick->exists ? 'Update Pick' : 'Add Pick' }}
                </button>
                <a href="{{ route('admin.editor-picks.index') }}"
                    class="flex-1 py-2.5 rounded-lg text-sm font-semibold text-gray-700 bg-gray-100 hover:bg-gray-200 text-center">
                    Cancel
                </a>
            </div>

        </form>
    </div>
</div>

@endsection