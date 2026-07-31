<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <x-seo-meta title="Services" description="The services we offer to help meet your needs." />
    @if ($siteSetting->icon)
        <link rel="icon" type="image/x-icon" href="{{ Storage::url($siteSetting->icon) }}">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<x-navbar />

{{-- ================================================================
     PAGE HEADER
     ================================================================ --}}
<section class="px-6 pt-32 pb-6">
    <div class="max-w-[88rem] mx-auto">
        <div class="reveal flex flex-col items-start">
            <h3 class="text-pink-600 uppercase text-sm tracking-[0.2em] font-semibold mb-4">Top Destinations</h3>
            <h1 class="text-4xl md:text-5xl font-bold text-slate-900 leading-tight max-w-2xl">
                Discover Our Top Destinations
            </h1>
            <p class="text-slate-500 text-base leading-relaxed mt-4 max-w-xl">
                Explore our most popular destinations and create unforgettable memories.
            </p>
        </div>
    </div>
</section>

{{-- ================================================================
     DESTINATION LIST
     ================================================================ --}}
<section class="px-6 py-10">
    <div class="max-w-[88rem] mx-auto">
        <div id="" class="flex flex-col md:flex-row items-start justify-between gap-5">
                @foreach ($destinations->chunk(3) as $page)
                    <div class="flex-shrink-0 w-full snap-start grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach ($page as $destination)
                            <x-destination-card :destination="$destination" :delay="$loop->index * 0.12" />
                        @endforeach
                    </div>
                @endforeach
            </div>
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
