{{-- resources/views/home.blade.php --}}
@extends('layouts.app')

@section('content')

<!-- Hero Section -->
<section class="w-full pt-4 pb-0">

    <div class="hidden sm:grid sm:grid-cols-3 h-auto lg:h-[370px]">
        @foreach ($slides as $i => $slide)
        <div class="overflow-hidden h-44 lg:h-full {{ $i === 2 ? 'sm:col-span-2 lg:col-span-1' : '' }}">
            @if (!empty($slide['article_slug']))
            <a href="{{ route('article.show', $slide['article_slug']) }}" class="block w-full h-full">
                @endif
                <img src="{{ asset($slide['img']) }}"
                    alt="{{ $slide['alt'] ?? '' }}"
                    class="w-full h-full object-cover block {{ !empty($slide['article_slug']) ? 'hover:opacity-90 transition-opacity' : '' }}" />
                @if (!empty($slide['article_slug']))
            </a>
            @endif
        </div>
        @endforeach
    </div>

    <div class="hidden sm:grid sm:grid-cols-3 border-t border-gray-100 pt-3 pb-4">
        @foreach ($slides as $i => $slide)
        <a href="{{ !empty($slide['article_slug']) ? route('article.show', $slide['article_slug']) : '#' }}"
            class="text-gray-800 hover:text-orange-500 transition-colors leading-snug text-center px-6 py-1
                   {{ $i === 2 ? 'sm:col-span-2 lg:col-span-1' : '' }}"
            style="font-size: 18px; font-weight: 600; font-family: 'Plus Jakarta Sans', sans-serif;">
            {{ $captions[$i] ?? '' }}
        </a>
        @endforeach
    </div>

    <div class="sm:hidden">
        @foreach ($slides as $i => $slide)
        <div class="flex flex-col">
            <div class="overflow-hidden h-48">
                @if (!empty($slide['article_slug']))
                <a href="{{ route('article.show', $slide['article_slug']) }}" class="block w-full h-full">
                    @endif
                    <img src="{{ asset($slide['img']) }}"
                        alt="{{ $slide['alt'] ?? '' }}"
                        class="w-full h-full object-cover block {{ !empty($slide['article_slug']) ? 'hover:opacity-90 transition-opacity' : '' }}" />
                    @if (!empty($slide['article_slug']))
                </a>
                @endif
            </div>
            @isset($captions[$i])
            <a href="{{ !empty($slide['article_slug']) ? route('article.show', $slide['article_slug']) : '#' }}"
                class="text-gray-800 hover:text-orange-500 transition-colors leading-snug text-center px-6 py-2 border-t border-gray-100"
                style="font-size: 18px; font-weight: 600; font-family: 'Plus Jakarta Sans', sans-serif;">
                {{ $captions[$i] }}
            </a>
            @endisset
        </div>
        @endforeach
    </div>

</section>

<!-- Recent Launch Section -->
<section class="max-w-7xl mx-auto px-4 py-6">

    <div class="flex items-center justify-between mb-4">
        <h2 class="text-[28px] md:text-[32px] font-extrabold text-orange-500">Recent Launch</h2>
        <a href="{{ route('recent-launch') }}"
            class="inline-flex items-center gap-1.5 text-[13px] font-bold tracking-wide text-white transition-colors rounded-full px-4 py-1.5"
            style="background-color: #FF6900;">
            View All
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        @foreach ($recentArticles as $article)
        <a href="{{ route('article.show', $article->slug) }}"
            class="bg-white rounded-xl overflow-hidden border border-gray-100 hover:shadow-md transition-shadow no-underline block">
            <img src="{{ asset($article->thumbnail) }}"
                alt="{{ $article->title }}"
                class="w-full h-44 object-cover block"
                onerror="this.style.display='none'" />
            <div class="p-3">
                <div class="flex items-center gap-1.5 mb-2">
                    <span class="text-[11px] font-bold tracking-widest uppercase"
                        style="color: {{ $article->brand_color }}">
                        {{ $article->brand }}
                    </span>
                    <span class="text-gray-300 text-xs">•</span>
                    <span class="text-[11px] text-gray-400">{{ $article->published_at?->format('Y F d') }}</span>
                </div>
                <p class="text-[20px] font-bold text-gray-900 leading-snug">
                    {{ $article->title }}
                </p>
            </div>
        </a>
        @endforeach
    </div>

</section>

<!-- Trending Now Section -->
<section class="max-w-7xl mx-auto px-4 py-6">

    <div class="flex items-center justify-between mb-4">
        <h2 class="text-[28px] md:text-[32px] font-extrabold text-orange-500">Trending Now</h2>
        <a href="{{ route('trending') }}"
            class="inline-flex items-center gap-1.5 text-[13px] font-bold tracking-wide text-white transition-colors rounded-full px-4 py-1.5"
            style="background-color: #FF6900;">
            View All
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
        </a>
    </div>

    <div class="flex flex-col lg:flex-row gap-6 items-start">

        <div class="w-full lg:flex-1 min-w-0 divide-y divide-gray-200">
            @foreach ($trendingArticles as $article)
            <a href="{{ route('article.show', $article->slug) }}"
                class="flex flex-col sm:flex-row items-start gap-4 py-[18px] first:pt-0 last:pb-0 no-underline block hover:opacity-80 transition-opacity">
                <div class="flex-1 min-w-0">
                    <h3 class="text-[17px] md:text-[20px] font-bold text-gray-900 leading-snug mb-1">
                        {{ $article->title }}
                    </h3>
                    <p class="text-[13px] md:text-[14px] tracking-widest uppercase mb-1.5"
                        style="color: {{ $article->brand_color }}">
                        {{ $article->brand }}
                    </p>
                    <p class="text-[13px] md:text-[14px] text-gray-500 leading-relaxed line-clamp-2">
                        {{ $article->excerpt }}
                    </p>
                </div>
                <div class="w-full sm:w-[200px] md:w-[288px] h-[180px] sm:h-[130px] md:h-[158px] rounded-lg overflow-hidden flex-shrink-0 bg-gray-100">
                    <img src="{{ asset($article->thumbnail) }}"
                        alt="{{ $article->title }}"
                        class="w-full h-full object-cover block"
                        onerror="this.style.display='none'" />
                </div>
            </a>
            @endforeach
        </div>

        {{-- RIGHT: Editors Choice --}}
        <div class="w-full lg:flex-shrink-0 lg:sticky lg:top-4" style="width: 100%; max-width: 424px;">
            <div x-data="{ editorSlide: 0 }" style="
                width: 100%;
                height: 592px;
                border-radius: 24px;
                overflow: hidden;
                background-image: url('{{ asset('images/Two.png') }}');
                background-size: cover;
                background-position: center;
                background-repeat: no-repeat;
                display: flex;
                flex-direction: column;
                align-items: center;
            ">
                <div style="padding: 24px 24px 0; text-align: center; flex-shrink: 0;">
                    <p style="font-size: 16px; font-weight: 800; color: #111827; margin: 0;">Editors Choice</p>
                </div>

                @foreach ($editorPicks as $i => $pick)
                <div x-show="editorSlide === {{ $i }}"
                    style="display: flex; flex-direction: column; align-items: center; width: 100%;">
                    <div style="padding: 20px 32px; text-align: center; flex-shrink: 0;">
                        <h4 style="font-size: 24px; font-weight: 800; color: #111827; line-height: 1.4; margin: 0;">
                            {{ $pick->article->title }}
                        </h4>
                    </div>
                    <div style="width: 249px; height: 250px; background: white; border-radius: 6px; overflow: hidden; flex-shrink: 0; margin: 0 auto;">
                        <img src="{{ asset($pick->article->thumbnail) }}" alt="{{ $pick->article->title }}"
                            style="width: 100%; height: 100%; object-fit: contain; display: block;"
                            onerror="this.style.display='none'" />
                    </div>
                </div>
                @endforeach

                <div style="flex: 1;"></div>

                <div style="flex-shrink: 0; padding-bottom: 8px;">
                    @foreach ($editorPicks as $i => $pick)
                    <a x-show="editorSlide === {{ $i }}"
                        href="{{ route('article.show', $pick->article->slug) }}"
                        style="background: #0f172a; color: white; font-size: 15px; font-weight: 700; border-radius: 50px; padding: 14px 56px; text-decoration: none; display: inline-block;"
                        onmouseover="this.style.background='#1e293b'"
                        onmouseout="this.style.background='#0f172a'">
                        Read the Verdict
                    </a>
                    @endforeach
                </div>

                <div style="width: 100%; display: flex; align-items: center; justify-content: space-between; padding: 18px 24px 22px; flex-shrink: 0;">
                    <button @click="editorSlide = (editorSlide - 1 + {{ $editorPicks->count() }}) % {{ $editorPicks->count() }}"
                        style="width: 38px; height: 38px; border-radius: 50%; background: rgba(255,255,255,0.65); border: none; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#374151" stroke-width="2.5">
                            <path d="M15 18l-6-6 6-6" />
                        </svg>
                    </button>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        @foreach ($editorPicks as $i => $pick)
                        <button @click="editorSlide = {{ $i }}"
                            style="height: 10px; border-radius: 5px; border: none; cursor: pointer; transition: all 0.2s;"
                            :style="editorSlide === {{ $i }} ? 'width: 30px; background: #1e293b;' : 'width: 10px; background: rgba(255,255,255,0.65);'">
                        </button>
                        @endforeach
                    </div>
                    <button @click="editorSlide = (editorSlide + 1) % {{ $editorPicks->count() }}"
                        style="width: 38px; height: 38px; border-radius: 50%; background: rgba(255,255,255,0.65); border: none; cursor: pointer; display: flex; align-items: center; justify-content: center;">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#374151" stroke-width="2.5">
                            <path d="M9 18l6-6-6-6" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

    </div>
