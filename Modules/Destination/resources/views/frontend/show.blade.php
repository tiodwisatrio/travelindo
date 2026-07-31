<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <x-seo-meta :title="$destination->name" :description="$destination->description" />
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
<section class="px-6 pt-32">
    <div class="max-w-[88rem] mx-auto">
        <a href="{{ route('destinations.index') }}"
           class="inline-flex items-center gap-2 text-sm text-slate-500 hover:text-pink-600 transition-colors duration-200 mb-6">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18"/>
            </svg>
            Back to Destinations
        </a>
        <h1 class="text-4xl md:text-5xl font-bold text-slate-900 max-w-2xl leading-tight">
            {{ $destination->name }}
        </h1>
    </div>
</section>

{{-- ================================================================
     Destination DETAIL
     ================================================================ --}}
<section class="px-6 py-4">
    <div class="max-w-[88rem] flex flex-col justify-start mx-auto gap-10 items-start">

        <div>
            <div class="w-full aspect-[16/10] rounded-3xl overflow-hidden bg-slate-100 mb-8">
                @if ($destination->gambar_destinasi)
                    <img src="{{ Storage::url($destination->gambar_destinasi) }}" alt="{{ $destination->nama_destinasi }}" class="w-full h-full object-cover">
                @endif
            </div>
            <span class="text-sm inline-flex items-center gap-1 bg-pink-600 px-8 py-2 rounded-full text-sm font-base text-white mb-4">
                {{ $destination->daerah_destinasi }}
            </span>
            <h1 class="text-4xl md:text-5xl font-bold text-slate-900 max-w-2xl leading-tight mb-6">
                {{ $destination->nama_destinasi }}
            </h1>

            @if ($destination->deskripsi_destinasi)
                <div class="destination-content opacity-70">{!! $destination->deskripsi_destinasi !!}</div>
            @endif
        </div>
        <div class="space-y-6 w-full">
            <div class="bg-white rounded-3xl">
                <h3 class="text-lg font-bold text-slate-900 mb-2">Is this your dream destination?</h3>
                <p class="text-slate-500 text-sm leading-relaxed mb-6">
                    Book a consultation now and get hands-on care from our expert team.
                </p>

                <a href="{{ route('booking') }}"
                   class="block text-center bg-pink-600 hover:bg-pink-700 text-white font-semibold rounded-xl py-3.5 transition-colors duration-200">
                    Book Now
                </a>

                @if ($siteSetting->no_whatsapp)
                    <a href="https://wa.me/{{ preg_replace('/\D/', '', $siteSetting->no_whatsapp) }}" target="_blank" rel="noopener noreferrer"
                       class="mt-3 flex items-center justify-center gap-2 border border-pink-600 text-pink-600 hover:bg-pink-50 font-semibold rounded-xl py-3.5 transition-colors duration-200">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 448 512">
                            <path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.9 34.9 55.9 81.2 55.8 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/>
                        </svg>
                        Chat via WhatsApp
                    </a>
                @endif
            </div>

            @if ($otherDestinations->isNotEmpty())
                <div>
                    <h4 class="text-xs font-bold text-slate-900 uppercase tracking-widest mb-4">Other Destinations</h4>
                    <div class="space-y-3">
                        @foreach ($otherDestinations as $other)
                            <a href="{{ route('destinations.show', $other) }}"
                               class="flex items-center gap-3 bg-white rounded-xl p-3 hover:shadow-sm transition-shadow duration-200">
                                <div class="w-14 h-14 rounded-lg overflow-hidden bg-slate-100 flex-shrink-0">
                                    @if ($other->gambar_destinasi)
                                        <img src="{{ Storage::url($other->gambar_destinasi) }}" alt="{{ $other->nama_destinasi }}" class="w-full h-full object-cover">
                                    @endif
                                </div>
                                <span class="text-sm font-medium text-slate-800">{{ $other->nama_destinasi }}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>

    </div>
</section>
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
