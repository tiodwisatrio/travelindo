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
<body class="bg-[#F9F9F9]">

<x-navbar />

{{-- ================================================================
     PAGE HEADER
     ================================================================ --}}
<section class="px-6 pt-32 pb-6">
    <div class="max-w-[88rem] mx-auto">
        <div class="reveal flex flex-col items-start">
            <h3 class="text-pink-600 uppercase text-sm tracking-[0.2em] font-semibold mb-4">Our Services</h3>
            <h1 class="text-4xl md:text-5xl font-bold text-slate-900 leading-tight max-w-2xl">
                What we can help you with.
            </h1>
            <p class="text-slate-500 text-base leading-relaxed mt-4 max-w-xl">
                A range of specialized treatments designed to bring out your skin's natural glow,
                using the latest Korean aesthetic technology.
            </p>
        </div>
    </div>
</section>

{{-- ================================================================
     LAYANAN LIST
     ================================================================ --}}
<section class="px-6 py-10">
    <div class="max-w-[88rem] mx-auto">
        @if ($layanans->isNotEmpty())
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
        @else
            <p class="text-slate-400 text-center py-24">No services available yet.</p>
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
