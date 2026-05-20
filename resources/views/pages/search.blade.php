@extends('layouts.app')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">

    <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-1">
        Search results for <span class="text-orange-500">"{{ $query }}"</span>
    </h1>
    <p class="text-sm text-gray-400 mb-6">{{ $results->count() }} result{{ $results->count() !== 1 ? 's' : '' }} found</p>

    @if ($results->isEmpty())
    <div class="py-20 text-center text-gray-400">
        <p class="text-lg font-medium">No articles found for "{{ $query }}"</p>
        <p class="text-sm mt-1">Try searching with a different keyword.</p>
    </div>
    @else
    <div class="divide-y divide-gray-100 dark:divide-gray-800">
        @foreach ($results as $article)
        <a href="{{ route('article.show', $article->slug) }}"
            class="flex gap-5 py-5 hover:opacity-80 transition-opacity no-underline block">
            <div class="w-32 h-24 rounded-xl overflow-hidden flex-shrink-0 bg-gray-100 dark:bg-gray-800">
                <img src="{{ asset($article->thumbnail) }}"
                    alt="{{ $article->title }}"
                    class="w-full h-full object-cover block"
                    onerror="this.style.display='none'" />
            </div>
            <div class="flex-1 min-w-0 py-1">
                <p class="text-[15px] font-bold text-gray-900 dark:text-white leading-snug mb-2">
                    {{ $article->title }}
                </p>
                <div class="flex items-center gap-2 mb-2">
                    <span class="text-[11px] font-bold tracking-widest uppercase"
                        style="color: {{ $article->brand_color }}">
                        {{ $article->brand }}
                    </span>
                    <span class="text-gray-300 text-xs">•</span>
                    <span class="text-[11px] text-gray-400">{{ $article->published_at?->format('d M Y') }}</span>
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-400 line-clamp-2 leading-relaxed">
                    {{ $article->excerpt }}
                </p>
            </div>
        </a>
        @endforeach
    </div>
    @endif

</div>
@endsection