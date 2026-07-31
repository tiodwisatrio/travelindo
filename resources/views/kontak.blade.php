<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <x-seo-meta title="Contact" description="Contact us for more information." />
    @if ($siteSetting->icon)
        <link rel="icon" type="image/x-icon" href="{{ Storage::url($siteSetting->icon) }}">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>

<x-navbar />

@php
    $sosmedList = collect([
        ['label' => 'Instagram', 'nama' => $siteSetting->instagram_nama, 'link' => $siteSetting->instagram_link, 'icon' => 'instagram'],
        ['label' => 'Facebook', 'nama' => $siteSetting->facebook_nama, 'link' => $siteSetting->facebook_link, 'icon' => 'facebook'],
        ['label' => 'TikTok', 'nama' => $siteSetting->tiktok_nama, 'link' => $siteSetting->tiktok_link, 'icon' => 'tiktok'],
        ['label' => 'YouTube', 'nama' => $siteSetting->youtube_nama, 'link' => $siteSetting->youtube_link, 'icon' => 'youtube'],
        ['label' => 'X', 'nama' => $siteSetting->x_nama, 'link' => $siteSetting->x_link, 'icon' => 'x'],
    ])->filter(fn ($sosmed) => filled($sosmed['link']));
@endphp

{{-- ================================================================
     PAGE HEADER
     ================================================================ --}}
<section class="px-6 pt-32 pb-6">
    <div class="reveal max-w-[88rem] mx-auto">
        <h3 class="text-pink-600 uppercase text-sm tracking-[0.2em] font-semibold mb-3">Get In Touch</h3>
        <h1 class="text-4xl md:text-5xl font-bold text-slate-900 max-w-2xl leading-tight">
            Let's get in touch.
        </h1>
        @if ($siteSetting->deskripsi)
            <p class="text-slate-500 text-base leading-relaxed mt-4 max-w-xl">{{ $siteSetting->deskripsi }}</p>
        @endif
    </div>
</section>

{{-- ================================================================
     CONTACT DETAIL CARDS
     ================================================================ --}}
<section class="px-6 py-10">
    <div class="max-w-[88rem] mx-auto grid sm:grid-cols-2 lg:grid-cols-4 gap-6">

        @if ($siteSetting->alamat)
            <div class="reveal bg-white rounded-3xl p-6 flex flex-col gap-4">
                <div class="w-10 h-10 rounded-full bg-pink-50 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-pink-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-widest text-slate-400 mb-1">Address</p>
                    <p class="text-slate-800 text-sm leading-relaxed">{{ $siteSetting->alamat }}</p>
                </div>
            </div>
        @endif

        @if ($siteSetting->no_telp)
            <div class="reveal reveal-delay-1 bg-white rounded-3xl p-6 flex flex-col gap-4">
                <div class="w-10 h-10 rounded-full bg-pink-50 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-pink-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h1.5a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-widest text-slate-400 mb-1">Phone</p>
                    <a href="tel:{{ $siteSetting->no_telp }}" class="text-slate-800 text-sm font-medium hover:text-pink-600 transition-colors duration-200">
                        {{ $siteSetting->no_telp }}
                    </a>
                </div>
            </div>
        @endif

        @if ($siteSetting->no_whatsapp)
            <div class="reveal reveal-delay-2 bg-white rounded-3xl p-6 flex flex-col gap-4">
                <div class="w-10 h-10 rounded-full bg-pink-50 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-pink-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-widest text-slate-400 mb-1">WhatsApp</p>
                    <a href="https://wa.me/{{ preg_replace('/\D/', '', $siteSetting->no_whatsapp) }}" target="_blank" rel="noopener noreferrer"
                       class="text-slate-800 text-sm font-medium hover:text-pink-600 transition-colors duration-200">
                        {{ $siteSetting->no_whatsapp }}
                    </a>
                </div>
            </div>
        @endif

        @if ($siteSetting->email)
            <div class="reveal reveal-delay-3 bg-white rounded-3xl p-6 flex flex-col gap-4">
                <div class="w-10 h-10 rounded-full bg-pink-50 flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-pink-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs uppercase tracking-widest text-slate-400 mb-1">Email</p>
                    <a href="mailto:{{ $siteSetting->email }}" class="text-slate-800 text-sm font-medium hover:text-pink-600 transition-colors duration-200">
                        {{ $siteSetting->email }}
                    </a>
                </div>
            </div>
        @endif

    </div>
