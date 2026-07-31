<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <x-seo-meta title="Search" description="Search for the services you need." />
    @if ($siteSetting->icon)
        <link rel="icon" type="image/x-icon" href="{{ Storage::url($siteSetting->icon) }}">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F9F9F9]">

<x-navbar />

{{-- ================================================================
     PAGE HEADER — INPUT SEARCH
     ================================================================ --}}
<section class="px-6 pt-32 pb-6">
    <div class="max-w-[88rem] mx-auto">
        <h3 class="text-pink-600 uppercase text-sm tracking-[0.2em] font-semibold mb-4">Search</h3>

        <form action="{{ route('search') }}" method="GET" class="flex items-center gap-3 max-w-xl">
            <input type="text" name="q" value="{{ $query }}" placeholder="Search for services..."
                   class="flex-1 bg-white rounded-full border-0 outline-none ring-0 focus:ring-0 focus:outline-none text-slate-900 placeholder-slate-400 text-base sm:text-lg px-6 py-4 shadow-sm"
                   autofocus>
            <button type="submit" aria-label="Search"
                    class="w-14 h-14 flex-shrink-0 flex items-center justify-center rounded-full bg-pink-600 hover:bg-pink-700 text-white transition-colors duration-200">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                </svg>
            </button>
        </form>

        @if ($query !== '')
            <p class="text-slate-500 text-sm mt-4">
                {{ $layanans->count() }} results for "<span class="text-slate-900 font-medium">{{ $query }}</span>"
            </p>
        @endif
    </div>
</section>

{{-- ================================================================
     RESULTS
     ================================================================ --}}
<section class="px-6 py-10">
    <div class="max-w-[88rem] mx-auto">
        @if ($query === '')
            <p class="text-slate-400 text-center py-24">Type a keyword to search for services.</p>
        @elseif ($layanans->isEmpty())
            <p class="text-slate-400 text-center py-24">No services match your search.</p>
        @else
            <div class="flex flex-wrap justify-between gap-6">
                @foreach ($layanans as $index => $layanan)
                    <a href="{{ route('layanan.show', $layanan) }}"
                       class="reveal group flex flex-col items-start w-full sm:w-[calc(50%-0.75rem)] lg:w-[calc(25%-1.125rem)]"
                       style="transition-delay: {{ ($index % 4) * 0.08 }}s">
                        <div class="w-full aspect-[4/3] rounded-2xl overflow-hidden bg-slate-100">
                            @if ($layanan->image)
                                <img src="{{ Storage::url($layanan->image) }}"
                                     alt="{{ $layanan->name }}"
                                     class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            @endif
                        </div>
                        <h4 class="text-lg font-semibold text-slate-900 mt-4 group-hover:text-pink-600 transition-colors duration-200">{{ $layanan->name }}</h4>
                        @if ($layanan->description)
                            <p class="text-slate-500 text-sm leading-relaxed mt-2">
                                {{ Str::limit(strip_tags($layanan->description), 100) }}
                            </p>
                        @endif
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>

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

</body>
</html>