</section>

<!-- Popular Stories Section -->
<section class="max-w-7xl mx-auto px-4 py-6">

    <div class="flex items-center justify-between mb-4">
        <h2 class="text-[28px] md:text-[32px] font-extrabold text-orange-500">Popular Stories</h2>
        <a href="{{ route('popular') }}"
            class="inline-flex items-center gap-1.5 text-[13px] font-bold tracking-wide text-white transition-colors rounded-full px-4 py-1.5"
            style="background-color: #FF6900;">
            View All
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
        </a>
    </div>

    <div class="flex flex-col lg:flex-row gap-6 items-start">

        {{-- Left: Article List --}}
        <div class="w-full lg:w-[40%] lg:flex-shrink-0 divide-y divide-gray-200">
            @foreach ($popularStories as $article)
            <a href="{{ route('article.show', $article->slug) }}"
                class="flex items-center gap-3 py-3 first:pt-0 last:pb-0 hover:opacity-80 transition-opacity no-underline">
                <div class="w-[120px] sm:w-[160px] md:w-[200px] h-[76px] sm:h-[96px] md:h-[110px] rounded-lg overflow-hidden flex-shrink-0 bg-gray-100">
                    <img src="{{ asset($article->thumbnail) }}"
                        alt="{{ $article->title }}"
                        class="w-full h-full object-cover block"
                        onerror="this.style.display='none'" />
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-[15px] md:text-[20px] font-bold text-gray-900 leading-snug mb-1 line-clamp-2">
                        {{ $article->title }}
                    </p>
                    <span class="text-[11px] md:text-[14px] tracking-widest uppercase"
                        style="color: {{ $article->brand_color }}">
                        {{ $article->brand }}
                    </span>
                </div>
            </a>
            @endforeach
        </div>

        {{-- Right: YouTube Video Slider --}}
        <div class="w-full lg:flex-1 lg:min-w-0"
            x-data="{
        current: 0,
        videos: [
            @foreach ($youtubeVideos as $video)
            {
                id: '{{ $video->youtube_id }}',
                title: '{{ addslashes($video->title) }}',
                channel: '{{ addslashes($video->channel) }}',
                avatar: '{{ $video->avatar }}'
            }{{ !$loop->last ? ',' : '' }}
            @endforeach
        ],
        prev() { this.current = this.current === 0 ? this.videos.length - 1 : this.current - 1 },
        next() { this.current = this.current === this.videos.length - 1 ? 0 : this.current + 1 }
    }">

            <div class="relative">
                <div class="rounded-xl overflow-hidden border border-gray-200 bg-black">
                    <div class="aspect-video w-full">
                        <iframe
                            :src="'https://www.youtube.com/embed/' + videos[current].id"
                            :title="videos[current].title"
                            class="w-full h-full"
                            style="aspect-ratio: 16/9; display: block;"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            allowfullscreen>
                        </iframe>
                    </div>
                </div>

                <button @click="prev"
                    class="absolute -left-4 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-white border border-gray-200 shadow flex items-center justify-center hover:bg-gray-50 transition z-10">
                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                </button>

                <button @click="next"
                    class="absolute -right-4 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-white border border-gray-200 shadow flex items-center justify-center hover:bg-gray-50 transition z-10">
                    <svg class="w-4 h-4 text-gray-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                    </svg>
                </button>

                <div class="flex justify-center gap-1.5 mt-3">
                    <template x-for="(video, index) in videos" :key="index">
                        <button @click="current = index"
                            :class="current === index ? 'bg-orange-500 w-4' : 'bg-gray-300 w-2'"
                            class="h-2 rounded-full transition-all duration-300">
                        </button>
                    </template>
                </div>

            </div>
        </div>

    </div>