</section>

{{-- ================================================================
     MAP + SOCIAL MEDIA
     ================================================================ --}}
<section class="px-6 pb-16">
    <div class="max-w-[88rem] mx-auto grid lg:grid-cols-3 gap-8 items-start">

        {{-- Map --}}
        <div class="reveal lg:col-span-2 w-full h-72 sm:h-96 lg:h-[460px] rounded-3xl overflow-hidden bg-slate-100">
            @if ($siteSetting->iframe_map)
                <iframe src="{{ $siteSetting->iframe_map }}"
                        class="w-full h-full border-0"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"></iframe>
            @else
                <div class="w-full h-full flex items-center justify-center text-slate-400 text-sm">
                    Map not available yet.
                </div>
            @endif
        </div>

        {{-- Social media --}}
        @if ($sosmedList->isNotEmpty())
            <div class="reveal reveal-delay-1 bg-white rounded-3xl p-8 h-72 sm:h-96 lg:h-[460px] flex flex-col">
                <p class="text-xs uppercase tracking-widest text-slate-400 mb-5">Follow Us</p>
                <div class="flex flex-col gap-3">
                    @foreach ($sosmedList as $sosmed)
                        <a href="{{ $sosmed['link'] }}" target="_blank" rel="noopener noreferrer"
                           class="flex items-center gap-3 group">
                            <span class="w-10 h-10 rounded-full bg-pink-50 group-hover:bg-pink-600 text-pink-600 group-hover:text-white flex items-center justify-center flex-shrink-0 transition-colors duration-200">
                                @switch($sosmed['icon'])
                                    @case('instagram')
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <rect x="3" y="3" width="18" height="18" rx="5" stroke-linecap="round" stroke-linejoin="round"/>
                                            <circle cx="12" cy="12" r="4"/>
                                            <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>
                                        </svg>
                                        @break
                                    @case('facebook')
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 320 512">
                                            <path d="M279.14 288l14.22-92.66h-88.91v-60.13c0-25.35 12.42-50.06 52.24-50.06h40.42V6.26S260.43 0 225.36 0c-73.22 0-121.08 44.38-121.08 124.72v70.62H22.89V288h81.39v224h100.17V288z"/>
                                        </svg>
                                        @break
                                    @case('tiktok')
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 448 512">
                                            <path d="M448,209.91a210.06,210.06,0,0,1-122.77-39.25V349.38A162.55,162.55,0,1,1,185,188.31V278.2a74.62,74.62,0,1,0,52.23,71.18V0h88a121.18,121.18,0,0,0,1.86,22.17h0A122.18,122.18,0,0,0,381,102.39a121.43,121.43,0,0,0,67,20.14Z"/>
                                        </svg>
                                        @break
                                    @case('youtube')
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 576 512">
                                            <path d="M549.655 124.083c-6.281-23.65-24.787-42.276-48.284-48.597C458.781 64 288 64 288 64S117.22 64 74.629 75.486c-23.497 6.322-42.003 24.947-48.284 48.597-11.412 42.867-11.412 132.305-11.412 132.305s0 89.438 11.412 132.305c6.281 23.65 24.787 41.5 48.284 47.821C117.22 448 288 448 288 448s170.78 0 213.371-11.486c23.497-6.321 42.003-24.171 48.284-47.821 11.412-42.867 11.412-132.305 11.412-132.305s0-89.438-11.412-132.305zM232.36 337.5V174.5l142.66 81.5-142.66 81.5z"/>
                                        </svg>
                                        @break
                                    @case('x')
                                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                                        </svg>
                                        @break
                                @endswitch
                            </span>
                            <span class="text-slate-800 text-sm font-medium group-hover:text-pink-600 transition-colors duration-200 truncate">
                                {{ $sosmed['nama'] ?: $sosmed['label'] }}
                            </span>
                        </a>
                    @endforeach
                </div>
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

</body>
</html>
