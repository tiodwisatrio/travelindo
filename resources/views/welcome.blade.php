<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <x-seo-meta :description="$siteSetting->deskripsi" />
    @if ($siteSetting->icon)
        <link rel="icon" type="image/x-icon" href="{{ Storage::url($siteSetting->icon) }}">
    @endif
    @if ($hero?->image_hero)
        <link rel="preload" as="image" href="{{ Storage::url($hero->image_hero) }}" fetchpriority="high">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Non-blocking Google Fonts load — @import inside a <style> tag would be render-blocking --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&display=swap" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Instrument+Serif:ital@0;1&display=swap"></noscript>

    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>
<body>

<main>
<div id="beranda" class="min-h-screen overflow-hidden relative flex flex-col">

    <!-- Navbar -->
    <x-navbar />
    <x-flash-message />

    {{-- Hero Section --}}
    <div id="hero-section" class="flex-1 flex items-center px-6 sm:px-10 lg:px-16 xl:px-20 pt-28 sm:pt-24 lg:pt-16 pb-16">
        <div class="w-full max-w-[100rem] mx-auto grid grid-cols-1 lg:grid-cols-2 gap-14 lg:gap-24 items-center">


            <div class="text-left">
                @if ($hero?->tagline_hero)
                    <p class="hero-fade-up inline-flex items-center gap-3 bg-white shadow-md text-pink-600 text-sm sm:text-base tracking-wide font-bold mb-5 sm:mb-7 px-5 py-3 sm:px-6 sm:py-3.5 rounded-full" style="animation-delay:.05s">
                        {{ $hero->tagline_hero }}
                        <img src="{{ asset('images/koper_icon.svg') }}" alt="" class="w-5 h-5 sm:w-6 sm:h-6 flex-shrink-0">
                    </p>
                @endif

                @if ($hero?->judul_hero)
                    @php
                        $judulHero = $hero->judul_hero;
                        $highlight = 'top destination';
                        $highlightPos = stripos($judulHero, $highlight);
                        $judulParts = null;

                        if ($highlightPos !== false) {
                            [$highlightWord1, $highlightWord2] = explode(' ', $highlight, 2);

                            $judulParts = [
                                'before' => trim(substr($judulHero, 0, $highlightPos)),
                                'word1' => $highlightWord1,
                                'word2' => $highlightWord2,
                                'after' => trim(substr($judulHero, $highlightPos + strlen($highlight))),
                            ];
                        }
                    @endphp

                    <h1 class="text-slate-900 text-5xl sm:text-6xl md:text-7xl lg:text-9xl font-semibold leading-[58px] sm:leading-[80px] md:leading-[80px] lg:leading-[130px] mb-6 sm:mb-10">
                        @if ($judulParts)
                            <span class="hero-line-mask"><span class="hero-line" style="animation-delay:.16s">{{ $judulParts['before'] }} <span class="text-pink-600">{{ $judulParts['word1'] }}</span></span></span>
                            <span class="hero-line-mask"><span class="hero-line" style="animation-delay:.28s"><span class="text-pink-600">{{ $judulParts['word2'] }}</span></span></span>
                            <span class="hero-line-mask"><span class="hero-line" style="animation-delay:.40s">{{ $judulParts['after'] }}</span></span>
                        @else
                            <span class="hero-line-mask"><span class="hero-line" style="animation-delay:.16s">{{ $judulHero }}</span></span>
                        @endif
                    </h1>
                @endif

                @if ($hero?->deskripsi_hero)
                    <p class="hero-fade-up text-slate-600 text-base sm:text-lg md:text-xl leading-relaxed mb-8 sm:mb-12 max-w-xl" style="animation-delay:.56s">
                        {{ $hero->deskripsi_hero }}
                    </p>
                @endif

                @if ($hero?->button_hero)
                    <a href="/destinations" wire:navigate
                       class="hero-fade-up flex sm:inline-flex w-full sm:w-auto items-center justify-center sm:justify-start gap-3 bg-[#5D50C6] hover:bg-[#4A40A0] text-white font-medium text-base sm:text-lg px-6 py-4 sm:px-16 sm:py-5 rounded-full transition-colors duration-200 mt-4 sm:mt-0"
                       style="animation-delay:.68s">
                        {{ $hero->button_hero }}
                    </a>
                @endif
            </div>

            <div id="hero-visual" class="relative w-full max-w-xs sm:max-w-sm lg:max-w-none mx-auto lg:mx-0 aspect-square lg:aspect-[4/5]">
              <div id="hero-parallax" class="relative w-full h-full">
                <div class="hero-pop-in absolute inset-0 rounded-[2.5rem] overflow-hidden" style="animation-delay:.15s">
                    @if ($hero?->image_hero)
                        <img src="{{ Storage::url($hero->image_hero) }}" alt="{{ $hero->judul_hero }}" class="w-full h-full object-contain" fetchpriority="high" decoding="async">
                    @else
                        <div class="w-full h-full bg-slate-900"></div>
                    @endif
                </div>

                @if ($hero?->stat1_hero)
                    @php
                        $stat1Number = null;
                        $stat1Label = null;

                        if (preg_match('/^([\d.,]+%?\+?)\s*(.*)$/', trim($hero->stat1_hero), $stat1Match)) {
                            $stat1Number = $stat1Match[1];
                            $stat1Label = trim($stat1Match[2]);
                        }
                    @endphp

                    <div class="hero-pop-in absolute top-[38%] -right-2 sm:top-[42%] sm:-right-8 bg-white rounded-xl sm:rounded-2xl shadow-xl px-3 py-2.5 sm:px-8 sm:py-6 flex items-center gap-2 sm:gap-4" style="animation-delay:.65s">
                        <span class="flex items-center justify-center w-8 h-8 sm:w-14 sm:h-14 rounded-full bg-[#f9f9f9]/10 text-[#FACD49] flex-shrink-0">
                            <svg class="w-4 h-4 sm:w-7 sm:h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.348 14.652a3.75 3.75 0 0 1 0-5.304m5.304 0a3.75 3.75 0 0 1 0 5.304m-7.425 2.121a6.75 6.75 0 0 1 0-9.546m9.546 0a6.75 6.75 0 0 1 0 9.546M5.106 18.894c-3.808-3.807-3.808-9.98 0-13.788m13.788 0c3.808 3.807 3.808 9.98 0 13.788M12 12h.008v.008H12V12Z"/>
                            </svg>
                        </span>

                        <div>
                            @if ($stat1Number)
                                <p class="text-base sm:text-4xl font-extrabold text-[#5D50C6] whitespace-nowrap">{{ $stat1Number }}</p>
                                @if ($stat1Label)
                                    <p class="text-[10px] sm:text-base text-slate-500 mt-0.5 sm:mt-1 whitespace-nowrap">{{ $stat1Label }}</p>
                                @endif
                            @else
                                <p class="text-sm sm:text-2xl font-bold text-[#5D50C6] whitespace-nowrap">{{ $hero->stat1_hero }}</p>
                            @endif
                        </div>
                    </div>
                @endif

                @if ($hero?->stat2_hero)
                    <div class="hero-pop-in absolute bottom-[28%] left-1 sm:bottom-[15%] sm:left-8 bg-white rounded-full shadow-md px-3 py-2 sm:px-6 sm:py-4 flex items-center gap-1.5 sm:gap-3" style="animation-delay:1.05s">
                        <svg class="w-3.5 h-3.5 sm:w-6 sm:h-6 text-[#FACD49] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/>
                        </svg>
                        <span class="text-xs sm:text-lg font-semibold text-slate-800 whitespace-nowrap">{{ $hero->stat2_hero }}</span>
                    </div>
                @endif

                @if ($hero?->stat3_hero)
                    <div class="hero-pop-in absolute -bottom-2 right-1 sm:bottom-[16%] sm:right-8 bg-white rounded-full shadow-md px-3 py-2 sm:px-6 sm:py-4 flex items-center gap-1.5 sm:gap-3" style="animation-delay:1.45s">
                        <svg class="w-3.5 h-3.5 sm:w-6 sm:h-6 text-[#FACD49] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/>
                        </svg>
                        <span class="text-xs sm:text-lg font-semibold text-slate-800 whitespace-nowrap">{{ $hero->stat3_hero }}</span>
                    </div>
                @endif
              </div>
            </div>

        </div>
    </div>

    <style>
        /* Hero entrance — masked line reveal + staggered fade-up.
           Kept to the hero only: this is the one "signature" moment,
           other sections stay static so the motion doesn't feel like
           a template where every block fades in the same way. */
        .hero-line-mask { display: block; overflow: hidden; }
        .hero-line {
            display: inline-block;
            transform: translateY(115%);
            animation: hero-line-up .85s cubic-bezier(.16,1,.3,1) both;
        }
        @keyframes hero-line-up {
            to { transform: translateY(0); }
        }
        .hero-fade-up {
            opacity: 0;
            animation: hero-fade-up-in .7s cubic-bezier(.16,1,.3,1) both;
        }
        @keyframes hero-fade-up-in {
            from { opacity: 0; transform: translateY(14px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        /* Elemen di sisi kanan (gambar, lalu tiap stat badge) muncul satu
           per satu — bukan bersamaan — supaya matanya "diarahkan" berurutan. */
        .hero-pop-in {
            opacity: 0;
            animation: hero-pop-in .6s cubic-bezier(.16,1,.3,1) both;
        }
        @keyframes hero-pop-in {
            from { opacity: 0; transform: scale(.82) translateY(8px); }
            to   { opacity: 1; transform: scale(1) translateY(0); }
        }
        #hero-parallax { will-change: transform; }

        @media (prefers-reduced-motion: reduce) {
            .hero-line, .hero-fade-up, .hero-pop-in {
                animation: none !important;
                opacity: 1 !important;
                transform: none !important;
            }
        }
    </style>

    <script>
        (function () {
            var parallax = document.getElementById('hero-parallax');
            var section  = document.getElementById('hero-section');
            if (!parallax || !section) return;

            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

            var ticking = false;

            function update() {
                var rect = section.getBoundingClientRect();
                var progress = -rect.top;
                var offset = Math.max(-36, Math.min(36, progress * 0.12));
                parallax.style.transform = 'translateY(' + offset.toFixed(1) + 'px)';
                ticking = false;
            }

            function onScroll() {
                if (!ticking) {
                    ticking = true;
                    requestAnimationFrame(update);
                }
            }

            window.addEventListener('scroll', onScroll, { passive: true });
            update();
        })();
    </script>

    {{-- Klien --}}
    @if ($kliens->isNotEmpty())
        <div class="py-10 sm:py-14">
            {{-- Mobile: 1 baris, jalan otomatis (marquee) --}}
            <div class="sm:hidden overflow-hidden">
                <div class="klien-marquee flex items-center gap-16 w-max">
                    @foreach ($kliens as $klien)
                        @if ($klien->logo_klien)
                            <img src="{{ Storage::url($klien->logo_klien) }}"
                                 alt="{{ $klien->nama_klien }}"
                                 class="h-10 w-auto object-contain grayscale opacity-60 flex-shrink-0">
                        @endif
                    @endforeach
                    @foreach ($kliens as $klien)
                        @if ($klien->logo_klien)
                            <img src="{{ Storage::url($klien->logo_klien) }}"
                                 alt="" aria-hidden="true"
                                 class="h-10 w-auto object-contain grayscale opacity-60 flex-shrink-0">
                        @endif
                    @endforeach
                </div>
            </div>

            {{-- Tablet & Desktop: statis, hover berwarna --}}
            <div class="hidden sm:flex px-6 sm:px-10 lg:px-16 xl:px-20">
                <div class="max-w-[100rem] mx-auto w-full flex flex-wrap items-center justify-center gap-x-16 gap-y-10 sm:gap-x-24">
                    @foreach ($kliens as $klien)
                        @if ($klien->logo_klien)
                            <div class="reveal" style="transition-delay: {{ $loop->index * 0.06 }}s">
                                <img src="{{ Storage::url($klien->logo_klien) }}"
                                     alt="{{ $klien->nama_klien }}"
                                     class="h-10 sm:h-14 w-auto object-contain grayscale opacity-60 hover:grayscale-0 hover:opacity-100 transition duration-300"
                                     loading="lazy">
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        <style>
            @keyframes klien-marquee-scroll {
                from { transform: translateX(0); }
                to { transform: translateX(-50%); }
            }
            .klien-marquee {
                animation: klien-marquee-scroll 16s linear infinite;
            }
        </style>
    @endif





    {{-- Layanan --}}
    @if ($layanans->isNotEmpty())
        <div class="px-6 sm:px-10 lg:px-16 xl:px-20 py-12 sm:py-20">
            <div class="max-w-[100rem] mx-auto grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_1fr] gap-10 lg:gap-8">

                <div class="reveal">
                    @if ($headers->get('layanan')?->tagline_header)
                        <p class="text-pink-600 text-xs sm:text-sm font-bold tracking-widest uppercase mb-4">{{ $headers->get('layanan')->tagline_header }}</p>
                    @endif
                    @if ($headers->get('layanan')?->judul_header)
                        <h2 style="line-height: 50px;" class="text-slate-900 text-3xl sm:text-4xl font-bold mb-4">{{ $headers->get('layanan')->judul_header }}</h2>
                    @endif
                    @if ($headers->get('layanan')?->deskripsi_header)
                        <p class="text-slate-500 text-sm sm:text-base">{{ $headers->get('layanan')->deskripsi_header }}</p>
                    @endif
                </div>

                @foreach ($layanans->take(3) as $layanan)
                    <div class="reveal" style="transition-delay: {{ ($loop->index + 1) * 0.12 }}s">
                        @if ($layanan->image)
                            <img src="{{ Storage::url($layanan->image) }}" alt="{{ $layanan->name }}" class="w-16 h-16 sm:w-20 sm:h-20 object-contain mb-5">
                        @endif
                        <h3 class="text-slate-900 text-xl sm:text-2xl font-bold mb-3">{{ $layanan->name }}</h3>
                        @if ($layanan->description)
                            <p class="text-slate-500 text-sm sm:text-base">{{ Str::limit(strip_tags($layanan->description), 100) }}</p>
                        @endif
                    </div>
                @endforeach

            </div>
        </div>
    @endif

    {{-- Destinations --}}
    @if ($destinations->isNotEmpty())
        <div class="px-6 sm:px-10 lg:px-16 xl:px-20 py-12 sm:py-20">
            <!-- Header tagline with arrow -->
             <div class="flex flex-row items-center justify-between">
                <div class="reveal flex flex-col items-start justify-start">
                    @if ($headers->get('destinations')?->tagline_header)
                        <p class="text-pink-600 text-xs sm:text-sm font-bold tracking-widest uppercase mb-4">{{ $headers->get('destinations')->tagline_header }}</p>
                    @endif
                    @if ($headers->get('destinations')?->judul_header)
                        <h2 style="line-height: 50px;" class="text-slate-900 text-3xl sm:text-4xl font-bold mb-4">{{ $headers->get('destinations')->judul_header }}</h2>
                    @endif
                </div>
                <div class="hidden sm:flex flex-row items-center justify-end gap-4">
                    <button type="button" aria-label="Destinasi sebelumnya"
                        class="destination-prev flex items-center justify-center w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-slate-100 text-[#5D50C6] hover:bg-slate-200 transition-colors duration-200">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                        </svg>
                    </button>
                    <button type="button" aria-label="Destinasi selanjutnya"
                        class="destination-next flex items-center justify-center w-12 h-12 sm:w-14 sm:h-14 rounded-full bg-[#5D50C6] text-white shadow-md hover:bg-[#4A40A0] transition-colors duration-200">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7" />
                        </svg>
                    </button>
                </div>
             </div>

            {{-- Mobile: swipe satu kartu per geser, lebih nyaman di layar sempit --}}
            <div class="sm:hidden destination-scroll flex overflow-x-auto overflow-y-hidden scroll-smooth snap-x snap-mandatory gap-5 pb-2 mt-8 -mx-6 px-6">
                @foreach ($destinations as $destination)
                    <div class="flex-shrink-0 w-[82%] snap-center">
                        <x-destination-card :destination="$destination" :delay="$loop->index * 0.1" />
                    </div>
                @endforeach
            </div>

            {{-- Tablet & Desktop: swipe per halaman (grup 3 kartu) --}}
            <div id="destination-scroll" class="hidden sm:flex destination-scroll overflow-x-auto overflow-y-hidden scroll-smooth snap-x snap-mandatory pb-2 mt-10">
                @foreach ($destinations->chunk(3) as $page)
                    <div class="flex-shrink-0 w-full snap-start grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach ($page as $destination)
                            <x-destination-card :destination="$destination" :delay="$loop->index * 0.12" />
                        @endforeach
                    </div>
                @endforeach
            </div>

        </div>

        <style>
            .destination-scroll {
                scrollbar-width: none;
                -ms-overflow-style: none;
            }
            .destination-scroll::-webkit-scrollbar {
                display: none;
            }
        </style>

        <script>
            (function () {
                var track = document.getElementById('destination-scroll');
                var prevBtn = document.querySelector('.destination-prev');
                var nextBtn = document.querySelector('.destination-next');

                if (!track || !prevBtn || !nextBtn) return;

                function scrollByPage(direction) {
                    track.scrollBy({ left: direction * track.clientWidth, behavior: 'smooth' });
                }

                prevBtn.addEventListener('click', function () { scrollByPage(-1); });
                nextBtn.addEventListener('click', function () { scrollByPage(1); });
            })();
        </script>
    @endif

    {{-- Tentang Kami --}}
    @if ($tentangKami)
        @php
            $tentangStats = collect([
                $tentangKami->statistik_1_tentang,
                $tentangKami->statistik_2_tentang,
                $tentangKami->statistik_3_tentang,
                $tentangKami->statistik_4_tentang,
            ])->filter()->map(function ($stat) {
                preg_match('/^([\d][\d.,\/]*[KkMm]?\+?%?)\s*(.*)$/u', trim($stat), $matches);

                return [
                    'angka' => $matches[1] ?? $stat,
                    'label' => $matches[2] ?? '',
                ];
            });
        @endphp

        <div class="px-6 sm:px-10 lg:px-16 xl:px-20 py-12 sm:py-20">
            <div class="max-w-[100rem] mx-auto grid grid-cols-1 lg:grid-cols-2 gap-14 lg:gap-20 items-center">

                <div class="reveal flex justify-center lg:order-2">
                    <div class="relative w-full max-w-2xl">
                        <div class="absolute -top-4 -left-4 w-24 h-24 rounded-full bg-gradient-to-br from-pink-500 to-purple-600 blur-2xl opacity-70"></div>

                        <div class="relative aspect-square flex items-end justify-center">
                            @if ($tentangKami->image_tentang)
                                <img src="{{ Storage::url($tentangKami->image_tentang) }}"
                                     alt="{{ $tentangKami->judul_tentang }}"
                                     class="relative z-10 h-full w-auto max-w-none object-contain" loading="lazy" decoding="async">
                            @endif
                        </div>
                    </div>
                </div>

                <div class="reveal lg:order-1" style="transition-delay: .15s">
                    @if ($headers->get('tentang-kami')?->tagline_header)
                        <p class="text-pink-600 text-xs sm:text-sm font-bold tracking-widest uppercase mb-4">{{ $headers->get('tentang-kami')->tagline_header }}</p>
                    @endif
                    <h2 style="line-height: 50px;" class="text-slate-900 text-3xl sm:text-4xl lg:text-5xl font-bold mb-6 max-w-lg">{{ $tentangKami->judul_tentang }}</h2>

                    @if ($tentangKami->deskripsi_tentang)
                        <div class="tentang-kami-content text-slate-500 text-base sm:text-lg leading-relaxed mb-10 max-w-xl">{!! $tentangKami->deskripsi_tentang !!}</div>
                    @endif

                    @if ($tentangStats->isNotEmpty())
                        <div class="grid grid-cols-2 gap-4 max-w-xl">
                            @foreach ($tentangStats as $stat)
                                <div class="reveal border border-slate-200 rounded-3xl px-6 py-6 text-center" style="transition-delay: {{ .25 + $loop->index * 0.1 }}s">
                                    <p class="text-pink-600 text-3xl sm:text-4xl font-extrabold mb-1">{{ $stat['angka'] }}</p>
                                    @if ($stat['label'])
                                        <p class="text-slate-600 text-sm sm:text-base">{{ $stat['label'] }}</p>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

            </div>
        </div>

        <style>
            .tentang-kami-content p { margin-bottom: 1rem; }
            .tentang-kami-content p:last-child { margin-bottom: 0; }
        </style>
    @endif

    {{-- Keunggulan --}}
    @if ($keunggulans->isNotEmpty())
        @php $lastDestination = $destinations->last(); @endphp
        <div class="px-6 sm:px-10 lg:px-16 xl:px-20 py-12 sm:py-20">
            <div class="max-w-[100rem] mx-auto grid grid-cols-1 lg:grid-cols-2 gap-10 lg:gap-12 items-end">

                <div class="reveal">
                    @if ($headers->get('keunggulan')?->tagline_header)
                        <p class="text-pink-600 text-xs sm:text-sm font-bold tracking-widest uppercase mb-4">{{ $headers->get('keunggulan')->tagline_header }}</p>
                    @endif
                    @if ($headers->get('keunggulan')?->judul_header)
                        <h2 style="line-height: 50px;" class="text-slate-900 text-3xl sm:text-4xl lg:text-5xl font-bold mb-6 max-w-md">{{ $headers->get('keunggulan')->judul_header }}</h2>
                    @endif
                    @if ($headers->get('keunggulan')?->deskripsi_header)
                        <p class="text-slate-500 text-base sm:text-lg leading-relaxed mb-10 max-w-md">{{ $headers->get('keunggulan')->deskripsi_header }}</p>
                    @endif

                    @if ($lastDestination?->gambar_destinasi)
                        <div class="relative max-w-lg">
                            <div class="absolute -top-6 -right-6 w-28 h-28 rounded-full bg-gradient-to-br from-pink-500 to-purple-600 blur-2xl opacity-70"></div>
                            <div class="absolute -bottom-8 -left-8 w-24 h-24 rounded-full bg-gradient-to-br from-purple-600 to-pink-500 blur-2xl opacity-60"></div>
                            <div class="absolute bottom-20 -right-26 w-32 h-32 rounded-full bg-[#FACD49]"></div>

                            <div class="relative rounded-3xl overflow-hidden aspect-[4/3] bg-slate-100">
                                <img src="{{ Storage::url($lastDestination->gambar_destinasi) }}"
                                     alt="{{ $lastDestination->nama_destinasi }}"
                                     class="w-full h-full object-cover" loading="lazy" decoding="async">

                                @if ($lastDestination->daerah_destinasi)
                                    <span class="absolute top-5 left-5 inline-flex items-center gap-2 bg-slate-900/50 backdrop-blur text-white text-sm font-medium px-4 py-2 rounded-full">
                                        <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M9.69 18.933l.003.001C9.89 19.02 10 19 10 19s.11.02.308-.066l.002-.001.006-.003.018-.008a5.741 5.741 0 00.281-.14c.186-.096.446-.24.757-.433.62-.384 1.445-.966 2.274-1.765C15.302 14.988 17 12.493 17 9A7 7 0 103 9c0 3.492 1.698 5.988 3.355 7.584a13.731 13.731 0 002.273 1.765 11.842 11.842 0 00.976.544l.062.029.018.008.006.003zM10 11.25a2.25 2.25 0 100-4.5 2.25 2.25 0 000 4.5z" clip-rule="evenodd" />
                                        </svg>
                                        {{ Str::limit(strip_tags($lastDestination->daerah_destinasi), 30) }}
                                    </span>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>

                <div class="divide-y divide-slate-100">
                    @foreach ($keunggulans as $keunggulan)
                        <div class="reveal flex items-start gap-7 py-8 first:pt-0 last:pb-0" style="transition-delay: {{ $loop->index * 0.15 }}s">
                            <div class="flex-shrink-0 w-20 h-20 sm:w-24 sm:h-24 rounded-full flex items-center justify-center {{ $loop->iteration % 2 ? 'bg-purple-50' : 'bg-pink-50' }}">
                                @if ($keunggulan->image)
                                    <img src="{{ Storage::url($keunggulan->image) }}" alt="{{ $keunggulan->name }}" class="w-11 h-11 sm:w-12 sm:h-12 object-contain">
                                @endif
                            </div>
                            <div>
                                <h3 class="text-slate-900 text-2xl sm:text-3xl font-bold mb-3">{{ $keunggulan->name }}</h3>
                                @if ($keunggulan->description)
                                    <p class="text-slate-500 text-lg leading-relaxed">{{ $keunggulan->description }}</p>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>
        </div>
    @endif

    {{-- FAQ --}}
    @if ($faqs->isNotEmpty())
        <div class="px-6 sm:px-10 lg:px-16 xl:px-20 py-12 sm:py-20">
            <div class="max-w-[100rem] mx-auto">

                <div class="reveal max-w-2xl mx-auto text-center mb-12 sm:mb-16">
                    @if ($headers->get('faq')?->tagline_header)
                        <p class="text-pink-600 text-xs sm:text-sm font-bold tracking-widest uppercase mb-4">{{ $headers->get('faq')->tagline_header }}</p>
                    @endif
                    @if ($headers->get('faq')?->judul_header)
                        <h2 style="line-height: 50px;" class="text-slate-900 text-3xl sm:text-4xl lg:text-5xl font-bold mb-4">{{ $headers->get('faq')->judul_header }}</h2>
                    @endif
                    @if ($headers->get('faq')?->deskripsi_header)
                        <p class="text-slate-500 text-sm sm:text-base">{{ $headers->get('faq')->deskripsi_header }}</p>
                    @endif
                </div>

                <div class=" mx-auto divide-y divide-slate-100 border-y border-slate-100">
                    @foreach ($faqs as $faq)
                        <div class="reveal faq-item {{ $loop->first ? 'faq-open' : '' }}" style="transition-delay: {{ $loop->index * 0.08 }}s">
                            <button type="button" class="faq-trigger w-full flex items-center justify-between gap-6 py-6 text-left" aria-expanded="{{ $loop->first ? 'true' : 'false' }}">
                                <span class="text-slate-900 text-base sm:text-lg font-semibold">{{ $faq->pertanyaan }}</span>
                                <span class="faq-icon flex-shrink-0 w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-pink-50 text-pink-600 flex items-center justify-center transition-transform duration-300">
                                    <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                                    </svg>
                                </span>
                            </button>
                            <div class="faq-panel">
                                <div class="overflow-hidden">
                                    <p class="text-slate-500 text-sm sm:text-base leading-relaxed pb-6 pr-14 sm:pr-16">{{ $faq->jawaban }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

            </div>
        </div>

        <style>
            .faq-panel {
                display: grid;
                grid-template-rows: 0fr;
                transition: grid-template-rows 0.35s ease;
            }
            .faq-item.faq-open .faq-panel {
                grid-template-rows: 1fr;
            }
            .faq-item.faq-open .faq-icon {
                transform: rotate(45deg);
            }
        </style>

        <script>
            (function () {
                document.querySelectorAll('.faq-trigger').forEach(function (trigger) {
                    trigger.addEventListener('click', function () {
                        var item = trigger.closest('.faq-item');
                        var expanded = trigger.getAttribute('aria-expanded') === 'true';
                        trigger.setAttribute('aria-expanded', String(!expanded));
                        item.classList.toggle('faq-open', !expanded);
                    });
                });
            })();
        </script>
    @endif

    {{-- Banner --}}
    @if ($banner)
        <div class="px-6 sm:px-10 lg:px-16 xl:px-20 py-6 sm:py-20">
            <div class="max-w-[100rem] mx-auto">
                <div class="relative rounded-[2.5rem] overflow-hidden">
                    @if ($banner->gambar_banner)
                        <img src="{{ Storage::url($banner->gambar_banner) }}"
                             alt="{{ $banner->nama_banner }}"
                             class="w-full h-[320px] sm:h-[480px] object-cover" loading="lazy" decoding="async">
                    @else
                        <div class="w-full h-[320px] sm:h-[480px] bg-slate-900"></div>
                    @endif

                    <div class="absolute inset-0 bg-indigo-800 opacity-10"></div>

                    <div class="absolute inset-0 flex flex-col items-center justify-center text-center p-8 sm:p-14 lg:p-16">
                        @if ($banner->nama_banner)
                            <h2 style="line-height: 1.15;" class="reveal text-white text-3xl sm:text-4xl lg:text-5xl font-bold max-w-2xl mb-4">{{ $banner->nama_banner }}</h2>
                        @endif

                        @if ($banner->deskripsi_banner)
                            <p class="reveal text-slate-100 text-base sm:text-lg leading-relaxed max-w-xl mb-8" style="transition-delay: .12s">{{ $banner->deskripsi_banner }}</p>
                        @endif

                        <div class="reveal" style="transition-delay: .24s">
                            <a href="/destinations" aria-label="Visit Destinations"
                               class="inline-flex items-center justify-center gap-3 bg-[#5D50C6] hover:bg-[#4A40A0] text-white font-medium text-base sm:text-lg px-8 py-4 sm:px-10 sm:py-5 rounded-full transition-colors duration-200">
                                Visit Now
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

</div>

</main>

<x-footer />

<style>
    .reveal {
        opacity: 0;
        transform: translateY(28px);
        transition: opacity 0.7s ease, transform 0.7s ease;
    }
    .reveal.visible {
        opacity: 1;
        transform: translateY(0);
    }
    .reveal-delay-1 { transition-delay: 0.1s; }
    .reveal-delay-2 { transition-delay: 0.2s; }
    .reveal-delay-3 { transition-delay: 0.3s; }
</style>

<script>
    (function () {
        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        document.querySelectorAll('.reveal').forEach(function (el) {
            observer.observe(el);
        });
    })();
</script>

{{-- ================================================================
     ADD TO CART — fetch tanpa reload + fly-to-cart micro interaction
     ================================================================ --}}
<style>
    #cart-toast-container {
        position: fixed;
        top: 6.5rem;
        left: 50%;
        transform: translateX(-50%);
        z-index: 95;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.5rem;
        pointer-events: none;
        width: max-content;
        max-width: calc(100% - 3rem);
    }
    .cart-toast {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        background: #db2777;
        color: #fff;
        padding: 0.75rem 1.25rem;
        border-radius: 9999px;
        font-size: 0.875rem;
        font-weight: 500;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.25);
        opacity: 0;
        transform: translateY(-18px) scale(0.92);
        transition: opacity 0.35s cubic-bezier(0.16, 1, 0.3, 1), transform 0.35s cubic-bezier(0.16, 1, 0.3, 1);
    }
    .cart-toast.cart-toast-visible {
        opacity: 1;
        transform: translateY(0) scale(1);
    }
    .cart-toast svg {
        width: 1.1rem;
        height: 1.1rem;
        flex-shrink: 0;
    }

    /* Slot pembungkus dipakai buat animasi FLIP saat toast di atasnya hilang
       dan sisanya perlu geser naik — transform-nya terpisah dari transform
       enter/exit milik .cart-toast supaya tidak saling menimpa. */
    .cart-toast-slot {
        display: flex;
        justify-content: center;
    }

    .cart-fly-clone {
        position: fixed;
        z-index: 100;
        object-fit: cover;
        border-radius: 9999px;
        box-shadow: 0 12px 28px -6px rgba(0, 0, 0, 0.35);
        pointer-events: none;
        margin: 0;
        will-change: transform, opacity;
    }
</style>

<div id="cart-toast-container"></div>

<script>
    (function () {
        var toastContainer = document.getElementById('cart-toast-container');

        // FLIP: rekam posisi toast yang tersisa sebelum satu toast dihapus,
        // lalu geser mereka dari posisi lama ke posisi baru secara animasi —
        // supaya "naik" ke atas terasa halus, bukan snap tiba-tiba.
        function removeToastSlot(slot) {
            var siblings = Array.prototype.slice.call(toastContainer.children)
                .filter(function (el) { return el !== slot; });
            var firstRects = siblings.map(function (el) { return el.getBoundingClientRect(); });

            slot.remove();

            siblings.forEach(function (el, i) {
                var lastRect = el.getBoundingClientRect();
                var deltaY = firstRects[i].top - lastRect.top;
                if (Math.abs(deltaY) < 0.5) return;

                el.style.transition = 'none';
                el.style.transform = 'translateY(' + deltaY + 'px)';
                el.getBoundingClientRect(); // force reflow

                requestAnimationFrame(function () {
                    el.style.transition = 'transform 0.32s cubic-bezier(0.16, 1, 0.3, 1)';
                    el.style.transform = 'translateY(0)';
                });
            });
        }

        function showCartToast(message) {
            var slot = document.createElement('div');
            slot.className = 'cart-toast-slot';

            var toast = document.createElement('div');
            toast.className = 'cart-toast';
            toast.innerHTML = '<svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">'
                + '<path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/>'
                + '</svg><span></span>';
            toast.querySelector('span').textContent = message;

            slot.appendChild(toast);
            toastContainer.appendChild(slot);

            requestAnimationFrame(function () {
                requestAnimationFrame(function () {
                    toast.classList.add('cart-toast-visible');
                });
            });

            setTimeout(function () {
                toast.classList.remove('cart-toast-visible');
                setTimeout(function () { removeToastSlot(slot); }, 350);
            }, 2600);
        }

        // Icon cart yang lagi kelihatan di navbar — sekarang ada versi desktop
        // & mobile (sejajar hamburger), jadi ambil yang benar-benar tampak.
        // Fallback ke hamburger kalau entah kenapa tidak ada yang kelihatan.
        function getCartFlightTarget() {
            var cartLinks = document.querySelectorAll('a[aria-label="Cart"]');
            for (var i = 0; i < cartLinks.length; i++) {
                if (cartLinks[i].offsetParent !== null) {
                    return cartLinks[i];
                }
            }
            return document.getElementById('nav-hamburger-btn');
        }

        function easeInOutCubic(t) {
            return t < 0.5 ? 4 * t * t * t : 1 - Math.pow(-2 * t + 2, 3) / 2;
        }

        // Clone gambar produk lalu terbangkan melengkung (quadratic bezier)
        // menuju icon cart, mengecil sampai kira-kira seukuran icon cart-nya
        // (lihat finalScale). Resolve setelah clone benar-benar sampai &
        // dihapus dari DOM.
        function flyImageToCart(sourceImg) {
            return new Promise(function (resolve) {
                var target = getCartFlightTarget();

                if (!sourceImg || !target || typeof sourceImg.animate !== 'function') {
                    resolve();
                    return;
                }

                var startRect = sourceImg.getBoundingClientRect();
                var endRect = target.getBoundingClientRect();

                var clone = sourceImg.cloneNode(true);
                clone.className = 'cart-fly-clone';
                clone.style.left = startRect.left + 'px';
                clone.style.top = startRect.top + 'px';
                clone.style.width = startRect.width + 'px';
                clone.style.height = startRect.height + 'px';
                document.body.appendChild(clone);

                var startCenter = { x: startRect.left + startRect.width / 2, y: startRect.top + startRect.height / 2 };
                var endCenter = { x: endRect.left + endRect.width / 2, y: endRect.top + endRect.height / 2 };
                var controlPoint = {
                    x: startCenter.x + (endCenter.x - startCenter.x) * 0.5,
                    y: Math.min(startCenter.y, endCenter.y) - 140,
                };

                // Skala akhir dihitung dari ukuran icon cart yang sesungguhnya
                // (bukan angka tetap) supaya gambar benar-benar "muat" masuk
                // ke icon-nya, bukan berhenti masih kelihatan besar.
                var endSize = Math.min(endRect.width, endRect.height);
                var startSize = Math.max(startRect.width, startRect.height);
                var finalScale = Math.max(0.08, Math.min(0.2, endSize / startSize));

                var steps = 24;
                var keyframes = [];
                for (var i = 0; i <= steps; i++) {
                    var rawT = i / steps;
                    var t = easeInOutCubic(rawT);
                    var mt = 1 - t;
                    var x = mt * mt * startCenter.x + 2 * mt * t * controlPoint.x + t * t * endCenter.x;
                    var y = mt * mt * startCenter.y + 2 * mt * t * controlPoint.y + t * t * endCenter.y;
                    var scale = 1 - (1 - finalScale) * t;
                    var opacity = rawT < 0.75 ? 1 : 1 - (rawT - 0.75) / 0.25;

                    keyframes.push({
                        offset: rawT,
                        transform: 'translate(' + (x - startCenter.x) + 'px, ' + (y - startCenter.y) + 'px) scale(' + scale + ')',
                        opacity: opacity,
                    });
                }

                var animation = clone.animate(keyframes, { duration: 650, easing: 'linear', fill: 'forwards' });

                function finish() {
                    clone.remove();
                    resolve();
                }

                animation.onfinish = finish;
                animation.oncancel = finish;
            });
        }

        function bounceCartIcon() {
            var target = getCartFlightTarget();
            if (!target || typeof target.animate !== 'function') return;

            target.animate([
                { transform: 'translateY(0) scale(1)' },
                { transform: 'translateY(-6px) scale(1.15)', offset: 0.4 },
                { transform: 'translateY(1px) scale(0.95)', offset: 0.7 },
                { transform: 'translateY(0) scale(1)' },
            ], { duration: 420, easing: 'cubic-bezier(0.34, 1.56, 0.64, 1)' });
        }

        function popCartBadges() {
            document.querySelectorAll('.cart-badge').forEach(function (badge) {
                if (badge.classList.contains('hidden') || typeof badge.animate !== 'function') return;

                badge.animate([
                    { transform: 'scale(0.5)' },
                    { transform: 'scale(1.35)', offset: 0.55 },
                    { transform: 'scale(1)' },
                ], { duration: 380, easing: 'cubic-bezier(0.34, 1.56, 0.64, 1)' });
            });
        }

        document.querySelectorAll('.add-to-cart-form').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                event.preventDefault();

                var button = form.querySelector('button[type="submit"]');
                var originalText = button.textContent;
                button.disabled = true;
                button.textContent = 'Adding...';

                var card = form.closest('.reveal');
                var sourceImg = card ? card.querySelector('img') : null;

                // Animasi terbang & request add-to-cart jalan paralel — tapi
                // cart count/bounce/pop baru dipicu setelah KEDUANYA selesai,
                // jadi angka cart tidak berubah selama animasi masih berlangsung.
                Promise.all([
                    flyImageToCart(sourceImg),
                    fetch(form.action, {
                        method: 'POST',
                        headers: { 'Accept': 'application/json' },
                        body: new FormData(form),
                    }).then(function (response) {
                        if (!response.ok) throw new Error('Request failed');
                        return response.json();
                    }),
                ])
                    .then(function (results) {
                        var data = results[1];
                        if (typeof window.updateCartBadge === 'function') {
                            window.updateCartBadge(data.cartCount);
                        }
                        bounceCartIcon();
                        popCartBadges();
                        showCartToast(data.message);
                    })
                    .catch(function () {
                        showCartToast('Failed to add to cart, please try again.');
                    })
                    .finally(function () {
                        button.disabled = false;
                        button.textContent = originalText;
                    });
            });
        });
    })();
</script>

</body>
</html>
