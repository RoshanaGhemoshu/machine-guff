@extends('admin.layouts.app')

@section('title', 'YouTube Videos')

@section('content')

<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-gray-500">Videos shown in the Reviews section slider.</p>
    <a href="{{ route('admin.youtube.create') }}"
        class="inline-flex items-center gap-1.5 text-sm font-medium text-white px-4 py-2 rounded-lg"
        style="background-color: #FF6900;">
        + Add Video
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wide">
            <tr>
                <th class="px-5 py-3 text-left">Preview</th>
                <th class="px-5 py-3 text-left">Title</th>
                <th class="px-5 py-3 text-left">Channel</th>
                <th class="px-5 py-3 text-left">YouTube ID</th>
                <th class="px-5 py-3 text-left">Order</th>
                <th class="px-5 py-3 text-left">Status</th>
                <th class="px-5 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($videos as $video)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3">
                    <img src="https://img.youtube.com/vi/{{ $video->youtube_id }}/mqdefault.jpg"
                        alt="{{ $video->title }}"
                        class="w-20 h-12 object-cover rounded-md bg-gray-200">
                </td>
                <td class="px-5 py-3 font-medium text-gray-900 max-w-xs">
                    <div class="truncate">{{ $video->title }}</div>
                </td>
                <td class="px-5 py-3 text-gray-600">{{ $video->channel ?: '—' }}</td>
                <td class="px-5 py-3 font-mono text-gray-500 text-xs">
                    <a href="https://youtube.com/watch?v={{ $video->youtube_id }}"
                        target="_blank" class="text-orange-500 hover:underline">
                        {{ $video->youtube_id }}
                    </a>
                </td>
                <td class="px-5 py-3 text-gray-500 font-mono">{{ $video->sort_order }}</td>
                <td class="px-5 py-3">
                    <span class="text-xs px-2 py-0.5 rounded-full font-medium
                        {{ $video->is_active ? 'bg-green-50 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                        {{ $video->is_active ? 'Active' : 'Hidden' }}
                    </span>
                </td>
                <td class="px-5 py-3">
                    <div class="flex items-center gap-3">
                        <a href="{{ route('admin.youtube.edit', $video) }}"
                            class="text-orange-500 font-medium hover:underline">Edit</a>
                        <form method="POST" action="{{ route('admin.youtube.destroy', $video) }}"
                            onsubmit="return confirm('Delete this video?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 font-medium hover:underline">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-5 py-12 text-center text-gray-400">No YouTube videos yet.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection