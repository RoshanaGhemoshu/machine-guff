@extends('layouts.app')

@section('page_title', $article->title)

@section('content')

@php
    $categoryRouteMap = [
        'recent-launch' => 'recent-launch',
        'trending'      => 'trending',
        'popular'       => 'popular',
        'review'        => 'reviews',
        'editor-pick'   => 'home',
    ];
    $catRoute = $categoryRouteMap[$article->category] ?? 'home';
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 py-6">

    {{-- ── Breadcrumb ── --}}
    <nav class="text-xs text-gray-400 mb-5 flex flex-wrap items-center gap-1.5">
        <a href="{{ route('home') }}" class="hover:text-orange-500 transition-colors">Home</a>
        <span>/</span>
        <a href="{{ route($catRoute) }}" class="hover:text-orange-500 transition-colors capitalize">
            {{ ucwords(str_replace('-', ' ', $article->category)) }}
        </a>
        <span>/</span>
        <span class="text-gray-500 truncate max-w-xs">{{ $article->title }}</span>
    </nav>

    {{-- ── Two-column layout ── --}}
    <div class="grid grid-cols-1 lg:grid-cols-[1fr_320px] gap-10">

        {{-- LEFT — Main Article --}}
        <article>

            {{-- Category pill tags --}}
            <div class="flex flex-wrap gap-2 mb-3">
                <a href="{{ route($catRoute) }}"
                   class="text-[11px] font-bold uppercase tracking-wider bg-gray-100 hover:bg-orange-100 hover:text-orange-600 text-gray-600 px-3 py-1 rounded-full transition-colors">
                    {{ ucwords(str_replace('-', ' ', $article->category)) }}
                </a>
                @if($article->brand)
                <span class="text-[11px] font-bold uppercase tracking-wider bg-gray-100 text-gray-600 px-3 py-1 rounded-full">
                    {{ ucfirst(strtolower($article->brand)) }}
                </span>
                @endif
            </div>

            {{-- Title --}}
            <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900 leading-tight mb-2">
                {{ $article->title }}
            </h1>

            {{-- Excerpt --}}
            @if($article->excerpt)
            <p class="text-sm italic text-gray-500 mb-4">{{ $article->excerpt }}</p>
            @endif

            {{-- Author row --}}
            <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-5">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-orange-100 overflow-hidden flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-orange-400" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 12c2.7 0 4.8-2.1 4.8-4.8S14.7 2.4 12 2.4 7.2 4.5 7.2 7.2 9.3 12 12 12zm0 2.4c-3.2 0-9.6 1.6-9.6 4.8v2.4h19.2v-2.4c0-3.2-6.4-4.8-9.6-4.8z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-800 leading-none">Tech Desk</p>
                        <p class="text-xs text-gray-400 mt-0.5">
                            Published {{ $article->published_at ? $article->published_at->diffForHumans() : 'recently' }}
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-3 text-gray-400">
                    <button class="hover:text-orange-500 transition-colors" title="Share">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/>
                            <line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/>
                        </svg>
                    </button>
                    
                </div>
            </div>

            {{-- Hero Image --}}
            @if($article->thumbnail)
            <div class="rounded-xl overflow-hidden mb-6 shadow-sm flex items-center justify-center"
                 style="background-color: {{ $article->img_color ?? '#1a1a2e' }}; min-height: 280px;">
                <img src="{{ asset($article->thumbnail) }}"
                     alt="{{ $article->title }}"
                     class="w-full object-contain max-h-[420px]" />
            </div>
            @endif

            {{-- Body --}}
            <div class="article-body text-gray-700 leading-relaxed text-[15px] mb-8">
                {!! $article->body ?? '<p>Full article content coming soon.</p>' !!}
            </div>

            {{-- FAQ Section --}}
            @if($article->faqs && count($article->faqs) > 0)
            <div class="mb-8">
                <h2 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                    <span class="w-1 h-5 bg-orange-500 rounded-full inline-block"></span>
                    Frequently Asked Questions
                </h2>
                <div class="space-y-2">
                    @foreach($article->faqs as $i => $faq)
                    <div class="border border-gray-200 rounded-xl overflow-hidden">
                        <button
                            class="w-full flex items-center justify-between px-4 py-3.5 text-left font-semibold text-gray-800 hover:bg-orange-50 transition-colors text-sm"
                            onclick="toggleFaq({{ $i }})">
                            <span>{{ $faq['question'] }}</span>
                            <svg id="faq-icon-{{ $i }}"
                                 class="w-4 h-4 text-orange-500 flex-shrink-0 ml-3 transition-transform duration-200"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div id="faq-body-{{ $i }}"
                             class="hidden px-4 pb-4 pt-1 text-sm text-gray-600 leading-relaxed border-t border-gray-100 bg-gray-50">
                            {{ $faq['answer'] }}
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            {{-- Tags --}}
            <div class="flex flex-wrap gap-2 pt-4 border-t border-gray-100">
                <span class="text-xs text-gray-400 self-center">Tags:</span>
                <a href="{{ route($catRoute) }}"
                   class="text-xs bg-gray-100 hover:bg-orange-100 hover:text-orange-600 text-gray-600 font-medium px-3 py-1 rounded-full transition-colors capitalize">
                    {{ str_replace('-', ' ', $article->category) }}
                </a>
                @if($article->brand)
                <span class="text-xs bg-gray-100 text-gray-600 font-medium px-3 py-1 rounded-full">
                    {{ ucfirst(strtolower($article->brand)) }}
                </span>
                @endif
            </div>

            {{-- ── User Reviews ── --}}
<div class="mt-10 pt-8 border-t border-gray-100">

    <h2 class="text-lg font-bold text-gray-900 mb-6 flex items-center gap-2">
        <span class="w-1 h-5 bg-orange-500 rounded-full inline-block"></span>
        User Reviews
        <span id="review-count" class="text-sm font-normal text-gray-400 ml-1"></span>
    </h2>

    {{-- Reviews list --}}
    <div id="reviews-list" class="space-y-4 mb-8">
        <div class="text-sm text-gray-400">Loading reviews…</div>
    </div>

    {{-- Success message --}}
    <div id="review-success" class="hidden mb-4 flex items-center gap-3 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg text-sm">
        <svg class="w-4 h-4 text-green-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
        </svg>
        Thank you! Your review has been submitted.
    </div>

    {{-- Review form --}}
    <div class="bg-white rounded-xl border border-gray-200 p-5">
        <h3 class="text-sm font-bold text-gray-800 mb-4">Write a Review</h3>

        <div class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Name <span class="text-red-500">*</span></label>
                    <input type="text" id="review-name"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400"
                        placeholder="Your name">
                    <p id="error-name" class="text-red-500 text-xs mt-1 hidden"></p>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Email <span class="text-gray-400">(optional)</span></label>
                    <input type="email" id="review-email"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400"
                        placeholder="your@email.com">
                    <p id="error-email" class="text-red-500 text-xs mt-1 hidden"></p>
                </div>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-2">Rating <span class="text-red-500">*</span></label>
                <div class="flex items-center gap-1" id="star-rating">
                    @for($i = 1; $i <= 5; $i++)
                    <button type="button" data-value="{{ $i }}"
                        class="star-btn w-8 h-8 text-gray-300 hover:text-orange-400 transition-colors focus:outline-none">
                        <svg fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    </button>
                    @endfor
                </div>
                <p id="error-rating" class="text-red-500 text-xs mt-1 hidden"></p>
            </div>

            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1">Comment <span class="text-red-500">*</span></label>
                <textarea id="review-comment" rows="4"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-orange-400 resize-none"
                    placeholder="Share your experience…"></textarea>
                <p id="error-comment" class="text-red-500 text-xs mt-1 hidden"></p>
            </div>

            <button type="button" id="submit-review"
                class="px-5 py-2.5 rounded-lg text-sm font-semibold text-white transition-colors"
                style="background-color: #FF6900;">
                Submit Review
            </button>
        </div>
    </div>

</div>

<script>
const SLUG = '{{ $article->slug }}';
const API_BASE = '/api/article/' + SLUG + '/reviews';
const CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

let selectedRating = 0;

// ── Star rating ──
const stars = document.querySelectorAll('.star-btn');

function paintStars(n) {
    stars.forEach((s, idx) => {
        s.classList.toggle('text-orange-400', idx < n);
        s.classList.toggle('text-gray-300', idx >= n);
    });
}

stars.forEach((star, idx) => {
    star.addEventListener('mouseenter', () => paintStars(idx + 1));
    star.addEventListener('mouseleave', () => paintStars(selectedRating));
    star.addEventListener('click', () => {
        selectedRating = idx + 1;
        paintStars(selectedRating);
    });
});

// ── Render a single review card ──
function reviewCard(r) {
    const stars = Array.from({length: 5}, (_, i) =>
        `<svg class="w-3.5 h-3.5 ${i < r.rating ? 'text-orange-400' : 'text-gray-200'}" fill="currentColor" viewBox="0 0 20 20">
            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
        </svg>`
    ).join('');

    return `
    <div class="bg-gray-50 rounded-xl p-4 border border-gray-100">
        <div class="flex items-center justify-between mb-2">
            <div class="flex items-center gap-2">
                <div class="w-8 h-8 rounded-full bg-orange-100 flex items-center justify-center text-orange-600 font-bold text-sm flex-shrink-0">
                    ${r.initial}
                </div>
                <div>
                    <p class="text-sm font-semibold text-gray-800">${r.name}</p>
                    <p class="text-xs text-gray-400">${r.created_at}</p>
                </div>
            </div>
            <div class="flex items-center gap-0.5">${stars}</div>
        </div>
        <p class="text-sm text-gray-600 leading-relaxed">${r.comment}</p>
    </div>`;
}

// ── Load reviews ──
async function loadReviews() {
    const list = document.getElementById('reviews-list');
    const countEl = document.getElementById('review-count');

    try {
        const res = await fetch(API_BASE);
        const data = await res.json();

        if (data.reviews.length === 0) {
            list.innerHTML = '<p class="text-sm text-gray-400">No reviews yet. Be the first to share your thoughts!</p>';
            countEl.textContent = '';
        } else {
            list.innerHTML = data.reviews.map(reviewCard).join('');
            countEl.textContent = `(${data.count})`;
        }
    } catch (e) {
        list.innerHTML = '<p class="text-sm text-gray-400">Could not load reviews.</p>';
    }
}

// ── Submit review ──
document.getElementById('submit-review').addEventListener('click', async () => {
    // Clear errors
    ['name','email','rating','comment'].forEach(f => {
        const el = document.getElementById('error-' + f);
        if (el) { el.textContent = ''; el.classList.add('hidden'); }
    });

    if (!selectedRating) {
        const el = document.getElementById('error-rating');
        el.textContent = 'Please select a star rating.';
        el.classList.remove('hidden');
        return;
    }

    const btn = document.getElementById('submit-review');
    btn.disabled = true;
    btn.textContent = 'Submitting…';

    try {
        const res = await fetch(API_BASE, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF,
                'Accept': 'application/json',
            },
            body: JSON.stringify({
                name:    document.getElementById('review-name').value,
                email:   document.getElementById('review-email').value,
                rating:  selectedRating,
                comment: document.getElementById('review-comment').value,
            }),
        });

        const data = await res.json();

        if (data.success) {
            // Show success message
            document.getElementById('review-success').classList.remove('hidden');

            // Clear form
            document.getElementById('review-name').value = '';
            document.getElementById('review-email').value = '';
            document.getElementById('review-comment').value = '';
            selectedRating = 0;
            paintStars(0);

            // Prepend new review to list
            const list = document.getElementById('reviews-list');
            if (list.querySelector('p')) list.innerHTML = '';
            list.insertAdjacentHTML('afterbegin', reviewCard(data.review));

            // Update count
            const countEl = document.getElementById('review-count');
            const current = parseInt(countEl.textContent.replace(/\D/g, '')) || 0;
            countEl.textContent = `(${current + 1})`;

            // Hide success after 4 seconds
            setTimeout(() => {
                document.getElementById('review-success').classList.add('hidden');
            }, 4000);

        } else if (data.errors) {
            Object.entries(data.errors).forEach(([field, messages]) => {
                const el = document.getElementById('error-' + field);
                if (el) {
                    el.textContent = messages[0];
                    el.classList.remove('hidden');
                }
            });
        }
    } catch (e) {
        alert('Something went wrong. Please try again.');
    } finally {
        btn.disabled = false;
        btn.textContent = 'Submit Review';
    }
});

// Load on page load
loadReviews();
</script>

        </article>

        {{-- RIGHT — Sidebar --}}
        <aside>
            <div class="sticky top-6 space-y-8">

                {{-- Trending News --}}
                @php
                    $trendingNews = \App\Models\Article::where('category', 'trending')
                        ->where('slug', '!=', $article->slug)
                        ->latest('published_at')
                        ->limit(4)
                        ->get();
                @endphp

                @if($trendingNews->count())
                <div>
                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4 pb-2 border-b-2 border-orange-500 inline-block">
                        Trending News
                    </h3>
                    <div class="space-y-4">
                        @foreach($trendingNews as $item)
                        <a href="{{ route('article.show', $item->slug) }}" class="group flex gap-3 items-start">
                            <div class="w-[72px] h-[56px] rounded-lg overflow-hidden flex-shrink-0 flex items-center justify-center"
                                 style="background-color: {{ $item->img_color ?? '#1a1a2e' }}">
                                <img src="{{ asset($item->thumbnail) }}"
                                     alt="{{ $item->title }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" />
                            </div>
                            <div class="flex-1 min-w-0">
                                <h4 class="text-[13px] font-semibold text-gray-800 leading-snug group-hover:text-orange-500 transition-colors line-clamp-3">
                                    {{ $item->title }}
                                </h4>
                                @if($item->excerpt)
                                <p class="text-[11px] text-gray-400 mt-1 line-clamp-1">{{ Str::limit($item->excerpt, 60) }}</p>
                                @endif
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Buying Guides --}}
                @php
                    $guides = \App\Models\Article::where('category', 'popular')
                        ->where('slug', '!=', $article->slug)
                        ->latest('published_at')
                        ->limit(3)
                        ->get();
                @endphp

                @if($guides->count())
                <div>
                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-4 pb-2 border-b-2 border-orange-500 inline-block">
                        Buying Guides
                    </h3>
                    <div class="space-y-3">
                        @foreach($guides as $guide)
                        <a href="{{ route('article.show', $guide->slug) }}"
                           class="group block rounded-xl overflow-hidden relative shadow-sm">
                            <div class="h-[80px] w-full overflow-hidden"
                                 style="background-color: {{ $guide->img_color ?? '#1a1a2e' }}">
                                <img src="{{ asset($guide->thumbnail) }}"
                                     alt="{{ $guide->title }}"
                                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300" />
                            </div>
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent flex items-end p-3">
                                <p class="text-white text-[12px] font-semibold leading-snug line-clamp-2">
                                    {{ $guide->title }}
                                </p>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
                @endif

                {{-- Social Follow --}}
                <div>
                    <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider mb-1 pb-2 border-b-2 border-orange-500 inline-block">
                        Latest tech, all here
                    </h3>
                    <div class="mt-3 divide-y divide-gray-100">

                        <div class="flex items-center justify-between py-2.5">
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-red-600" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M23.5 6.19a3.02 3.02 0 0 0-2.12-2.14C19.54 3.5 12 3.5 12 3.5s-7.54 0-9.38.55A3.02 3.02 0 0 0 .5 6.19C0 8.04 0 12 0 12s0 3.96.5 5.81a3.02 3.02 0 0 0 2.12 2.14C4.46 20.5 12 20.5 12 20.5s7.54 0 9.38-.55a3.02 3.02 0 0 0 2.12-2.14C24 15.96 24 12 24 12s0-3.96-.5-5.81zM9.75 15.5v-7l6.5 3.5-6.5 3.5z"/>
                                    </svg>
                                </div>
                                <span class="text-sm font-medium text-gray-700">YouTube</span>
                            </div>
                            <a href="#" class="text-xs font-semibold text-orange-500 hover:text-orange-600 border border-orange-300 hover:border-orange-500 px-2.5 py-1 rounded-full transition-colors">Subscribe</a>
                        </div>

                        <div class="flex items-center justify-between py-2.5">
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded-full bg-pink-100 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-pink-600" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.406-11.845a1.44 1.44 0 1 0 0 2.881 1.44 1.44 0 0 0 0-2.881z"/>
                                    </svg>
                                </div>
                                <span class="text-sm font-medium text-gray-700">Instagram</span>
                            </div>
                            <a href="#" class="text-xs font-semibold text-orange-500 hover:text-orange-600 border border-orange-300 hover:border-orange-500 px-2.5 py-1 rounded-full transition-colors">Follow</a>
                        </div>

                        <div class="flex items-center justify-between py-2.5">
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded-full bg-gray-100 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-3.5 h-3.5 text-gray-800" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                                    </svg>
                                </div>
                                <span class="text-sm font-medium text-gray-700">X</span>
                            </div>
                            <a href="#" class="text-xs font-semibold text-orange-500 hover:text-orange-600 border border-orange-300 hover:border-orange-500 px-2.5 py-1 rounded-full transition-colors">Follow</a>
                        </div>

                        <div class="flex items-center justify-between py-2.5">
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-4 h-4 text-blue-600" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                    </svg>
                                </div>
                                <span class="text-sm font-medium text-gray-700">Facebook</span>
                            </div>
                            <a href="#" class="text-xs font-semibold text-orange-500 hover:text-orange-600 border border-orange-300 hover:border-orange-500 px-2.5 py-1 rounded-full transition-colors">Like</a>
                        </div>

                        <div class="flex items-center justify-between py-2.5">
                            <div class="flex items-center gap-2.5">
                                <div class="w-7 h-7 rounded-full bg-gray-100 flex items-center justify-center flex-shrink-0">
                                    <svg class="w-3.5 h-3.5 text-gray-800" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.33 6.33 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.33-6.34V8.69a8.18 8.18 0 0 0 4.79 1.53V6.77a4.85 4.85 0 0 1-1.02-.08z"/>
                                    </svg>
                                </div>
                                <span class="text-sm font-medium text-gray-700">TikTok</span>
                            </div>
                            <a href="#" class="text-xs font-semibold text-orange-500 hover:text-orange-600 border border-orange-300 hover:border-orange-500 px-2.5 py-1 rounded-full transition-colors">Follow</a>
                        </div>

                    </div>
                </div>

            </div>
        </aside>

    </div>
</div>

{{-- FAQ Accordion JS --}}
<script>
const stars = document.querySelectorAll('.star-btn');
const ratingInput = document.getElementById('rating-input');
let selected = parseInt(ratingInput.value) || 0;

function paintStars(n) {
    stars.forEach((s, idx) => {
        s.classList.toggle('text-orange-400', idx < n);
        s.classList.toggle('text-gray-300', idx >= n);
    });
}

paintStars(selected);

stars.forEach((star, idx) => {
    star.addEventListener('mouseenter', () => paintStars(idx + 1));
    star.addEventListener('mouseleave', () => paintStars(selected));
    star.addEventListener('click', () => {
        selected = idx + 1;
        ratingInput.value = selected;
        paintStars(selected);
    });
});

function submitReview() {
    if (!ratingInput.value) {
        alert('Please select a star rating.');
        return;
    }
    ratingInput.closest('form').submit();
}
</script>



{{-- Prose styles --}}
<style>
.article-body h2 { font-size: 1.25rem; font-weight: 800; color: #111827; margin-top: 2rem; margin-bottom: 0.75rem; }
.article-body h3 { font-size: 1.05rem; font-weight: 700; color: #111827; margin-top: 1.5rem; margin-bottom: 0.5rem; border-left: 3px solid #f97316; padding-left: 0.6rem; }
.article-body p  { margin-bottom: 1rem; line-height: 1.8; color: #374151; }
.article-body strong { font-weight: 700; color: #111827; }
.article-body ul { list-style: disc; padding-left: 1.5rem; margin-bottom: 1rem; }
.article-body ul li { margin-bottom: 0.4rem; color: #374151; }
</style>

@endsection