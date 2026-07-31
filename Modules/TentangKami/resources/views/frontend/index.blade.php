<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <x-seo-meta title="About Us" :description="$tentangKami?->deskripsi_tentang" />
    @if ($siteSetting->icon)
        <link rel="icon" type="image/x-icon" href="{{ Storage::url($siteSetting->icon) }}">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        html {
            scroll-behavior: smooth;
        }
    </style>
</head>
<body>

<x-navbar />

{{-- ================================================================
     KONTEN — GAMBAR & CERITA
     ================================================================ --}}
<section class="px-6 pt-32 pb-10">
    <div class="max-w-[88rem] mx-auto grid lg:grid-cols-2 gap-10 items-center">

        <div class="reveal w-full aspect-[4/3] rounded-3xl overflow-hidden">
            @if ($tentangKami?->image_tentang)
                <img src="{{ Storage::url($tentangKami->image_tentang) }}"
                     alt="{{ $tentangKami->judul_tentang }}"
                     class="w-full h-full object-cover">
            @endif
        </div>

        <div class="reveal reveal-delay-1">
            <h3 class="text-pink-600 uppercase text-sm tracking-[0.2em] font-semibold mb-3">About Us</h3>
            <h1 class="text-4xl md:text-5xl font-bold text-slate-900 leading-tight mb-5">
                {{ $tentangKami?->judul_tentang ?? 'About Us' }}
            </h1>
            @if ($tentangKami?->deskripsi_tentang)
                <div class="tentang-content">{!! $tentangKami->deskripsi_tentang !!}</div>
            @endif
            <button class="mt-6 bg-[#5D50C6] hover:bg-[#4A40A0] text-white font-normal text-sm rounded-full px-8 py-3 transition-colors duration-150">
                <a href="/kontak" wire:navigate>Lets Join Us</a>
            </button>
        </div>

    </div>
</section>

{{-- ================================================================
     STATISTIK
     ================================================================ --}}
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

@if ($tentangStats->isNotEmpty())
    <section class="px-6 py-10">
        <div class="max-w-[88rem] mx-auto grid grid-cols-2 sm:grid-cols-4 gap-6">
            @foreach ($tentangStats as $stat)
                <div class="reveal bg-white rounded-3xl p-6 text-center">
                    <p class="text-3xl md:text-4xl font-bold text-pink-600">{{ $stat['angka'] }}</p>
                    @if ($stat['label'])
                        <p class="text-slate-500 text-xs uppercase tracking-widest mt-2">{{ $stat['label'] }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    </section>
@endif

{{-- ================================================================
     KEUNGGULAN — MENGAPA MEMILIH KAMI
     ================================================================ --}}
@if ($keunggulans->isNotEmpty())
    <section class="px-6 py-10">
        <div class="max-w-[88rem] mx-auto">
            <div class="reveal flex flex-col items-start mb-10">
                <h3 class="text-pink-600 uppercase text-sm tracking-[0.2em] font-semibold mb-3">Why Choose Us</h3>
                <h2 class="text-3xl md:text-4xl font-bold text-slate-900">Why Choose Us</h2>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($keunggulans as $index => $keunggulan)
                    <div class="reveal bg-white rounded-3xl p-8" style="transition-delay: {{ $index * 0.08 }}s">
                        <div class="w-14 h-14 rounded-2xl bg-pink-50 flex items-center justify-center mb-5 overflow-hidden">
                            @if ($keunggulan->image)
                                <img src="{{ Storage::url($keunggulan->image) }}" alt="{{ $keunggulan->name }}" class="w-8 h-8 object-contain">
                            @endif
                        </div>
                        <h4 class="text-lg font-semibold text-slate-900 mb-2">{{ $keunggulan->name }}</h4>
                        @if ($keunggulan->description)
                            <p class="text-slate-500 text-sm leading-relaxed">{{ $keunggulan->description }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif

{{-- ================================================================
     BANNER IMAGE
     ================================================================ --}}
@if ($banner)
        <div class="px-6 sm:px-10 lg:px-16 xl:px-20 py-12 sm:py-20">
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
                            <a href="/destinations" wire:navigate
                               class="inline-flex items-center justify-center gap-3 bg-[#5D50C6] hover:bg-[#4A40A0] text-white font-medium text-base sm:text-lg px-8 py-4 sm:px-10 sm:py-5 rounded-full transition-colors duration-200">
                                Visit Now
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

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

    .tentang-content { color: #475569; font-size: 1rem; line-height: 1.75; }
    .tentang-content p { margin-bottom: 1.25rem; }
    .tentang-content ul, .tentang-content ol { margin: 0 0 1.25rem 1.5rem; }
    .tentang-content ul { list-style: disc; }
    .tentang-content ol { list-style: decimal; }
    .tentang-content li { margin-bottom: 0.5rem; }
    .tentang-content strong { color: #0f172a; font-weight: 600; }
</style>

<script>
    (function () {
        function revealNow(el) {
            requestAnimationFrame(function () {
                requestAnimationFrame(function () {
                    el.classList.add('visible');
                });
            });
        }

        function isAboveTheFold(el) {
            const rect = el.getBoundingClientRect();
            return rect.top < window.innerHeight;
        }

        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    revealNow(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        document.querySelectorAll('.reveal').forEach(function (el) {
            // Elemen yang sudah kelihatan begitu halaman dibuka baru dianimasikan
            // setelah semua resource (gambar dll) selesai dimuat — supaya transisinya
            // benar-benar kelihatan, bukan "kelewat" karena IntersectionObserver
            // langsung menganggapnya intersecting sejak awal observe().
            if (isAboveTheFold(el)) {
                window.addEventListener('load', function () {
                    revealNow(el);
                });
            } else {
                observer.observe(el);
            }
        });
    })();
</script>

</body>
</html>
