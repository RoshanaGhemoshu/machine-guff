{{-- Place this BEFORE </head> in your app.blade.php to prevent dark mode flash --}}
{{-- <script>if(localStorage.theme==='dark'){document.documentElement.classList.add('dark')}else{document.documentElement.classList.remove('dark')}</script> --}}

<header class="sticky top-0 z-50 bg-white dark:bg-gray-900 border-b border-gray-100 dark:border-gray-800 transition-colors duration-300" x-data="{ mobileMenuOpen: false }">

    {{-- Row 1: Logo --}}
    <div class="max-w-7xl mx-auto px-4 h-12 flex items-center justify-center">
        <a href="{{ url('/') }}" style="text-decoration: none;" class="flex-shrink-0">
            <svg width="220" height="48" viewBox="0 0 220 48" xmlns="http://www.w3.org/2000/svg" style="overflow: visible; display: block;">
                <defs>
                    <linearGradient id="logoGrad" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#f97316"/>
                        <stop offset="100%" stop-color="#ec4899"/>
                    </linearGradient>
                    <linearGradient id="logoShadow" x1="0%" y1="0%" x2="100%" y2="0%">
                        <stop offset="0%" stop-color="#FF7A18"/>
                        <stop offset="100%" stop-color="#FF7A18"/>
                    </linearGradient>
                    <mask id="shadowMask">
                        <rect width="220" height="60" fill="white"/>
                        <text x="110" y="36" text-anchor="middle"
                            font-family="Impact, sans-serif" font-size="32"
                            fill="black" stroke="black" stroke-width="2"
                            stroke-linejoin="round" paint-order="stroke">
                            Machine Guff
                        </text>
                    </mask>
                </defs>

                {{-- Shadow --}}
                <text x="110" y="39" text-anchor="middle"
                    font-family="Impact, sans-serif" font-size="32"
                    fill="#FF7A18"
                    stroke="#FF7A18"
                    stroke-width="2"
                    stroke-linejoin="round"
                    paint-order="stroke"
                    mask="url(#shadowMask)">
                    Machine Guff
                </text>

                {{-- Gradient fill behind white --}}
                <text x="110" y="36" text-anchor="middle"
                    font-family="Impact, sans-serif" font-size="32"
                    fill="url(#logoGrad)">
                    Machine Guff
                </text>

                {{-- White fill + thin gradient stroke --}}
                <text x="110" y="36" text-anchor="middle"
                    font-family="Impact, sans-serif" font-size="32"
                    fill="#ffffff"
                    stroke="url(#logoGrad)"
                    stroke-width="2"
                    stroke-linejoin="round"
                    paint-order="stroke">
                    Machine Guff
                </text>
            </svg>
        </a>
    </div>

    {{-- Row 2: Nav + Search + Toggle --}}
    <div class="max-w-7xl mx-auto px-4 h-12 flex items-center justify-between gap-3 relative">

        {{-- Left: hamburger (mobile) --}}
        <div class="flex items-center gap-3 flex-shrink-0">
            <button class="sm:hidden text-gray-900 dark:text-gray-100 hover:text-gray-700 dark:hover:text-gray-300 transition-colors"
                @click="mobileMenuOpen = !mobileMenuOpen">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                    <line x1="3" y1="5" x2="21" y2="5" />
                    <line x1="3" y1="12" x2="21" y2="12" />
                    <line x1="3" y1="19" x2="21" y2="19" />
                </svg>
            </button>
        </div>

        {{-- Center: nav links --}}
        <nav class="hidden sm:flex items-center gap-4 md:gap-7 absolute left-1/2 -translate-x-1/2">
            @foreach ([
                'Home'           => '/',
                'Recent Launch'  => '/recent-launch',
                'Trending Now'   => '/trending',
                'Popular Stories'=> '/popular',
                'Reviews'        => '/reviews',
            ] as $label => $href)
            <a href="{{ $href }}"
                class="text-sm transition-colors pb-0.5 whitespace-nowrap
                {{ ($href === '/' && request()->is('/')) || ($href !== '/' && request()->is(ltrim($href, '/')))
                     ? 'text-gray-900 dark:text-white font-semibold nav-active-bar'
                     : 'text-gray-500 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-100 font-medium' }}">
                {{ $label }}
            </a>
            @endforeach
        </nav>

        {{-- Right: Search + Toggle --}}
        <div class="flex items-center gap-2 flex-shrink-0">

            {{-- Search with suggestions --}}
            <div class="relative flex items-center" x-data="searchWidget()" @click.outside="open = false">
                <span class="absolute left-3 text-gray-500 dark:text-gray-400 pointer-events-none z-10">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="7" />
                        <path d="m21 21-4.35-4.35" />
                    </svg>
                </span>
                <input
                    type="text"
                    placeholder="Search..."
                    autocomplete="off"
                    x-model="query"
                    @focus="open = true; fetchSuggestions()"
                    @keydown.arrow-down.prevent="moveDown"
                    @keydown.arrow-up.prevent="moveUp"
                    @keydown.enter.prevent="submitSearch"
                    @keydown.escape="open = false"
                    @input="fetchSuggestions"
                    class="pl-9 pr-4 py-1.5 text-sm rounded-full border border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-800 text-gray-900 dark:text-gray-100 placeholder-gray-500 dark:placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-orange-300 focus:border-transparent transition-all w-36 sm:w-52 md:w-72" />

                {{-- Suggestions Dropdown --}}
                <div
                    x-show="open && suggestions.length > 0"
                    x-transition:enter="transition ease-out duration-150"
                    x-transition:enter-start="opacity-0 -translate-y-1"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-100"
                    x-transition:leave-start="opacity-100 translate-y-0"
                    x-transition:leave-end="opacity-0 -translate-y-1"
                    class="absolute top-full mt-1 left-0 w-full min-w-[260px] bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl shadow-lg z-50 py-1.5 px-2 max-h-72 overflow-y-auto">

                    {{-- Items rendered by JS directly --}}
                    <div id="suggestions-list"></div>

                    <div class="border-t border-gray-100 dark:border-gray-700 mx-1 mt-0.5"></div>

                    <a :href="'/search?q=' + encodeURIComponent(query)"
                        class="flex items-center justify-center gap-1 px-4 py-2 mt-0.5 rounded-lg text-sm font-semibold text-orange-500 hover:bg-orange-50 dark:hover:bg-orange-900/20 transition-colors no-underline cursor-pointer">
                        View all results for "<span x-text="query"></span>"
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>

            {{-- Dark / Light toggle --}}
            <button
                id="theme-toggle"
                class="flex-shrink-0 w-8 h-8 flex items-center justify-center rounded-full text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors border border-gray-300 dark:border-gray-600"
                title="Toggle dark mode">

                {{-- Moon (shown in light mode) --}}
                <svg id="icon-moon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z" />
                </svg>

                {{-- Sun (shown in dark mode) --}}
                <svg id="icon-sun" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="display:none;">
                    <circle cx="12" cy="12" r="5"/>
                    <line x1="12" y1="1" x2="12" y2="3"/>
                    <line x1="12" y1="21" x2="12" y2="23"/>
                    <line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/>
                    <line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/>
                    <line x1="1" y1="12" x2="3" y2="12"/>
                    <line x1="21" y1="12" x2="23" y2="12"/>
                    <line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/>
                    <line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>
                </svg>
            </button>

        </div>
    </div>

    {{-- Mobile dropdown --}}
    <div x-show="mobileMenuOpen"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="sm:hidden border-t border-gray-100 dark:border-gray-700 bg-white dark:bg-gray-900 shadow-lg"
        @click.outside="mobileMenuOpen = false">
        <nav class="max-w-7xl mx-auto px-4 py-3 flex flex-col">
            @foreach ([
                'Home'           => '/',
                'Recent Launch'  => '/recent-launch',
                'Trending Now'   => '/trending',
                'Popular Stories'=> '/popular',
                'Reviews'        => '/reviews',
            ] as $label => $href)
            <a href="{{ $href }}"
                class="text-[15px] py-3 border-b border-gray-100 dark:border-gray-700 last:border-0 transition-colors
                {{ ($href === '/' && request()->is('/')) || ($href !== '/' && request()->is(ltrim($href, '/')))
                     ? 'text-orange-500 font-semibold'
                     : 'text-gray-700 dark:text-gray-300 hover:text-orange-500 dark:hover:text-orange-400 font-medium' }}"
                @click="mobileMenuOpen = false">
                {{ $label }}
            </a>
            @endforeach
        </nav>
    </div>

</header>

<script>
    (function () {
        if (localStorage.theme === 'dark') {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    })();

    document.addEventListener('DOMContentLoaded', function () {
        const btn      = document.getElementById('theme-toggle');
        const iconMoon = document.getElementById('icon-moon');
        const iconSun  = document.getElementById('icon-sun');

        function updateIcons() {
            const isDark = document.documentElement.classList.contains('dark');
            iconMoon.style.display = isDark ? 'none'  : 'block';
            iconSun.style.display  = isDark ? 'block' : 'none';
        }

        updateIcons();

        btn.addEventListener('click', function () {
            const isDark = document.documentElement.classList.contains('dark');
            if (isDark) {
                document.documentElement.classList.remove('dark');
                localStorage.theme = 'light';
            } else {
                document.documentElement.classList.add('dark');
                localStorage.theme = 'dark';
            }
            updateIcons();
        });
    });
</script>

<script>
    function searchWidget() {
        return {
            query: '',
            open: false,
            activeIdx: -1,
            suggestions: [],
            debounceTimer: null,

            fetchSuggestions() {
                clearTimeout(this.debounceTimer);
                const q = this.query.trim();
                if (q.length < 2) {
                    this.suggestions = [];
                    this.open = false;
                    return;
                }
                this.debounceTimer = setTimeout(async () => {
                    try {
                        const res  = await fetch(`/search/suggestions?q=${encodeURIComponent(q)}`);
                        const data = await res.json();
                        this.suggestions = data;
                        this.activeIdx   = -1;
                        this.open = data.length > 0;
                        this.renderList();
                    } catch (e) {
                        this.suggestions = [];
                        this.open = false;
                    }
                }, 250);
            },

            renderList() {
                const container = document.getElementById('suggestions-list');
                if (!container) return;
                container.innerHTML = '';
                this.suggestions.forEach((item) => {
                    const a = document.createElement('a');
                    a.href = '/article/' + item.slug;
                    a.className = 'flex items-center px-3 py-2 mb-0.5 rounded-lg transition-colors no-underline cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700';
                    a.innerHTML = `
                        <div class="flex-1 min-w-0">
                            <span class="text-xs px-2 py-0.5 rounded-full whitespace-nowrap inline-block mb-1" style="background-color: #FF6900; color: #ffffff;">${item.brand}</span>
                            <span class="block text-sm font-medium text-gray-800 dark:text-gray-200 leading-snug">${item.label}</span>
                        </div>`;
                    container.appendChild(a);
                });
            },

            submitSearch() {
                if (this.activeIdx >= 0 && this.suggestions[this.activeIdx]) {
                    window.location.href = '/article/' + this.suggestions[this.activeIdx].slug;
                } else if (this.query.trim()) {
                    window.location.href = '/search?q=' + encodeURIComponent(this.query.trim());
                }
            },

            moveDown() {
                this.activeIdx = Math.min(this.activeIdx + 1, this.suggestions.length - 1);
            },

            moveUp() {
                this.activeIdx = Math.max(this.activeIdx - 1, 0);
            },
        }
    }
</script>