{{-- resources/views/admin/reviews/index.blade.php --}}

@extends('admin.layouts.app')

@section('title', 'User Reviews')

@section('content')

<div class="flex items-center justify-between mb-6">
    <form method="GET" class="flex items-center gap-2">
        <input type="text" name="search" value="{{ request('search') }}"
            placeholder="Search reviewer or article…"
            class="border border-gray-300 rounded-lg px-3 py-2 text-sm w-64 focus:outline-none focus:ring-2 focus:ring-orange-400">
        <select name="visibility" class="border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400">
            <option value="">All</option>
            <option value="visible"  {{ request('visibility') === 'visible'  ? 'selected' : '' }}>Visible</option>
            <option value="hidden"   {{ request('visibility') === 'hidden'   ? 'selected' : '' }}>Hidden</option>
        </select>
        <button type="submit" class="px-3 py-2 rounded-lg text-sm text-white font-medium" style="background-color: #FF6900;">
            Filter
        </button>
        @if(request('search') || request('visibility'))
        <a href="{{ route('admin.reviews.index') }}" class="text-sm text-gray-500 hover:underline">Clear</a>
        @endif
    </form>
</div>

<div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-gray-500 text-xs uppercase tracking-wide">
            <tr>
                <th class="px-5 py-3 text-left">Reviewer</th>
                <th class="px-5 py-3 text-left">Article</th>
                <th class="px-5 py-3 text-left">Rating</th>
                <th class="px-5 py-3 text-left">Comment</th>
                <th class="px-5 py-3 text-left">Date</th>
                <th class="px-5 py-3 text-left">Status</th>
                <th class="px-5 py-3 text-left">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-gray-100">
            @forelse ($reviews as $review)
            <tr class="hover:bg-gray-50 {{ !$review->is_visible ? 'opacity-50' : '' }}">
                <td class="px-5 py-3">
                    <p class="font-medium text-gray-900">{{ $review->name }}</p>
                    @if($review->email)
                    <p class="text-xs text-gray-400">{{ $review->email }}</p>
                    @endif
                </td>
                <td class="px-5 py-3 max-w-[180px]">
                    <a href="{{ route('article.show', $review->article->slug) }}" target="_blank"
                       class="text-orange-500 hover:underline text-xs font-medium line-clamp-2">
                        {{ $review->article->title }}
                    </a>
                </td>
                <td class="px-5 py-3">
                    <div class="flex items-center gap-0.5">
                        @for($i = 1; $i <= 5; $i++)
                        <svg class="w-3.5 h-3.5 {{ $i <= $review->rating ? 'text-orange-400' : 'text-gray-200' }}"
                             fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                        @endfor
                        <span class="text-xs text-gray-500 ml-1">{{ $review->rating }}/5</span>
                    </div>
                </td>
                <td class="px-5 py-3 max-w-xs">
                    <p class="text-gray-600 text-xs line-clamp-2">{{ $review->comment }}</p>
                </td>
                <td class="px-5 py-3 text-gray-500 whitespace-nowrap text-xs">
                    {{ $review->created_at->format('d M Y') }}
                </td>
                <td class="px-5 py-3">
                    @if($review->is_visible)
                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-green-50 text-green-700">Visible</span>
                    @else
                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-gray-100 text-gray-500">Hidden</span>
                    @endif
                </td>
                <td class="px-5 py-3">
                    <div class="flex items-center gap-3">
                        <form method="POST" action="{{ route('admin.reviews.toggle', $review) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="text-xs font-medium {{ $review->is_visible ? 'text-gray-500 hover:text-gray-700' : 'text-green-600 hover:text-green-700' }}">
                                {{ $review->is_visible ? 'Hide' : 'Show' }}
                            </button>
                        </form>
                        <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}"
                            onsubmit="return confirm('Delete this review?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500 hover:underline text-xs font-medium">Delete</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="px-5 py-12 text-center text-gray-400">No reviews yet.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($reviews->hasPages())
    <div class="px-5 py-4 border-t border-gray-100">
        {{ $reviews->links() }}
    </div>
    @endif
</div>

@endsection