@extends('admin.layouts.app')

@section('title', "Editor's Choice")

@section('content')

<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-gray-500">Articles shown in the Editor's Choice carousel. Sort order controls the slider sequence.</p>
    <a href="{{ route('admin.editor-picks.create') }}"
        class="inline-flex items-center gap-1.5 text-sm font-medium text-white px-4 py-2 rounded-lg"
        style="background-color: #FF6900;">
        + Add Pick
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wide">
            <tr>
                <th class="px-5 py-3 text-left">Order</th>
                <th class="px-5 py-3 text-left">Thumbnail</th>
                <th class="px-5 py-3 text-left">Article</th>
                <th class="px-5 py-3 text-left">Brand</th>
                <th class="px-5 py-3 text-left">Status</th>
                <th class="px-5 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($picks as $pick)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3 text-gray-500 font-mono">{{ $pick->sort_order }}</td>
                <td class="px-5 py-3">
                    @if ($pick->article?->thumbnail)
                    <img src="{{ asset($pick->article->thumbnail) }}" alt=""
                        class="w-14 h-10 object-cover rounded-md bg-gray-100">
                    @else
                    <div class="w-14 h-10 rounded-md bg-gray-200"></div>
                    @endif
                </td>
                <td class="px-5 py-3 font-medium text-gray-900 max-w-xs">
                    <div class="truncate">{{ $pick->article?->title ?? '(deleted)' }}</div>
                </td>
                <td class="px-5 py-3">
                    <span class="text-xs font-bold" style="color: {{ $pick->article?->brand_color }}">
                        {{ $pick->article?->brand }}
                    </span>
                </td>
                <td class="px-5 py-3">
                    <span class="text-xs px-2 py-0.5 rounded-full font-medium
                        {{ $pick->is_active ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ $pick->is_active ? 'Active' : 'Hidden' }}
                    </span>
                </td>
                <td class="px-5 py-3">
                    <div class="flex items-center gap-3">
                        <a href="{{ route('admin.editor-picks.edit', $pick) }}"
                            class="text-orange-500 font-medium hover:underline">Edit</a>
                        <form method="POST" action="{{ route('admin.editor-picks.destroy', $pick) }}"
                            onsubmit="return confirm('Remove this pick?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 font-medium hover:underline">Remove</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-5 py-12 text-center text-gray-400">No editor picks yet.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection