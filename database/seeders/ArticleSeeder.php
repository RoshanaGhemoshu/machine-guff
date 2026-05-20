<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        Article::truncate();

        // ══════════════════════════════════════════════════════════════════════
        //  ARTICLE LIST
        //  Each entry has a 'body_key' and 'faq_key' that map to the
        //  $bodies and $faqSets arrays below, so the correct content
        //  gets attached to each article when seeding.
        // ══════════════════════════════════════════════════════════════════════

        $articles = [

            // ── Recent Launch ─────────────────────────────────────────────────
            [
                'category'    => 'recent-launch',
                'brand'       => 'SAMSUNG',
                'brand_color' => 'text-blue-600',
                'date'        => '2025-04-24',
                'title'       => 'Dahua LM27 U401A Review',
                'slug'        => 'dahua-lm27-u401a-review',
                'excerpt'     => 'Dahua Technology has now launched the new Dahua LM27 U401A, a 27-inch 4K UHD IPS Monitor in Nepal that punches well above its price bracket.',
                'thumbnail'   => '/images/desktop-recent.png',
                'img_color'   => '#1e3a5f',
                'is_featured' => false,
                'body_key'    => 'dahua',
                'faq_key'     => 'dahua',
            ],
            [
                'category'    => 'recent-launch',
                'brand'       => 'SAMSUNG',
                'brand_color' => 'text-blue-600',
                'date'        => '2025-04-24',
                'title'       => 'Everything you need to know about Samsung S26 Series',
                'slug'        => 'samsung-s26-series',
                'excerpt'     => "Samsung's Galaxy S26 series is set to be one of the most exciting smartphone releases of the year, bringing major upgrades in display, performance, and camera.",
                'thumbnail'   => '/images/samsung.png',
                'img_color'   => '#1a1a2e',
                'is_featured' => false,
                'body_key'    => 'samsung_s26',
                'faq_key'     => 'samsung_s26',
            ],
            [
                'category'    => 'recent-launch',
                'brand'       => 'APPLE',
                'brand_color' => 'text-gray-500',
                'date'        => '2025-04-24',
                'title'       => "MacBook Air M5: Apple's Most Popular Macbook Gets a Big Upgrade",
                'slug'        => 'macbook-air-m5-upgrade',
                'excerpt'     => "The MacBook Air M5 is Apple's latest update to its most popular MacBook lineup, bringing the powerful M5 chip with remarkable performance and all-day battery life.",
                'thumbnail'   => '/images/mac.png',
                'img_color'   => '#0f4c81',
                'is_featured' => false,
                'body_key'    => 'macbook_m5',
                'faq_key'     => 'macbook_m5',
            ],
            [
                'category'    => 'recent-launch',
                'brand'       => 'APPLE',
                'brand_color' => 'text-gray-500',
                'date'        => '2025-04-24',
                'title'       => "MacBook Air M5: Apple's Most Popular Macbook Gets a Big Upgrade",
                'slug'        => 'macbook-air-m5-upgrade-2',
                'excerpt'     => "The MacBook Air M5 is Apple's latest update to its most popular MacBook lineup, bringing the powerful M5 chip with remarkable performance and all-day battery life.",
                'thumbnail'   => '/images/mac.png',
                'img_color'   => '#0f4c81',
                'is_featured' => false,
                'body_key'    => 'macbook_m5',
                'faq_key'     => 'macbook_m5',
            ],

            // ── Trending ──────────────────────────────────────────────────────
            [
                'category'    => 'trending',
                'brand'       => 'SAMSUNG',
                'brand_color' => 'text-blue-600',
                'date'        => '2025-04-24',
                'title'       => 'Dahua LM27 U401A Review',
                'slug'        => 'trending-dahua-lm27',
                'excerpt'     => 'Dahua Technology has now launched the new Dahua LM27 U401A, 27-inch 4K UHD IPS Monitor in Nepal...',
                'thumbnail'   => '/images/desktop-recent.png',
                'img_color'   => '#1e3a5f',
                'is_featured' => false,
                'body_key'    => 'dahua',
                'faq_key'     => 'dahua',
            ],
            [
                'category'    => 'trending',
                'brand'       => 'SAMSUNG',
                'brand_color' => 'text-blue-600',
                'date'        => '2025-04-24',
                'title'       => 'Everything you need to know about Samsung S26 Series',
                'slug'        => 'trending-samsung-s26',
                'excerpt'     => "Samsung's Galaxy S26 series is set to be one of the most exciting releases in the smartphone market...",
                'thumbnail'   => '/images/samsung.png',
                'img_color'   => '#1a1a2e',
                'is_featured' => false,
                'body_key'    => 'samsung_s26',
                'faq_key'     => 'samsung_s26',
            ],
            [
                'category'    => 'trending',
                'brand'       => 'APPLE',
                'brand_color' => 'text-gray-500',
                'date'        => '2025-04-24',
                'title'       => "MacBook Air M5: Apple's Most Popular Macbook Gets a Big Upgrade",
                'slug'        => 'trending-macbook-m5',
                'excerpt'     => "The MacBook Air M5 is Apple's latest update to its most popular MacBook lineup...",
                'thumbnail'   => '/images/mac.png',
                'img_color'   => '#0f4c81',
                'is_featured' => false,
                'body_key'    => 'macbook_m5',
                'faq_key'     => 'macbook_m5',
            ],
            [
                'category'    => 'trending',
                'brand'       => 'APPLE',
                'brand_color' => 'text-gray-500',
                'date'        => '2025-04-24',
                'title'       => "MacBook Air M5: Apple's Most Popular Macbook Gets a Big Upgrade",
                'slug'        => 'trending-macbook-m5-2',
                'excerpt'     => "The MacBook Air M5 is Apple's latest update to its most popular MacBook lineup...",
                'thumbnail'   => '/images/mac.png',
                'img_color'   => '#0f4c81',
                'is_featured' => false,
                'body_key'    => 'macbook_m5',
                'faq_key'     => 'macbook_m5',
            ],

            // ── Editor Picks ──────────────────────────────────────────────────
            [
                'category'    => 'editor-pick',
                'brand'       => 'SAMSUNG',
                'brand_color' => 'text-blue-600',
                'date'        => '2025-04-24',
                'title'       => 'Why we love the Galaxy Z Fold 6',
                'slug'        => 'editor-galaxy-z-fold-6',
                'excerpt'     => 'The Galaxy Z Fold 6 is Samsung\'s most polished foldable to date — slimmer, lighter, and smarter than ever before.',
                'thumbnail'   => '/images/galaxy.png',
                'img_color'   => '#1a1a2e',
                'is_featured' => false,
                'body_key'    => 'galaxy_z_fold6',
                'faq_key'     => 'galaxy_z_fold6',
            ],
            [
                'category'    => 'editor-pick',
                'brand'       => 'APPLE',
                'brand_color' => 'text-gray-500',
                'date'        => '2025-04-24',
                'title'       => 'Our Verdict: iPhone 17e',
                'slug'        => 'editor-iphone-17e',
                'excerpt'     => 'The iPhone 17e brings flagship Apple Intelligence features to an affordable price — here is our full verdict.',
                'thumbnail'   => '/images/galaxy.png',
                'img_color'   => '#1e293b',
                'is_featured' => false,
                'body_key'    => 'iphone_17e',
                'faq_key'     => 'iphone_17e',
            ],
            [
                'category'    => 'editor-pick',
                'brand'       => 'APPLE',
                'brand_color' => 'text-gray-500',
                'date'        => '2025-04-24',
                'title'       => "MacBook Neo: Editor's Take",
                'slug'        => 'editor-macbook-neo',
                'excerpt'     => 'A rumoured MacBook that could sit between the Air and Pro — our editors break down everything we know so far.',
                'thumbnail'   => '/images/galaxy.png',
                'img_color'   => '#e5e7eb',
                'is_featured' => false,
                'body_key'    => 'macbook_neo',
                'faq_key'     => 'macbook_neo',
            ],

            // ── Reviews ───────────────────────────────────────────────────────
            [
                'category'    => 'popular',
                'brand'       => 'APPLE',
                'brand_color' => 'text-gray-500',
                'date'        => '2025-04-24',
                'title'       => "MacBook Air M5: Apple's Most Popular Macbook Gets a Big Upgrade",
                'slug'        => 'popular-macbook-m5-featured',
                'excerpt'     => "The MacBook Air M5 is Apple's latest update to its most popular MacBook lineup...",
                'thumbnail'   => '/images/popular.png',
                'img_color'   => '#0f4c81',
                'is_featured' => true,
                'body_key'    => 'macbook_m5',
                'faq_key'     => 'macbook_m5',
            ],
            [
                'category'    => 'popular',
                'brand'       => 'SAMSUNG',
                'brand_color' => 'text-blue-600',
                'date'        => '2025-04-24',
                'title'       => 'Dahua LM27 U401A Review',
                'slug'        => 'popular-dahua-lm27',
                'excerpt'     => 'Dahua Technology has now launched the new Dahua LM27 U401A, 27-inch 4K UHD IPS Monitor in Nepal...',
                'thumbnail'   => '/images/desktop-recent.png',
                'img_color'   => '#1e3a5f',
                'is_featured' => false,
                'body_key'    => 'dahua',
                'faq_key'     => 'dahua',
            ],
            [
                'category'    => 'popular',
                'brand'       => 'SAMSUNG',
                'brand_color' => 'text-blue-600',
                'date'        => '2025-04-24',
                'title'       => 'Everything you need to know about Samsung S26 Series',
                'slug'        => 'popular-samsung-s26',
                'excerpt'     => "Samsung's Galaxy S26 series is set to be one of the most exciting releases in the smartphone market...",
                'thumbnail'   => '/images/samsung.png',
                'img_color'   => '#1a1a2e',
                'is_featured' => false,
                'body_key'    => 'samsung_s26',
                'faq_key'     => 'samsung_s26',
            ],
            [
                'category'    => 'popular',
                'brand'       => 'APPLE',
                'brand_color' => 'text-gray-500',
                'date'        => '2025-04-24',
                'title'       => "MacBook Air M5: Apple's Most Popular Macbook Gets a Big Upgrade",
                'slug'        => 'popular-macbook-m5',
                'excerpt'     => "The MacBook Air M5 is Apple's latest update to its most popular MacBook lineup...",
                'thumbnail'   => '/images/mac.png',
                'img_color'   => '#0f4c81',
                'is_featured' => false,
                'body_key'    => 'macbook_m5',
                'faq_key'     => 'macbook_m5',
            ],
            [
                'category'    => 'popular',
                'brand'       => 'APPLE',
                'brand_color' => 'text-gray-500',
                'date'        => '2025-04-24',
                'title'       => "MacBook Air M5: Apple's Most Popular Macbook Gets a Big Upgrade",
                'slug'        => 'popular-macbook-m5-2',
                'excerpt'     => "The MacBook Air M5 is Apple's latest update to its most popular MacBook lineup...",
                'thumbnail'   => '/images/mac.png',
                'img_color'   => '#0f4c81',
                'is_featured' => false,
                'body_key'    => 'macbook_m5',
                'faq_key'     => 'macbook_m5',
            ],

            // ── Popular Stories ───────────────────────────────────────────────────────
            [
                'category'    => 'review',
                'brand'       => 'APPLE',
                'brand_color' => 'text-gray-500',
                'date'        => '2025-04-24',
                'title'       => "MacBook Air M5: Apple's Most Popular Macbook Gets a Big Upgrade",
                'slug'        => 'review-macbook-m5-hero',
                'excerpt'     => "The MacBook Air M5 is Apple's latest update to its most popular MacBook lineup...",
                'thumbnail'   => '/images/reviews-hero.png',
                'img_color'   => '#0f4c81',
                'is_featured' => false,
                'body_key'    => 'macbook_m5',
                'faq_key'     => 'macbook_m5',
            ],
            [
                'category'    => 'review',
                'brand'       => 'SAMSUNG',
                'brand_color' => 'text-blue-600',
                'date'        => '2025-04-24',
                'title'       => 'Dahua LM27 U401A Review',
                'slug'        => 'review-dahua-lm27',
                'excerpt'     => 'Dahua Technology has now launched the new Dahua LM27 U401A, 27-inch 4K UHD IPS Monitor in Nepal...',
                'thumbnail'   => '/images/desktop-recent.png',
                'img_color'   => '#1e3a5f',
                'is_featured' => false,
                'body_key'    => 'dahua',
                'faq_key'     => 'dahua',
            ],
            [
                'category'    => 'review',
                'brand'       => 'SAMSUNG',
                'brand_color' => 'text-blue-600',
                'date'        => '2025-04-24',
                'title'       => 'Everything you need to know about Samsung S26 Series',
                'slug'        => 'review-samsung-s26',
                'excerpt'     => "Samsung's Galaxy S26 series is set to be one of the most exciting releases in the smartphone market...",
                'thumbnail'   => '/images/samsung.png',
                'img_color'   => '#1a1a2e',
                'is_featured' => false,
                'body_key'    => 'samsung_s26',
                'faq_key'     => 'samsung_s26',
            ],
            [
                'category'    => 'review',
                'brand'       => 'APPLE',
                'brand_color' => 'text-gray-500',
                'date'        => '2025-04-24',
                'title'       => "MacBook Air M5: Apple's Most Popular Macbook Gets a Big Upgrade",
                'slug'        => 'review-macbook-m5',
                'excerpt'     => "The MacBook Air M5 is Apple's latest update to its most popular MacBook lineup...",
                'thumbnail'   => '/images/mac.png',
                'img_color'   => '#0f4c81',
                'is_featured' => false,
                'body_key'    => 'macbook_m5',
                'faq_key'     => 'macbook_m5',
            ],
            [
                'category'    => 'review',
                'brand'       => 'SAMSUNG',
                'brand_color' => 'text-blue-600',
                'date'        => '2025-04-24',
                'title'       => 'Dahua LM27 U401A Review',
                'slug'        => 'review-dahua-lm27-2',
                'excerpt'     => 'Dahua Technology has now launched the new Dahua LM27 U401A, 27-inch 4K UHD IPS Monitor in Nepal...',
                'thumbnail'   => '/images/desktop-recent.png',
                'img_color'   => '#1e3a5f',
                'is_featured' => false,
                'body_key'    => 'dahua',
                'faq_key'     => 'dahua',
            ],
            [
                'category'    => 'review',
                'brand'       => 'SAMSUNG',
                'brand_color' => 'text-blue-600',
                'date'        => '2025-04-24',
                'title'       => 'Everything you need to know about Samsung S26 Series',
                'slug'        => 'review-samsung-s26-2',
                'excerpt'     => "Samsung's Galaxy S26 series is set to be one of the most exciting releases in the smartphone market...",
                'thumbnail'   => '/images/samsung.png',
                'img_color'   => '#1a1a2e',
                'is_featured' => false,
                'body_key'    => 'samsung_s26',
                'faq_key'     => 'samsung_s26',
            ],
            [
                'category'    => 'review',
                'brand'       => 'APPLE',
                'brand_color' => 'text-gray-500',
                'date'        => '2025-04-24',
                'title'       => "MacBook Air M5: Apple's Most Popular Macbook Gets a Big Upgrade",
                'slug'        => 'review-macbook-m5-2',
                'excerpt'     => "The MacBook Air M5 is Apple's latest update to its most popular MacBook lineup...",
                'thumbnail'   => '/images/mac.png',
                'img_color'   => '#0f4c81',
                'is_featured' => false,
                'body_key'    => 'macbook_m5',
                'faq_key'     => 'macbook_m5',
            ],
        ];


        // ══════════════════════════════════════════════════════════════════════
        //  ARTICLE BODIES
        //  Full HTML content for each article. Referenced by 'body_key'.
        // ══════════════════════════════════════════════════════════════════════

        $bodies = [

            // ╔══════════════════════════════════════════════════════════════╗
            // ║  Dahua LM27 U401A — 27-inch 4K IPS Monitor                 ║
            // ╚══════════════════════════════════════════════════════════════╝
            'dahua' => '
                <p>
                    Dahua Technology — a name better known in the security camera and surveillance industry —
                    has made a bold entry into the consumer monitor space with the <strong>LM27 U401A</strong>.
                    This 27-inch 4K UHD IPS display is aimed squarely at professionals, content creators, and
                    power users in Nepal who want colour accuracy and a large workspace without paying a
                    premium brand tax. On paper, the specifications are impressive. In real-world use, it
                    largely delivers on those promises.
                </p>

                <h3>Build Quality & Design</h3>
                <p>
                    The LM27 U401A makes a strong first impression straight out of the box. The monitor
                    features ultra-thin bezels on three sides — top, left, and right — measuring just
                    6mm each, which makes it ideal for multi-monitor setups where screen continuity matters.
                    The bottom bezel is slightly thicker to accommodate the subtle Dahua branding and
                    control buttons, but it never feels obtrusive.
                </p>
                <p>
                    The stand is sturdy and offers a reasonable tilt adjustment (from -5° to +15°), though
                    it lacks height adjustment or pivot rotation out of the box. The VESA 100×100mm mount
                    on the back means you can pair it with a third-party arm if you need more flexibility.
                    The overall build uses a matte black plastic chassis that feels solid — there is no
                    flex or creaking — and the matte screen coating does an excellent job of reducing
                    distracting reflections in office environments.
                </p>

                <h3>Display Quality</h3>
                <p>
                    This is where the LM27 U401A genuinely shines. The 27-inch IPS panel renders a
                    3840×2160 (4K UHD) resolution at a pixel density of roughly 163 PPI, which means
                    text and images appear razor-sharp. At typical viewing distances of 60–80cm, individual
                    pixels are completely indistinguishable to the naked eye.
                </p>
                <p>
                    Dahua ships this monitor with factory Delta E&lt;2 colour calibration, meaning colour
                    accuracy is verified before it leaves the factory — a feature you typically only find
                    on professional monitors costing significantly more. The display covers <strong>95% of
                    the DCI-P3 colour space</strong> and <strong>99% of sRGB</strong>, making it equally
                    at home editing photos, colour-grading videos, or simply consuming high-quality content.
                </p>
                <p>
                    Peak brightness is rated at 350 nits. This is adequate for most indoor environments
                    with controlled lighting, but if your workspace has large windows or direct sunlight,
                    you may find the screen slightly dim during the brightest parts of the day. There is
                    no HDR certification on this panel, which is a minor limitation for HDR content
                    playback. The IPS panel also delivers excellent viewing angles — up to 178° horizontal
                    and vertical — so colours and contrast remain consistent whether you are sitting
                    directly in front or off to the side.
                </p>
                <p>
                    The refresh rate is 60Hz, which is standard for a professional colour-accurate display.
                    If you are a competitive gamer looking for 144Hz or higher, this is not your monitor.
                    But for creative work, video editing, coding, or general productivity, 60Hz is
                    perfectly smooth and entirely sufficient.
                </p>

                <h3>Connectivity</h3>
                <p>
                    The port selection on the LM27 U401A is one of its strongest selling points. Around
                    the back you will find:
                </p>
                <ul>
                    <li><strong>2× HDMI 2.0</strong> — supports 4K at 60Hz on both ports</li>
                    <li><strong>1× DisplayPort 1.4</strong> — ideal for connecting a desktop GPU for maximum bandwidth</li>
                    <li><strong>1× USB-C</strong> with <strong>65W Power Delivery</strong> — connect a modern laptop and charge it simultaneously with a single cable</li>
                    <li><strong>4× USB-A 3.0</strong> — turn the monitor into a USB hub for your keyboard, mouse, and drives</li>
                    <li><strong>3.5mm audio out</strong> — for connecting headphones or external speakers</li>
                </ul>
                <p>
                    The USB-C with 65W PD is a particularly welcome feature. For MacBook Air or Dell XPS
                    users, a single cable handles both display output and laptop charging, dramatically
                    reducing desk clutter. It is a feature that still commands a premium on many competing
                    monitors in this price range.
                </p>

                <h3>Performance in Daily Use</h3>
                <p>
                    After extended daily use across tasks including photo editing in Lightroom, 4K video
                    editing in DaVinci Resolve, spreadsheet work, and general web browsing, the LM27 U401A
                    holds up well. Colour consistency across the screen is excellent with no visible
                    banding or uniformity issues. The matte coating keeps things comfortable during long
                    sessions, avoiding the eye strain that glossy panels sometimes cause under artificial
                    lighting.
                </p>
                <p>
                    The on-screen display (OSD) menu is navigated via physical buttons on the bottom
                    bezel. The menu layout is logical and well-organised, with controls for brightness,
                    contrast, colour temperature, input selection, and picture mode. There are several
                    preset modes — Standard, sRGB, Movie, and User — that offer a reasonable starting
                    point for different use cases.
                </p>

                <h3>Price & Value in Nepal</h3>
                <p>
                    The Dahua LM27 U401A is positioned at a mid-range price point in Nepal, making it
                    significantly more affordable than comparable offerings from established monitor
                    brands like LG, BenQ, or Dell that offer similar colour accuracy and factory
                    calibration. For creative professionals, design students, or anyone upgrading from a
                    1080p or 1440p display, the value proposition is compelling.
                </p>

                <h3>Verdict</h3>
                <p>
                    The Dahua LM27 U401A is a genuinely impressive monitor that punches above its price
                    bracket. It offers factory-calibrated colour accuracy, 4K sharpness, generous
                    connectivity including USB-C PD, and a clean professional design. The 60Hz refresh
                    rate and modest 350 nit brightness are the only meaningful limitations, and neither
                    is a dealbreaker for its target audience. If you need a colour-accurate 4K workspace
                    in Nepal without spending a fortune, this monitor deserves serious consideration.
                </p>
            ',

            // ╔══════════════════════════════════════════════════════════════╗
            // ║  Samsung Galaxy S26 Series                                  ║
            // ╚══════════════════════════════════════════════════════════════╝
            'samsung_s26' => '
                <p>
                    Samsung\'s Galaxy S series has long been the benchmark against which all Android
                    flagships are measured, and the <strong>Galaxy S26 series</strong> continues that
                    tradition with meaningful improvements across every dimension. With three models —
                    the standard S26, the S26+, and the S26 Ultra — Samsung covers a wide range of
                    buyers, from those who want a compact everyday flagship to power users who demand
                    the absolute best Android can offer. This is everything you need to know.
                </p>

                <h3>Design & Build Quality</h3>
                <p>
                    Samsung has refined the Galaxy S26 design with a focus on ergonomics and premium
                    materials. The standard S26 and S26+ feature an Armour Aluminium frame with
                    Corning Gorilla Glass Victus 3 on both front and back. The S26 Ultra steps up
                    to a titanium frame — the same material approach popularised by Apple — which
                    delivers a noticeably stiffer and more premium feel in the hand.
                </p>
                <p>
                    The bezels across the entire lineup have been further reduced compared to the S25
                    series, giving the displays a more immersive appearance. Samsung has also refined
                    the camera module bump on the back, making it flatter and less prone to wobbling
                    on flat surfaces. All three models carry an <strong>IP68 rating</strong> for dust
                    and water resistance, certified for submersion in up to 1.5 metres of water for
                    30 minutes.
                </p>

                <h3>Display</h3>
                <p>
                    All three S26 models use Samsung\'s latest <strong>Dynamic AMOLED 2X</strong>
                    panels with a variable refresh rate of 1Hz to 120Hz (ProMotion). The standard S26
                    sports a 6.2-inch display, the S26+ offers 6.7 inches, and the S26 Ultra expands
                    to a commanding 6.9-inch panel.
                </p>
                <p>
                    Peak brightness has been pushed to an impressive <strong>2,600 nits</strong> on
                    the S26 Ultra, making it one of the brightest smartphone displays ever made.
                    Outdoor visibility in direct Nepal sunlight — historically a weak point for OLED
                    displays — is now genuinely excellent. Samsung has also applied a new
                    <strong>anti-reflective coating</strong> that significantly reduces glare compared
                    to the previous generation, which makes a real difference in bright environments.
                    Colour accuracy covers 100% of the DCI-P3 colour space with support for HDR10+.
                </p>

                <h3>Performance</h3>
                <p>
                    Under the hood, the Galaxy S26 series is powered by the <strong>Snapdragon 8 Elite</strong>
                    in global markets, with select regions receiving the in-house <strong>Exynos 2500</strong>.
                    Both chips are built on a 3nm process and deliver a substantial generational performance
                    leap over their predecessors.
                </p>
                <p>
                    In benchmarks, the S26 Ultra scores among the highest of any Android device ever tested.
                    But more importantly, real-world performance is consistently fast — apps open
                    instantaneously, multitasking across multiple heavy applications is smooth, and the
                    device sustains high-performance workloads with minimal thermal throttling thanks to
                    Samsung\'s improved vapour chamber cooling system. Gaming performance is exceptional,
                    with demanding titles like Genshin Impact and Call of Duty Mobile running at maximum
                    settings with no frame drops.
                </p>
                <p>
                    RAM starts at 8GB on the standard S26 and scales to <strong>12GB on the S26+</strong>
                    and <strong>16GB on the S26 Ultra</strong>. Storage options range from 128GB to 1TB,
                    though there is no microSD card slot — a continued omission that will frustrate
                    some users.
                </p>

                <h3>Camera System</h3>
                <p>
                    The camera system is arguably the most significant upgrade in the S26 series. The
                    <strong>S26 Ultra</strong> leads with a <strong>200MP primary sensor</strong> paired
                    with a new 50MP ultrawide, a 10MP 3× telephoto, and a 50MP 10× periscope telephoto
                    — giving you four distinct focal lengths for maximum creative flexibility.
                </p>
                <p>
                    Samsung\'s <strong>ProVisual Engine</strong> and on-device AI processing deliver
                    noticeably improved results in challenging lighting conditions. Night mode photographs
                    show cleaner noise reduction, better shadow detail, and more natural colour rendering
                    than the S25 series. Portrait mode has also been refined, with more accurate edge
                    detection and a more natural bokeh effect.
                </p>
                <p>
                    Video recording on the S26 Ultra now supports <strong>8K at 30fps</strong> with
                    improved optical image stabilisation, as well as 4K at 120fps for high-frame-rate
                    slow-motion footage. The front camera is a 12MP sensor capable of 4K video,
                    making it a strong choice for content creators who rely on selfie-camera video.
                </p>

                <h3>Battery Life & Charging</h3>
                <p>
                    Battery capacities are 4,000mAh on the S26, 4,900mAh on the S26+, and 5,000mAh
                    on the S26 Ultra. With the efficiency gains from the new chipset, all three models
                    comfortably last a full day of heavy use, with the Ultra capable of stretching to
                    a day and a half with moderate usage.
                </p>
                <p>
                    Charging speeds are 25W wired on the standard S26 and <strong>45W wired</strong>
                    on the S26+ and Ultra. Wireless charging is supported at 15W, and 4.5W reverse
                    wireless charging lets you top up Galaxy Buds or a Galaxy Watch directly from the
                    back of the phone. One important note: Samsung does not include a charger in the
                    box, so you will need to supply your own compatible adapter.
                </p>

                <h3>Software & Galaxy AI</h3>
                <p>
                    The Galaxy S26 series ships with <strong>One UI 7</strong> on top of Android 15,
                    and Samsung has committed to <strong>seven years of OS and security updates</strong>
                    — matching Google\'s Pixel promise and making the S26 one of the longest-supported
                    Android phones available. Galaxy AI features are deeply integrated throughout the
                    interface, including Live Translate for real-time call translation, Note Assist for
                    automatic meeting summaries, and Circle to Search powered by Google for instant
                    visual lookups.
                </p>

                <h3>Verdict</h3>
                <p>
                    The Galaxy S26 series represents Samsung\'s most refined and well-rounded flagship
                    lineup to date. Whether you choose the compact S26, the versatile S26+, or the
                    all-conquering S26 Ultra, you are getting a phone that excels in every measurable
                    category — display, performance, camera, and software longevity. For buyers in
                    Nepal looking for the best Android flagship money can buy, the S26 Ultra in
                    particular is almost impossible to beat.
                </p>
            ',

            // ╔══════════════════════════════════════════════════════════════╗
            // ║  Apple MacBook Air M5                                       ║
            // ╚══════════════════════════════════════════════════════════════╝
            'macbook_m5' => '
                <p>
                    The <strong>MacBook Air</strong> has been Apple\'s best-selling laptop for years, and
                    for good reason — it has always offered the most compelling combination of performance,
                    battery life, portability, and value in the MacBook lineup. The <strong>M5 generation</strong>
                    does not reinvent the formula, but it refines it in every meaningful way. The new M5
                    chip, built on TSMC\'s second-generation 3nm process, delivers a substantial performance
                    leap while maintaining the fanless, silent design that MacBook Air users have come to
                    love.
                </p>

                <h3>Design & Build</h3>
                <p>
                    Apple has not changed the MacBook Air\'s physical design for the M5 generation —
                    and that is entirely the right call. The current design, introduced with the M2,
                    is still one of the most elegant laptop designs on the market. The flat-sided,
                    single-piece aluminium unibody chassis is rigid, premium, and exceptionally thin
                    at just 11.3mm. The M5 MacBook Air comes in four colours: Midnight, Starlight,
                    Space Grey, and Sky Blue — the latter being a new addition for this generation.
                </p>
                <p>
                    The 1080p FaceTime HD camera has been retained from the M3 model, which is adequate
                    for video calls but not a standout feature. The MagSafe 3 charging port returns
                    alongside two Thunderbolt 4 ports on the left side and a 3.5mm headphone jack on
                    the right. Notably, both Thunderbolt ports can be used for charging, giving you
                    flexibility in how you connect to power.
                </p>

                <h3>The M5 Chip — Performance Deep Dive</h3>
                <p>
                    The Apple M5 chip is the heart of this machine and the reason to upgrade. Built on
                    TSMC\'s N3E 3nm process, the M5 features a <strong>10-core CPU</strong> (4 performance
                    cores + 6 efficiency cores), a <strong>10-core GPU</strong>, and a <strong>16-core
                    Neural Engine</strong>. Compared to the M3, Apple claims approximately
                    <strong>30% faster CPU performance</strong> and <strong>40% faster GPU performance</strong>.
                </p>
                <p>
                    In practice, these gains translate to genuinely transformative performance improvements
                    for creative workflows. Exporting a 10-minute 4K video timeline in Final Cut Pro
                    completes in under two minutes. Compiling large Xcode projects is noticeably faster.
                    Running multiple virtual machines simultaneously — something that would have required
                    a MacBook Pro just a generation ago — is handled without breaking a sweat.
                </p>
                <p>
                    The M5\'s Neural Engine processes machine learning tasks at up to 38 TOPS
                    (tera-operations per second), enabling on-device Apple Intelligence features to
                    run smoothly without requiring cloud processing. This means faster Siri responses,
                    real-time writing suggestions, intelligent photo editing, and Clean Up tool in
                    Photos — all running locally and privately on your device.
                </p>

                <h3>Memory & Storage</h3>
                <p>
                    The base configuration now starts with <strong>16GB of unified memory</strong> — a
                    welcome increase from the 8GB base that Apple only recently retired. This change
                    alone makes the base MacBook Air M5 significantly more future-proof for demanding
                    workflows. Memory can be configured up to <strong>32GB</strong> at purchase time,
                    though it cannot be upgraded later due to the unified memory architecture.
                </p>
                <p>
                    Storage starts at 256GB SSD and scales to 2TB. The SSD speeds on M5 MacBooks are
                    among the fastest available in any laptop, with sequential read speeds exceeding
                    7GB/s on higher-tier configurations. For most users, 512GB strikes the best balance
                    between capacity and cost.
                </p>

                <h3>Display</h3>
                <p>
                    The MacBook Air M5 uses the same <strong>13.6-inch Liquid Retina display</strong>
                    as its predecessors, with a 2560×1664 resolution (224 PPI), 500 nits of brightness,
                    True Tone, and P3 wide colour support. The display is genuinely beautiful —
                    colours are rich and accurate, text is razor-sharp, and the 60Hz refresh rate is
                    smooth for everyday tasks.
                </p>
                <p>
                    The display\'s one notable omission is ProMotion (120Hz adaptive refresh rate),
                    which remains exclusive to the MacBook Pro lineup. For content consumption and
                    productivity work, 60Hz is perfectly adequate. However, if you do a lot of scrolling
                    or are sensitive to display smoothness, the Pro\'s 120Hz display is noticeably
                    more fluid. The M5 MacBook Air also now supports <strong>two external displays
                    simultaneously</strong> when the lid is closed, overcoming a limitation of the
                    M2 generation.
                </p>

                <h3>Battery Life</h3>
                <p>
                    Apple claims up to <strong>18 hours of battery life</strong> for the MacBook Air M5,
                    and real-world testing confirms this is not marketing hyperbole. In mixed daily use
                    — web browsing, writing, video calls, light photo editing — you can expect
                    15 to 17 hours before needing to reach for the charger. Even under sustained CPU
                    load, the battery lasts well over 10 hours, which is remarkable for a fanless design.
                </p>
                <p>
                    The MagSafe charger supports fast charging, getting the battery from zero to 50%
                    in approximately 30 minutes with the 70W adapter. The included 35W dual USB-C
                    adapter in higher configurations lets you charge the MacBook and an iPhone
                    simultaneously from a single wall outlet.
                </p>

                <h3>Audio & Speakers</h3>
                <p>
                    The four-speaker sound system with Spatial Audio support is excellent for a laptop
                    of this size — producing notably full, balanced sound at high volumes without
                    distortion. The three-microphone array with directional beamforming picks up your
                    voice clearly on calls while suppressing background noise effectively. For a laptop
                    used primarily for video calls and content consumption, the audio package is
                    best-in-class.
                </p>

                <h3>Who Should Buy the MacBook Air M5?</h3>
                <p>
                    The MacBook Air M5 is the right laptop for the vast majority of users — students,
                    professionals, content creators, and everyday users alike. If your work involves
                    photo editing, video editing up to 4K, software development, document creation,
                    or general productivity, the M5 MacBook Air handles all of it effortlessly while
                    offering all-day battery life in a lightweight, silent package.
                </p>
                <p>
                    The only users who should look beyond the Air are those who need sustained
                    performance under heavy load (the fanless design will throttle under extended
                    CPU/GPU stress), professionals requiring a ProMotion 120Hz display, or those
                    needing more than 32GB of unified memory for particularly demanding workflows
                    like machine learning, 3D rendering, or very large video projects.
                </p>

                <h3>Verdict</h3>
                <p>
                    The MacBook Air M5 is, once again, the best laptop for most people on the planet.
                    The M5 chip is extraordinarily capable, battery life is class-leading, the build
                    quality is exemplary, and the 16GB base memory finally makes the entry-level
                    configuration genuinely recommended without hesitation. If you are in the market
                    for a new laptop and you live in the Apple ecosystem, the MacBook Air M5 should
                    be your first and last stop.
                </p>
            ',

            // ╔══════════════════════════════════════════════════════════════╗
            // ║  Samsung Galaxy Z Fold 6                                    ║
            // ╚══════════════════════════════════════════════════════════════╝
            'galaxy_z_fold6' => '
                <p>
                    Foldable smartphones have moved from novelty to genuine productivity tools over the
                    past few years, and the <strong>Samsung Galaxy Z Fold 6</strong> is the clearest
                    evidence yet that this form factor has fully matured. It is Samsung\'s thinnest,
                    lightest, and most refined foldable to date — and with the Snapdragon 8 Gen 3
                    inside and Galaxy AI deeply integrated, it makes a compelling argument for being
                    the most capable Android smartphone you can buy.
                </p>

                <h3>Design & Build Quality</h3>
                <p>
                    The Z Fold 6 marks a significant design evolution. Samsung has made the device
                    both thinner and lighter than the Fold 5 — it weighs <strong>239g</strong> and
                    folds to just 12.1mm thick, compared to 13.4mm on its predecessor. When unfolded,
                    it is a slim 5.6mm, making it genuinely pocketable in a way that early foldables
                    simply were not.
                </p>
                <p>
                    The frame is constructed from <strong>Armour Aluminium</strong>, which Samsung
                    claims is 10% stronger than standard aerospace aluminium. The hinge mechanism —
                    always the most scrutinised part of any foldable — has been refined once more.
                    It feels solid and precise, with no wobble at any angle, and it holds its position
                    reliably in Flex Mode (partially folded). Samsung rates the hinge for over
                    <strong>200,000 fold cycles</strong>, which equates to more than 100 folds per
                    day for five years.
                </p>
                <p>
                    The inner display crease — long the most visible limitation of folding displays —
                    has been reduced to the point where it is barely perceptible during normal use.
                    You can feel it under your fingertip if you look for it, but it simply does not
                    intrude on the viewing experience. The device carries an <strong>IPX8 rating</strong>
                    for water resistance.
                </p>

                <h3>Displays</h3>
                <p>
                    The Z Fold 6 features two displays. The <strong>cover screen</strong> is a
                    6.3-inch Dynamic AMOLED 2X panel (968×2376) with a 120Hz refresh rate — wider
                    than previous Fold cover screens, making it far more comfortable to use as a
                    conventional phone when the device is closed. You no longer feel like you are
                    typing on an overly narrow sliver of glass.
                </p>
                <p>
                    The <strong>inner display</strong> unfolds to a 7.6-inch Dynamic AMOLED 2X
                    panel (1856×2160) with a 120Hz refresh rate and up to 2,600 nits of peak
                    brightness. The near-square aspect ratio of the inner screen makes it feel
                    genuinely tablet-like — ideal for reading, browsing, watching video, or running
                    multiple apps side by side. Colours are vivid and accurate, and the brightness
                    is more than sufficient for outdoor use.
                </p>

                <h3>Performance</h3>
                <p>
                    The Snapdragon 8 Gen 3 paired with <strong>12GB of RAM</strong> ensures the
                    Z Fold 6 is as fast as any Android phone available. Multitasking across three
                    simultaneous apps on the inner display is completely smooth. Heavy games run at
                    maximum settings. App switching is instantaneous. The performance headroom here
                    feels like it will remain relevant for several years of software updates.
                </p>

                <h3>Productivity & Multitasking</h3>
                <p>
                    The Z Fold 6\'s killer feature has always been its multitasking capability, and
                    One UI 6.1 makes this better than ever. The inner display supports up to
                    <strong>three apps simultaneously</strong> in split-screen view, and Samsung\'s
                    taskbar — similar to a desktop dock — is always accessible at the bottom of the
                    screen for quick app switching. Drag-and-drop between apps works reliably for
                    text, images, and files.
                </p>
                <p>
                    Galaxy AI adds genuinely useful productivity features, including <strong>Note
                    Assist</strong> for automatic meeting note summarisation, <strong>Transcript
                    Assist</strong> for recording and transcribing conversations, and
                    <strong>Live Translate</strong> for real-time call translation between languages.
                    The S Pen (sold separately as the S Pen Fold Edition) transforms the inner display
                    into a digital notebook, with Samsung Notes offering full handwriting recognition
                    and conversion to text.
                </p>

                <h3>Camera System</h3>
                <p>
                    The Z Fold 6 uses a triple-camera system on the rear: a <strong>50MP main sensor</strong>
                    with OIS, a 12MP ultrawide, and a 10MP 3× telephoto. This is not the Ultra-level
                    camera system found on the S26 Ultra, but it is a capable setup that performs
                    well in a wide range of conditions. The inner cover camera (under-display) has
                    improved in quality, though it remains noticeably softer than the rear cameras
                    and the cover screen selfie camera — which is a 10MP sensor.
                </p>

                <h3>Battery & Charging</h3>
                <p>
                    The 4,400mAh battery supports <strong>25W wired charging</strong> and <strong>15W
                    wireless charging</strong>. Battery life is good for a foldable, typically lasting
                    a full day with heavy use of both displays. It is not the marathon battery life
                    of the S26 Ultra or MacBook Air, but for a device of this form factor and display
                    size, the endurance is respectable. Fast charging takes the battery from zero to
                    full in approximately 65 minutes.
                </p>

                <h3>Verdict</h3>
                <p>
                    The Samsung Galaxy Z Fold 6 is the most accomplished foldable smartphone ever
                    made. It is thinner, lighter, and more capable than any previous Fold, and
                    Galaxy AI transforms the multitasking experience in ways that genuinely improve
                    daily productivity. It remains expensive and the camera system does not match
                    the S26 Ultra, but for buyers who want a device that is simultaneously a
                    powerful phone and a capable tablet, the Z Fold 6 has no equal.
                </p>
            ',

            // ╔══════════════════════════════════════════════════════════════╗
            // ║  Apple iPhone 17e                                           ║
            // ╚══════════════════════════════════════════════════════════════╝
            'iphone_17e' => '
                <p>
                    Apple\'s \'e\' suffix has always signalled value, and the <strong>iPhone 17e</strong>
                    continues that tradition — but with a significant twist. Unlike earlier \'e\'
                    models that were seen as budget compromises, the iPhone 17e is powered by the
                    same <strong>A18 chip</strong> found in the standard iPhone 17, bringing the
                    full suite of <strong>Apple Intelligence</strong> features to a price point
                    that is considerably more accessible than the main lineup. It is the most
                    capable affordable iPhone Apple has ever made.
                </p>

                <h3>Design & Build</h3>
                <p>
                    The iPhone 17e retains the flat-edge aluminium frame design that Apple introduced
                    with the iPhone 12, which has aged exceptionally well. At 138.7mm tall and 67.3mm
                    wide, it is one of the most comfortable iPhones to use one-handed — noticeably
                    more compact than the standard iPhone 17. The device is available in five colours:
                    Black, White, Pink, Sky Blue, and Warm Sand — the latter two being new additions
                    for this generation.
                </p>
                <p>
                    Build quality is excellent. The front is protected by <strong>Ceramic Shield</strong>
                    glass (Apple\'s toughest front glass), and the back uses the same Ceramic Shield
                    material — a step up from previous \'e\' models that used standard glass. The
                    device is rated <strong>IP68</strong> for water resistance (6 metres for 30 minutes),
                    which is the same rating as the full iPhone 17 and a notable upgrade for this
                    price tier.
                </p>

                <h3>Display</h3>
                <p>
                    The iPhone 17e features a <strong>6.1-inch Super Retina XDR OLED display</strong>
                    with a 2556×1179 resolution (460 PPI) and a peak brightness of 2,000 nits in
                    HDR mode. The display is sharp, vibrant, and handles direct sunlight confidently.
                    True Tone automatically adjusts the colour temperature to match ambient lighting,
                    and the wide P3 colour gamut makes photos and videos look richly saturated
                    without appearing oversaturated.
                </p>
                <p>
                    The iPhone 17e runs at a standard 60Hz refresh rate, which is one of the key
                    differences between this model and the iPhone 17 and 17 Pro, both of which offer
                    ProMotion (up to 120Hz). For most users — particularly those coming from older
                    iPhones or Android phones without high refresh rate displays — 60Hz is perfectly
                    smooth. However, if you are upgrading from a ProMotion device, you may notice
                    the difference in scrolling fluidity. The display also now supports
                    <strong>Always-On Display</strong> functionality, showing time, date, and
                    notification previews when the screen is locked — a welcome addition that
                    was previously exclusive to Pro models.
                </p>

                <h3>Performance — A18 Chip</h3>
                <p>
                    The decision to equip the iPhone 17e with the <strong>A18 chip</strong> is the
                    single most important thing about this phone. The A18 — a 3nm chip with a 6-core
                    CPU, 5-core GPU, and 16-core Neural Engine — is not a cut-down or binned version
                    of a more powerful chip. It is the same processor architecture that powers the
                    standard iPhone 17, delivering performance that still outpaces virtually every
                    Android phone in single-core tasks.
                </p>
                <p>
                    The 16-core Neural Engine processes <strong>Apple Intelligence</strong> tasks
                    entirely on-device, which means features like Writing Tools (rewriting and
                    summarising text), Image Playground (AI-generated images), Clean Up in Photos
                    (object removal), and the enhanced Siri with contextual awareness all run
                    locally and privately — no data is sent to Apple\'s servers for these features.
                    This is a meaningful privacy advantage over cloud-dependent AI implementations
                    on competing platforms.
                </p>

                <h3>Camera System</h3>
                <p>
                    The iPhone 17e sports a single <strong>48MP main camera</strong> with a f/1.6
                    aperture and optical image stabilisation (OIS). Apple has moved away from the
                    12MP sensor that previous \'e\' and standard models used, and the jump to 48MP
                    is significant — it enables Apple\'s Photonic Engine to produce noticeably
                    more detailed images, and it supports <strong>2× optical-quality zoom</strong>
                    via sensor cropping.
                </p>
                <p>
                    Low-light photography has also taken a meaningful step forward. The wider f/1.6
                    aperture admits more light than previous sensors, and Apple\'s computational
                    photography pipeline — refined over years — produces clean, natural-looking
                    night mode shots. Video recording supports <strong>4K at 60fps</strong> with
                    Cinematic mode at 4K 30fps, and Action Mode provides excellent stabilisation
                    for handheld shooting. The <strong>12MP TrueDepth front camera</strong> supports
                    4K video and produces accurate Portrait mode shots with reliable face detection.
                </p>

                <h3>MagSafe & Charging</h3>
                <p>
                    The iPhone 17e fully supports the <strong>MagSafe ecosystem</strong>, including
                    15W MagSafe wireless charging, MagSafe wallets, cases, and car mounts. This
                    brings it in line with the full iPhone lineup and opens up a wide range of
                    accessories. Wired charging via USB-C supports up to 20W with a compatible
                    adapter (not included in the box). Going from zero to 50% takes approximately
                    30 minutes with fast charging — a figure that is competitive but not class-leading.
                </p>

                <h3>Battery Life</h3>
                <p>
                    Apple rates the iPhone 17e for up to <strong>18 hours of video playback</strong>.
                    In mixed daily use — social media, messaging, some video streaming, maps, and
                    calls — expect around 14 to 16 hours before needing to charge. This is a
                    significant improvement over the iPhone SE (3rd generation) it effectively
                    replaces, and it comfortably outpaces most competing phones at this price tier.
                </p>

                <h3>Software & Longevity</h3>
                <p>
                    The iPhone 17e ships with <strong>iOS 18</strong> and will receive
                    <strong>at least five years of OS updates</strong>, with Apple historically
                    supporting iPhone models for six to seven years. This longevity is one of
                    the strongest arguments for buying an iPhone at any price — the device you
                    buy today will continue receiving full feature updates well into the next
                    decade, protecting your investment significantly better than most Android
                    alternatives at this price point.
                </p>

                <h3>Verdict</h3>
                <p>
                    The iPhone 17e is the best iPhone Apple has ever made at an accessible price
                    point. By including the A18 chip, a 48MP camera, Always-On Display, IP68 water
                    resistance, MagSafe, and the full Apple Intelligence feature set, Apple has
                    eliminated most of the meaningful compromises that defined previous \'e\' models.
                    If you want an iPhone experience without paying for a flagship and you are
                    comfortable with a 60Hz display and a single rear camera, the iPhone 17e
                    is an exceptional choice.
                </p>
            ',

            // ╔══════════════════════════════════════════════════════════════╗
            // ║  Apple MacBook Neo (Rumour / Editor\'s Take)                 ║
            // ╚══════════════════════════════════════════════════════════════╝
            'macbook_neo' => '
                <p>
                    Apple\'s MacBook lineup has been clearly defined for years: the Air for portability
                    and everyday use, the Pro for sustained performance and advanced display technology.
                    But persistent rumours from reliable supply chain sources suggest Apple is preparing
                    a third category — an unnamed MacBook that sits firmly between the two. The tech
                    press has taken to calling it the <strong>MacBook Neo</strong>, and if the leaks
                    are accurate, it could be the most interesting new Mac in years.
                </p>

                <h3>What Is the MacBook Neo?</h3>
                <p>
                    To be clear upfront: the "MacBook Neo" is <strong>not an official Apple product
                    name</strong>. Apple has not confirmed this device exists. The name is an
                    informal label used by analysts, leakers, and technology journalists to describe
                    a rumoured MacBook model that would fill the gap between the MacBook Air M5
                    and the entry-level MacBook Pro 14-inch.
                </p>
                <p>
                    The concept is compelling: a MacBook with the Air\'s thin, lightweight,
                    fanless-inspired design, but equipped with a premium OLED display with ProMotion
                    and M5 Pro internals — features currently exclusive to the heavier, more expensive
                    MacBook Pro. For professionals who want the best display available in a lighter
                    chassis without paying for the full Pro package, this would be a significant
                    addition to the lineup.
                </p>

                <h3>Display — OLED ProMotion</h3>
                <p>
                    The most exciting rumoured specification is an <strong>OLED display with
                    ProMotion (120Hz)</strong>. Apple has already brought OLED to the iPad Pro and
                    iPhone Pro lineup, and supply chain reports from analysts at Ming-Chi Kuo and
                    Ross Young suggest Apple has been developing OLED panels for a MacBook in the
                    13 to 14-inch range.
                </p>
                <p>
                    OLED would represent a dramatic upgrade over the Liquid Retina IPS panels
                    currently used in the MacBook Air. The key advantages include <strong>perfect
                    blacks</strong> (each pixel turns off completely), <strong>infinite contrast
                    ratio</strong> for HDR content, <strong>more vivid colour saturation</strong>,
                    and <strong>faster pixel response times</strong>. Combined with ProMotion\'s
                    120Hz adaptive refresh rate, the display on a MacBook Neo would be
                    significantly more impressive than anything currently available in Apple\'s
                    consumer MacBook lineup.
                </p>
                <p>
                    The primary concern with OLED on a MacBook is burn-in risk from static UI
                    elements — the menu bar, dock, and status bar are always in the same position.
                    Apple has already addressed this on the iPad Pro OLED with its tandem OLED
                    design (two OLED stacked together), which reduces brightness per layer and
                    significantly mitigates burn-in risk. A similar approach on the MacBook Neo
                    seems likely.
                </p>

                <h3>Chip — M5 or M5 Pro?</h3>
                <p>
                    The processing configuration of the MacBook Neo is one of the more debated
                    aspects of the rumour. Some sources suggest it would use the standard
                    <strong>M5 chip</strong> — the same as the MacBook Air M5 — paired with the
                    superior display as the primary differentiator. Others point to the possibility
                    of an <strong>M5 Pro chip</strong> variant, which would give it the sustained
                    performance advantage of active cooling without necessarily including a fan.
                </p>
                <p>
                    If Apple opts for the M5 Pro, the MacBook Neo would have access to significantly
                    more GPU cores (up to 20 vs 10 on the M5), a larger Neural Engine, and support
                    for up to 64GB of unified memory — making it genuinely capable for 3D rendering,
                    larger machine learning models, and complex video production work that pushes
                    the standard M5 to its limits.
                </p>

                <h3>Form Factor & Design</h3>
                <p>
                    Leaks suggest the MacBook Neo would closely follow the MacBook Air\'s design
                    language — thin, light, and without the pronounced taper of older MacBook models.
                    At the same time, it is expected to be slightly thicker than the Air to accommodate
                    the OLED display assembly and potentially a small active cooling system if the
                    M5 Pro chip is included.
                </p>
                <p>
                    Weight estimates place it between the MacBook Air (1.24kg for 13-inch) and the
                    MacBook Pro 14-inch (1.55kg) — likely in the 1.35 to 1.45kg range. This would
                    make it meaningfully lighter than the MacBook Pro while still being a step
                    heavier than the Air, which is a reasonable trade-off for the display upgrade.
                </p>

                <h3>Pricing Expectations</h3>
                <p>
                    If positioned between the MacBook Air and MacBook Pro, the MacBook Neo would
                    likely start in the range of NPR 185,000 to 215,000 in Nepal, sitting above
                    the MacBook Air M5\'s entry price but below the MacBook Pro 14-inch base
                    configuration. The OLED display and potential M5 Pro chip would justify a
                    meaningful premium over the Air.
                </p>

                <h3>Launch Timeline</h3>
                <p>
                    Analyst reports from late 2024 and early 2025 suggest a potential announcement
                    window in <strong>late 2025 or early 2026</strong>. Apple\'s Mac product cycles
                    have been relatively predictable since the transition to Apple Silicon, and a
                    new category announcement at WWDC 2025 or a special Mac event in the autumn
                    of 2025 would align with typical Apple release patterns. That said, Apple has
                    not confirmed any of this, and product plans can — and sometimes do — change.
                </p>

                <h3>Editor\'s Take</h3>
                <p>
                    If the MacBook Neo is real and launches close to the specifications described
                    in current leaks, it would immediately become the most compelling MacBook in
                    the lineup for a large category of professional users. An OLED ProMotion display
                    in a chassis close to the MacBook Air\'s weight would address the one area
                    where Apple\'s consumer MacBook has fallen behind — display technology — without
                    forcing buyers to pay for the full MacBook Pro package.
                </p>
                <p>
                    We are cautiously optimistic. Apple has a track record of executing these kinds
                    of product category insertions well — the iPhone SE and iPad Air are both
                    excellent examples of Apple finding a sweet spot between two existing tiers.
                    A MacBook Neo done right could do the same. We will be watching closely.
                </p>
            ',
        ];


        // ══════════════════════════════════════════════════════════════════════
        //  FAQ SETS
        //  Q&A pairs for each article. Referenced by 'faq_key'.
        // ══════════════════════════════════════════════════════════════════════

        $faqSets = [

            // ── Dahua LM27 U401A ──────────────────────────────────────────────
            'dahua' => [
                [
                    'question' => 'What is the resolution of the Dahua LM27 U401A?',
                    'answer'   => 'The Dahua LM27 U401A features a 27-inch 4K UHD (3840×2160) IPS display with a 60Hz refresh rate. The pixel density of approximately 163 PPI ensures razor-sharp text and images, making it suitable for detailed photo and video editing work.',
                ],
                [
                    'question' => 'Does it support USB-C charging for laptops?',
                    'answer'   => 'Yes. The monitor includes a USB-C port with 65W Power Delivery, which means you can connect a compatible laptop — such as a MacBook Air or Dell XPS — using a single USB-C cable that handles both display output and laptop charging simultaneously. This significantly reduces desk cable clutter.',
                ],
                [
                    'question' => 'Is the Dahua LM27 U401A available in Nepal?',
                    'answer'   => 'Yes, Dahua Technology has officially launched the LM27 U401A in Nepal through authorised distributors. It is available at selected tech retailers in Kathmandu and other major cities. It is recommended to check with authorised Dahua dealers for the most current pricing.',
                ],
                [
                    'question' => 'What colour gamut does it cover, and is it good for colour-critical work?',
                    'answer'   => 'The LM27 U401A covers 95% of the DCI-P3 colour space and 99% of sRGB, with factory Delta E<2 calibration. This means colour accuracy is verified before the monitor leaves the factory — a standard typically found on professional monitors costing significantly more. It is well-suited for photo editing, video colour grading, and graphic design.',
                ],
                [
                    'question' => 'Does the monitor support VESA mounting?',
                    'answer'   => 'Yes, the Dahua LM27 U401A supports standard VESA 100×100mm mounting, allowing you to attach it to a third-party monitor arm or wall mount for greater positioning flexibility. The included stand supports tilt adjustment but does not offer height adjustment or portrait rotation.',
                ],
            ],

            // ── Samsung Galaxy S26 Series ─────────────────────────────────────
            'samsung_s26' => [
                [
                    'question' => 'When will the Samsung Galaxy S26 series launch in Nepal?',
                    'answer'   => 'Samsung typically launches its flagship S-series in Nepal within two to three months of the global launch. Based on historical release patterns, the Galaxy S26 series is expected to be available through Samsung Nepal and authorised retailers shortly after the global announcement. It is advisable to follow Samsung Nepal\'s official channels for confirmed pricing and availability.',
                ],
                [
                    'question' => 'What processor does the Samsung Galaxy S26 series use?',
                    'answer'   => 'The Galaxy S26 series uses the Snapdragon 8 Elite chipset in most global markets, including Nepal. This chip is built on a 3nm process and delivers top-tier performance for gaming, multitasking, AI processing, and productivity. Select markets may receive the Exynos 2500 variant instead.',
                ],
                [
                    'question' => 'Does the Galaxy S26 Ultra still include an S Pen?',
                    'answer'   => 'Yes, the Galaxy S26 Ultra includes a built-in S Pen slot and stylus — a feature exclusive to the Ultra model within the S26 lineup. The S26 Ultra\'s S Pen features improved latency and enhanced pressure sensitivity compared to previous generations, making it well-suited for note-taking, sketching, and annotation.',
                ],
                [
                    'question' => 'How is the battery life on the Galaxy S26 series?',
                    'answer'   => 'Battery capacities are 4,000mAh on the standard S26, 4,900mAh on the S26+, and 5,000mAh on the S26 Ultra. Thanks to the efficiency improvements of the Snapdragon 8 Elite, all three models deliver full-day battery life under typical use. The S26 Ultra can comfortably reach a day and a half with moderate usage. Charging speeds are 25W on the S26 and 45W on the S26+ and Ultra.',
                ],
                [
                    'question' => 'How many years of software updates will the Galaxy S26 receive?',
                    'answer'   => 'Samsung has committed to seven years of OS updates and security patches for the Galaxy S26 series — the same commitment offered by Google on Pixel phones. This means the device purchased today will receive Android OS updates and security fixes well into 2032, making it one of the longest-supported Android phones available.',
                ],
            ],

            // ── MacBook Air M5 ────────────────────────────────────────────────
            'macbook_m5' => [
                [
                    'question' => 'What chip does the MacBook Air M5 use, and how much faster is it than M3?',
                    'answer'   => 'The MacBook Air M5 uses Apple\'s M5 chip, built on TSMC\'s second-generation 3nm process. It features a 10-core CPU, 10-core GPU, and 16-core Neural Engine. Apple claims approximately 30% faster CPU performance and 40% faster GPU performance compared to the M3 generation, making it a meaningful upgrade for creative professionals and power users.',
                ],
                [
                    'question' => 'Does the MacBook Air M5 support multiple external displays?',
                    'answer'   => 'Yes. The M5 MacBook Air supports two external displays simultaneously when the laptop lid is closed (clamshell mode), or one external display when the lid is open. This is an improvement over the M2 MacBook Air, which only supported one external display. Both Thunderbolt 4 ports and HDMI (via adapter) can be used for display output.',
                ],
                [
                    'question' => 'How much RAM does the MacBook Air M5 come with, and can it be upgraded later?',
                    'answer'   => 'The base MacBook Air M5 starts with 16GB of unified memory — an upgrade from the 8GB base that Apple recently retired. It can be configured to 24GB or 32GB at the time of purchase. However, Apple Silicon\'s unified memory architecture means the RAM is soldered directly to the chip and cannot be upgraded after purchase, so it is important to configure the memory you need when ordering.',
                ],
                [
                    'question' => 'Is the MacBook Air M5 good for video editing and creative work?',
                    'answer'   => 'Absolutely. The M5 GPU handles 4K and even 8K video timelines in Final Cut Pro and Adobe Premiere with ease. The 16-core Neural Engine accelerates AI-powered features in creative applications. For most freelancers, content creators, photographers, and designers, the MacBook Air M5 provides more performance than they will ever need, in a silent, fanless chassis that runs cool even under moderate sustained load.',
                ],
                [
                    'question' => 'What is the battery life of the MacBook Air M5 in real-world use?',
                    'answer'   => 'Apple rates the MacBook Air M5 for up to 18 hours of battery life. In real-world mixed use — web browsing, writing, video calls, and light creative work — most users report 15 to 17 hours before needing to charge. Even under heavier sustained CPU workloads, the battery typically lasts well over 10 hours, making it one of the longest-lasting laptops available.',
                ],
            ],

            // ── Galaxy Z Fold 6 ───────────────────────────────────────────────
            'galaxy_z_fold6' => [
                [
                    'question' => 'Is the Galaxy Z Fold 6 waterproof?',
                    'answer'   => 'Yes, the Galaxy Z Fold 6 carries an IPX8 water resistance rating, which means it can survive submersion in up to 1.5 metres of fresh water for up to 30 minutes. Note that the IPX rating does not cover dust resistance (it lacks an \'D\' rating), so the device should be kept away from dusty environments where possible.',
                ],
                [
                    'question' => 'Does the Galaxy Z Fold 6 work with the S Pen?',
                    'answer'   => 'Yes, the Z Fold 6 is compatible with the S Pen Fold Edition, which is sold separately. Unlike the S26 Ultra, the Z Fold 6 does not have a built-in S Pen slot, so you will need to use a compatible case that includes a stylus holder, or carry the S Pen separately. The large inner 7.6-inch display makes S Pen note-taking and sketching a genuinely excellent experience.',
                ],
                [
                    'question' => 'How durable is the folding hinge over time?',
                    'answer'   => 'Samsung rates the Z Fold 6 hinge for over 200,000 fold cycles — equivalent to folding and unfolding the phone more than 100 times per day for five years. Independent durability testing has consistently confirmed that Samsung\'s hinge mechanism is robust, and the Armour Aluminium frame adds structural rigidity that previous foldable materials lacked.',
                ],
                [
                    'question' => 'What is the price of the Galaxy Z Fold 6 in Nepal?',
                    'answer'   => 'Pricing in Nepal varies by retailer, storage configuration, and applicable import duties. It is recommended to check with authorised Samsung dealers or Samsung Nepal\'s official channels for the most current and accurate pricing. As a flagship foldable, the Z Fold 6 is priced at a significant premium over conventional flagship phones.',
                ],
            ],

            // ── iPhone 17e ────────────────────────────────────────────────────
            'iphone_17e' => [
                [
                    'question' => 'Does the iPhone 17e support Apple Intelligence?',
                    'answer'   => 'Yes. The iPhone 17e is powered by the A18 chip, which includes a 16-core Neural Engine capable of running all Apple Intelligence features entirely on-device. This includes Writing Tools for text rewriting and summarisation, Image Playground for AI image generation, Clean Up in Photos for object removal, and the contextually aware Siri with screen awareness. All of these features process data locally on your device without sending information to Apple\'s servers.',
                ],
                [
                    'question' => 'What is the camera specification on the iPhone 17e?',
                    'answer'   => 'The iPhone 17e features a 48MP main camera with a f/1.6 aperture and optical image stabilisation (OIS), enabling 2× optical-quality zoom via sensor cropping. It supports 4K video at up to 60fps, Cinematic mode at 4K 30fps, and Action Mode for stabilised handheld video. The front camera is a 12MP TrueDepth sensor that supports Face ID, Portrait mode, and 4K video recording.',
                ],
                [
                    'question' => 'Does the iPhone 17e have MagSafe?',
                    'answer'   => 'Yes, the iPhone 17e fully supports MagSafe, including 15W MagSafe wireless charging and the entire ecosystem of MagSafe accessories — wallets, cases, car mounts, and chargers. It also supports standard Qi wireless charging at up to 7.5W. Wired charging uses USB-C at up to 20W with a compatible fast charger.',
                ],
                [
                    'question' => 'How does the iPhone 17e compare to the standard iPhone 17?',
                    'answer'   => 'The iPhone 17e and iPhone 17 share the same A18 chip and Apple Intelligence capabilities. The key differences are: the iPhone 17 has a 48MP camera with a more advanced camera system and a telephoto lens option, a ProMotion 120Hz display (vs 60Hz on the 17e), a slightly larger and newer display design with the Dynamic Island, and higher starting storage. The iPhone 17e is smaller, lighter, more affordable, and still exceptionally capable for the vast majority of users.',
                ],
                [
                    'question' => 'How long will the iPhone 17e receive software updates?',
                    'answer'   => 'Apple has historically supported iPhone models for six to seven years with full iOS updates, and the iPhone 17e will follow the same pattern. As a device launching with iOS 18, you can reasonably expect software support through iOS 24 or 25, likely making the device relevant and secure well into 2031 or 2032. This long-term support is one of the strongest arguments for choosing iPhone at any price point.',
                ],
            ],

            // ── MacBook Neo ───────────────────────────────────────────────────
            'macbook_neo' => [
                [
                    'question' => 'Is the MacBook Neo an official Apple product?',
                    'answer'   => 'No. The "MacBook Neo" is an unofficial name used by technology analysts and journalists to describe a rumoured MacBook model that Apple has not officially confirmed. Apple never uses the "Neo" branding. All specifications and details discussed are based on supply chain leaks and analyst reports, and should be treated as unconfirmed until Apple makes an official announcement.',
                ],
                [
                    'question' => 'What would make the MacBook Neo different from the MacBook Air and MacBook Pro?',
                    'answer'   => 'The MacBook Neo is rumoured to sit between the Air and Pro by offering the MacBook Air\'s thin and lightweight form factor combined with an OLED ProMotion display — a feature currently exclusive to the MacBook Pro. This would give buyers who prioritise display quality and portability over sustained performance a compelling option without paying the full MacBook Pro premium.',
                ],
                [
                    'question' => 'Will the MacBook Neo have an OLED display?',
                    'answer'   => 'Supply chain reports from analysts including Ming-Chi Kuo and Ross Young strongly suggest that Apple is actively developing an OLED display for an upcoming MacBook model. The display is expected to use a tandem OLED design — similar to the iPad Pro OLED — which layers two OLED panels to achieve higher brightness while reducing the risk of burn-in from static interface elements like the menu bar and dock.',
                ],
                [
                    'question' => 'When might the MacBook Neo be announced?',
                    'answer'   => 'Analyst reports from early 2025 suggest a potential announcement window in late 2025 or early 2026, possibly at WWDC 2025 or a dedicated Mac event in the autumn. However, Apple product roadmaps can change, and nothing has been officially confirmed. It is recommended to wait for an official Apple announcement before making purchasing decisions based on these rumours.',
                ],
                [
                    'question' => 'Should I wait for the MacBook Neo or buy a MacBook Air M5 now?',
                    'answer'   => 'If you need a laptop today, the MacBook Air M5 is an outstanding choice — it is the best value MacBook available and the M5 chip is powerful enough for virtually any task. If the OLED display and potential M5 Pro internals of the rumoured MacBook Neo are important to your workflow, and you are not in urgent need of a new device, waiting until late 2025 to see if Apple announces something new is a reasonable approach.',
                ],
            ],
        ];


        // ══════════════════════════════════════════════════════════════════════
        //  INSERT ARTICLES
        //  Loop through each article, look up its body and FAQs by key,
        //  then persist to the database.
        // ══════════════════════════════════════════════════════════════════════

        foreach ($articles as $article) {
            Article::create([
                'category'     => $article['category'],
                'brand'        => $article['brand'],
                'brand_color'  => $article['brand_color'],
                'title'        => $article['title'],
                'slug'         => $article['slug'],
                'excerpt'      => $article['excerpt']               ?? null,
                'body'         => $bodies[$article['body_key']]     ?? null,
                'faqs'         => $faqSets[$article['faq_key']]     ?? null,
                'thumbnail'    => $article['thumbnail'],
                'img_color'    => $article['img_color'],
                'is_featured'  => $article['is_featured'],
                'published_at' => $article['date'],
            ]);
        }
    }
}