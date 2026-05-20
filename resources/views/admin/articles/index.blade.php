@extends('admin.layouts.app')

@section('title', 'Articles')

@section('content')

<div class="flex items-center justify-between mb-6">
    <form method="GET" class="flex items-center gap-2">
        <input type="text" name="search" value="{{ request('search') }}"
            placeholder="Search title or brand…"
            class="border border-gray-300 rounded-lg px-3 py-2 text-sm w-64 focus:outline-none focus:ring-2 focus:ring-orange-400">
        <select name="type" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
            <option value="">All types</option>
            <option value="recent"   {{ request('type') === 'recent'   ? 'selected' : '' }}>Recent Launch</option>
            <option value="trending" {{ request('type') === 'trending' ? 'selected' : '' }}>Trending</option>
            <option value="popular"  {{ request('type') === 'popular'  ? 'selected' : '' }}>Popular Stories</option>
            <option value="review"   {{ request('type') === 'review'   ? 'selected' : '' }}>Reviews</option>
        </select>
        <button type="submit"
            class="px-3 py-2 rounded-lg text-sm text-white font-medium"
            style="background-color: #FF6900;">Search</button>
        @if(request('search') || request('type'))
        <a href="{{ route('admin.articles.index') }}" class="text-sm text-gray-500 hover:underline">Clear</a>
        @endif
    </form>

    <a href="{{ route('admin.articles.create') }}"
        class="inline-flex items-center gap-1.5 text-sm font-medium text-white px-4 py-2 rounded-lg"
        style="background-color: #FF6900;">
        + New Article
    </a>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wide">
            <tr>
                <th class="px-5 py-3 text-left">Thumbnail</th>
                <th class="px-5 py-3 text-left">Title</th>
                <th class="px-5 py-3 text-left">Brand</th>
                <th class="px-5 py-3 text-left">Type</th>
                <th class="px-5 py-3 text-left">Published</th>
                <th class="px-5 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($articles as $article)
            <tr class="hover:bg-gray-50">
                <td class="px-5 py-3">
                    @if ($article->thumbnail)
                    <img src="{{ asset($article->thumbnail) }}" alt=""
                        class="w-14 h-10 object-cover rounded-md bg-gray-100">
                    @else
                    <div class="w-14 h-10 rounded-md bg-gray-200 flex items-center justify-center text-gray-400 text-xs">
                        No img
                    </div>
                    @endif
                </td>
                <td class="px-5 py-3 font-medium text-gray-900 max-w-xs">
                    <div class="truncate">{{ $article->title }}</div>
                    <div class="text-xs text-gray-400 truncate">{{ $article->slug }}</div>
                </td>
                <td class="px-5 py-3">
                    <span class="font-semibold text-xs" style="color: {{ $article->brand_color }}">
                        {{ $article->brand }}
                    </span>
                </td>
                <td class="px-5 py-3">
                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-orange-50 text-orange-700">
                        {{ ucfirst($article->type) }}
                    </span>
                </td>
                <td class="px-5 py-3 text-gray-500 whitespace-nowrap">
                    {{ $article->published_at?->format('d M Y') ?? '—' }}
                </td>
                <td class="px-5 py-3">
                    <div class="flex items-center gap-3">
                        <a href="{{ route('admin.articles.edit', $article) }}"
                            class="text-orange-500 hover:underline font-medium">Edit</a>
                        <form method="POST" action="{{ route('admin.articles.destroy', $article) }}"
                            onsubmit="return confirm('Delete this article?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:underline font-medium">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="px-5 py-12 text-center text-gray-400">No articles found.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if ($articles->hasPages())
    <div class="px-5 py-4 border-t border-gray-100">
        {{ $articles->links() }}
    </div>
    @endif
</div>

@endsection