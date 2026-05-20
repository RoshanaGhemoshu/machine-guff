@extends('layouts.app')

@section('page_title', 'Popular Stories')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-6">

    <h2 class="text-2xl font-bold text-orange-500 mb-6">Popular Stories</h2>

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">
        @foreach ($articles as $article)
            <a href="{{ route('article.show', $article->slug) }}" class="group block">
                <div class="overflow-hidden rounded-lg mb-3 aspect-[4/3]" style="background-color: {{ $article->img_color }}">
                    <img src="{{ asset($article->thumbnail) }}"
                        alt="{{ $article->title }}"
                        class="w-full h-full object-cover rounded-lg group-hover:scale-105 transition-transform duration-300" />
                </div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wide mb-1">
                    <span class="{{ $article->brand_color }}">{{ $article->brand }}</span>
                    &nbsp;•&nbsp; {{ $article->published_at?->format('Y F d') }}
                </p>
                <h3 class="text-sm font-semibold text-gray-900 leading-snug group-hover:text-orange-500 transition-colors">
                    {{ $article->title }}
                </h3>
            </a>
        @endforeach
    </div>

</div>
@endsection