</section>

<!-- Reviews Section -->
<section class="max-w-7xl mx-auto px-4 py-6">

    <div class="flex items-center justify-between mb-4">
        <h2 class="text-[28px] md:text-[32px] font-extrabold text-orange-500">Reviews</h2>
        <a href="{{ route('reviews') }}"
            class="inline-flex items-center gap-1.5 text-[13px] font-bold tracking-wide text-white transition-colors rounded-full px-4 py-1.5"
            style="background-color: #FF6900;"
            onmouseover="this.style.backgroundColor='#e55e00'"
            onmouseout="this.style.backgroundColor='#FF6900'">
            View All
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
            </svg>
        </a>
    </div>

    <div class="flex flex-col lg:flex-row gap-6 items-start">

        {{-- Left: Articles --}}
        <div class="w-full lg:w-[65%] lg:flex-shrink-0">

            @if ($reviews->isNotEmpty())
            <a href="{{ route('article.show', $reviews->first()->slug) }}"
                class="block rounded-xl overflow-hidden hover:opacity-90 transition-opacity no-underline mb-6">
                <div class="w-full h-[220px] sm:h-[280px] md:h-[320px] bg-gray-100 overflow-hidden rounded-xl">
                    <img src="{{ asset($reviews->first()->thumbnail) }}"
                        alt="{{ $reviews->first()->title }}"
                        class="w-full h-full object-cover block"
                        onerror="this.style.display='none'" />
                </div>
                <div class="pt-3 pb-1">
                    <p class="text-[15px] md:text-[16px] font-bold text-gray-900 leading-snug mb-1">
                        {{ $reviews->first()->title }}
                    </p>
                    <span class="text-[11px] font-bold tracking-widest uppercase"
                        style="color: {{ $reviews->first()->brand_color }}">
                        {{ $reviews->first()->brand }}
                    </span>
                </div>
            </a>
            @endif

            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 md:gap-6">
                @foreach ($reviews->slice(1) as $review)
                <a href="{{ route('article.show', $review->slug) }}"
                    class="block rounded-xl overflow-hidden hover:opacity-90 transition-opacity no-underline">
                    <div class="w-full h-[130px] sm:h-[150px] md:h-[180px] bg-gray-100 overflow-hidden rounded-lg">
                        <img src="{{ asset($review->thumbnail) }}"
                            alt="{{ $review->title }}"
                            class="w-full h-full object-cover block"
                            onerror="this.style.display='none'" />
                    </div>
                    <div class="pt-2 pb-1">
                        <span class="text-[11px] font-bold tracking-widest uppercase block mb-1"
                            style="color: {{ $review->brand_color }}">
                            {{ $review->brand }}
                        </span>
                        <p class="text-[13px] md:text-[14px] font-semibold text-gray-900 leading-snug line-clamp-3">
                            {{ $review->title }}
                        </p>
                    </div>
                </a>
                @endforeach
            </div>

        </div>

        {{-- Right: Social Media Feeds --}}
        <div class="w-full lg:flex-1 lg:sticky lg:top-4" x-data="{ activeTab: 'instagram' }">

            {{-- Tab Buttons --}}
            <div class="flex items-center gap-2 mb-4">

                {{-- Instagram Tab Button --}}
                <button @click="activeTab = 'instagram'"
                    :class="activeTab === 'instagram' ? 'text-white' : 'text-gray-500 bg-gray-100 hover:bg-gray-200'"
                    :style="activeTab === 'instagram' ? 'background-color: #FF6900;' : ''"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[12px] font-bold transition-all">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                    </svg>
                    Instagram
                </button>

                {{-- Facebook Tab Button --}}
                <button @click="activeTab = 'facebook'"
                    :class="activeTab === 'facebook' ? 'text-white' : 'text-gray-500 bg-gray-100 hover:bg-gray-200'"
                    :style="activeTab === 'facebook' ? 'background-color: #FF6900;' : ''"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[12px] font-bold transition-all">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                    </svg>
                    Facebook
                </button>

                {{-- TikTok Tab Button --}}
                <button @click="activeTab = 'tiktok'"
                    :class="activeTab === 'tiktok' ? 'text-white' : 'text-gray-500 bg-gray-100 hover:bg-gray-200'"
                    :style="activeTab === 'tiktok' ? 'background-color: #FF6900;' : ''"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[12px] font-bold transition-all">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.33-6.34V8.69a8.16 8.16 0 0 0 4.78 1.52V6.75a4.85 4.85 0 0 1-1.01-.06z" />
                    </svg>
                    TikTok
                </button>

            </div>

            {{-- Content Panel --}}
            <div class="rounded-2xl overflow-hidden border border-gray-100 bg-white">

                {{-- ==================== INSTAGRAM TAB ==================== --}}
                <div x-show="activeTab === 'instagram'" x-cloak>

                    {{-- Header --}}
                    <div class="p-4 border-b border-gray-100 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center" style="background-color: #FF6900;">
                                <svg class="w-4 h-4 text-white" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-[13px] font-bold text-gray-900 leading-none">@yourhandle</p>
                                <p class="text-[11px] text-gray-400">Instagram</p>
                            </div>
                        </div>
                        <a href="https://instagram.com/yourhandle" target="_blank"
                            class="text-[11px] font-bold text-white px-3 py-1 rounded-full"
                            style="background-color: #FF6900;">Follow</a>
                    </div>

                    {{-- Instagram Profile Embed --}}
                    <div class="w-full overflow-hidden">
                        <blockquote
                            class="instagram-media"
                            data-instgrm-permalink="https://www.instagram.com/yourhandle/"
                            data-instgrm-version="14"
                            style="background:#FFF; border:0; border-radius:3px; box-shadow:0 0 1px 0 rgba(0,0,0,0.5),0 1px 10px 0 rgba(0,0,0,0.15); margin:0; max-width:100%; min-width:326px; padding:0; width:100%;">
                        </blockquote>
                        <script async src="//www.instagram.com/embed.js"></script>
                    </div>

                </div>

                {{-- ==================== FACEBOOK TAB ==================== --}}
                <div x-show="activeTab === 'facebook'" x-cloak>

                    {{-- Header --}}
                    <div class="p-4 border-b border-gray-100 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center" style="background-color: #FF6900;">
                                <svg class="w-4 h-4 text-white" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-[13px] font-bold text-gray-900 leading-none">Your Page Name</p>
                                <p class="text-[11px] text-gray-400">Facebook</p>
                            </div>
                        </div>
                        <a href="https://facebook.com/yourpage" target="_blank"
                            class="text-[11px] font-bold text-white px-3 py-1 rounded-full"
                            style="background-color: #FF6900;">Follow</a>
                    </div>

                    {{-- Facebook Page Embed --}}
                    <div class="w-full overflow-hidden flex justify-center p-3">
                        <iframe
                            src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2Fyourpage&tabs=timeline&width=500&height=600&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=true&appId="
                            style="width:100%; min-height:600px; border:none; overflow:hidden; display:block;"
                            scrolling="no"
                            frameborder="0"
                            allowfullscreen
                            allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share">
                        </iframe>
                    </div>

                </div>

                {{-- ==================== TIKTOK TAB ==================== --}}
                <div x-show="activeTab === 'tiktok'" x-cloak>

                    {{-- Header --}}
                    <div class="p-4 border-b border-gray-100 flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center" style="background-color: #FF6900;">
                                <svg class="w-4 h-4 text-white" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.33-6.34V8.69a8.16 8.16 0 0 0 4.78 1.52V6.75a4.85 4.85 0 0 1-1.01-.06z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-[13px] font-bold text-gray-900 leading-none">@themachineguff</p>
                                <p class="text-[11px] text-gray-400">TikTok</p>
                            </div>
                        </div>
                        <a href="https://www.tiktok.com/@themachineguff" target="_blank"
                            class="text-[11px] font-bold text-white px-3 py-1 rounded-full"
                            style="background-color: #FF6900;">Follow</a>
                    </div>

                    {{-- TikTok Creator Profile Embed --}}
                    <div class="w-full overflow-hidden">
                        <blockquote
                            class="tiktok-embed"
                            cite="https://www.tiktok.com/@themachineguff"
                            data-unique-id="themachineguff"
                            data-embed-type="creator"
                            style="max-width:100%; min-width:288px; border:none;">
                            <section>
                                <a target="_blank" href="https://www.tiktok.com/@themachineguff">@themachineguff</a>
                            </section>
                        </blockquote>
                        <script async src="https://www.tiktok.com/embed.js"></script>
                    </div>

                </div>

            </div>
        </div>

    </div>

</section>

@endsection