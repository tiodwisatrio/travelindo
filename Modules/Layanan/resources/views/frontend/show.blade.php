<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <x-seo-meta :title="$layanan->name" :description="$layanan->description" />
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
        <a href="{{ route('layanan.index') }}"
           class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-pink-600 transition-colors duration-200 mb-6">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
            </svg>
            Back to Services
        </a>
        <h3 class="text-pink-600 uppercase text-sm tracking-[0.2em] font-semibold mb-3">Our Services</h3>
        <h1 class="text-4xl md:text-5xl font-bold text-slate-900 max-w-2xl leading-tight">
            {{ $layanan->name }}
        </h1>
    </div>
</section>

{{-- ================================================================
     LAYANAN DETAIL
     ================================================================ --}}
<section class="px-6 py-4">
    <div class="max-w-[88rem] mx-auto grid lg:grid-cols-[3fr_2fr] gap-10 items-start">

        {{-- Left — Image & description --}}
        <div>
            <div class="w-full aspect-[16/10] rounded-3xl overflow-hidden bg-slate-100 mb-8">
                @if ($layanan->image)
                    <img src="{{ Storage::url($layanan->image) }}" alt="{{ $layanan->name }}" class="w-full h-full object-cover">
                @endif
            </div>

            @if ($layanan->description)
                <div class="layanan-content">{!! $layanan->description !!}</div>
            @endif
        </div>

        {{-- Right — CTA & other services --}}
        <div class="space-y-6">

            <div class="bg-white rounded-3xl p-8">
                <h3 class="text-lg font-bold text-slate-900 mb-2">Interested in this service?</h3>
                <p class="text-slate-500 text-sm leading-relaxed mb-6">
                    Book a consultation now and get hands-on care from our expert team.
                </p>

                <a href="{{ route('booking') }}"
                   class="block text-center bg-pink-600 hover:bg-pink-700 text-white font-semibold rounded-xl py-3.5 transition-colors duration-200">
                    Book a Consultation
                </a>

                @if ($siteSetting->no_whatsapp)
                    <a href="https://wa.me/{{ preg_replace('/\D/', '', $siteSetting->no_whatsapp) }}" target="_blank" rel="noopener noreferrer"
                       class="mt-3 flex items-center justify-center gap-2 border border-pink-600 text-pink-600 hover:bg-pink-50 font-semibold rounded-xl py-3.5 transition-colors duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"/>
                        </svg>
                        Chat via WhatsApp
                    </a>
                @endif
            </div>

            @if ($otherLayanans->isNotEmpty())
                <div>
                    <h4 class="text-xs font-bold text-slate-900 uppercase tracking-widest mb-4">Other Services</h4>
                    <div class="space-y-3">
                        @foreach ($otherLayanans as $other)
                            <a href="{{ route('layanan.show', $other) }}"
                               class="flex items-center gap-3 bg-white rounded-xl p-3 hover:shadow-sm transition-shadow duration-200">
                                <div class="w-14 h-14 rounded-lg overflow-hidden bg-slate-100 flex-shrink-0">
                                    @if ($other->image)
                                        <img src="{{ Storage::url($other->image) }}" alt="{{ $other->name }}" class="w-full h-full object-cover">
                                    @endif
                                </div>
                                <span class="text-sm font-medium text-slate-800">{{ $other->name }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>

    </div>
</section>

{{-- ================================================================
     BANNER IMAGE
     ================================================================ --}}
@if ($banner?->gambar_banner)
    <section class="px-6 pb-10">
        <div class="max-w-[88rem] mx-auto rounded-3xl overflow-hidden">
            <img src="{{ Storage::url($banner->gambar_banner) }}" alt="{{ $banner->nama_banner }}" class="w-full h-auto object-cover">
        </div>
    </section>
@endif

<x-footer />

<style>
    .layanan-content { color: #475569; font-size: 1rem; line-height: 1.75; }
    .layanan-content p { margin-bottom: 1.25rem; }
    .layanan-content ul, .layanan-content ol { margin: 0 0 1.25rem 1.5rem; }
    .layanan-content ul { list-style: disc; }
    .layanan-content ol { list-style: decimal; }
    .layanan-content li { margin-bottom: 0.5rem; }
    .layanan-content strong { color: #0f172a; font-weight: 600; }
    .layanan-content blockquote { border-left: 3px solid #f9a8d4; padding-left: 1rem; color: #64748b; font-style: italic; margin: 1.25rem 0; }
</style>

</body>
</html>
