@php
    $sosmedList = collect([
        ['label' => 'Instagram', 'nama' => $siteSetting->instagram_nama, 'link' => $siteSetting->instagram_link],
        ['label' => 'Facebook', 'nama' => $siteSetting->facebook_nama, 'link' => $siteSetting->facebook_link],
        ['label' => 'TikTok', 'nama' => $siteSetting->tiktok_nama, 'link' => $siteSetting->tiktok_link],
        ['label' => 'YouTube', 'nama' => $siteSetting->youtube_nama, 'link' => $siteSetting->youtube_link],
        ['label' => 'X', 'nama' => $siteSetting->x_nama, 'link' => $siteSetting->x_link],
    ])->filter(fn ($sosmed) => filled($sosmed['link']));

    $sosmedIconPaths = [
        'Instagram' => 'M12 0C8.74 0 8.333.014 7.053.072 5.775.132 4.905.333 4.14.63c-.789.306-1.459.717-2.126 1.384S.935 3.35.63 4.14C.333 4.905.131 5.775.072 7.053.014 8.333 0 8.74 0 12s.014 3.667.072 4.947c.06 1.277.261 2.148.558 2.913.306.788.717 1.459 1.384 2.126.667.666 1.336 1.079 2.126 1.384.766.296 1.636.499 2.913.558C8.333 23.986 8.74 24 12 24s3.667-.014 4.947-.072c1.277-.06 2.148-.262 2.913-.558.788-.306 1.459-.718 2.126-1.384.666-.667 1.079-1.335 1.384-2.126.296-.765.499-1.636.558-2.913.058-1.28.072-1.687.072-4.947s-.014-3.667-.072-4.947c-.06-1.277-.262-2.149-.558-2.913-.306-.789-.718-1.459-1.384-2.126C21.319 1.347 20.651.935 19.86.63c-.765-.297-1.636-.499-2.913-.558C15.667.014 15.26 0 12 0zm0 2.16c3.203 0 3.585.016 4.85.071 1.17.055 1.805.249 2.227.415.562.217.96.477 1.382.896.419.42.679.819.896 1.381.164.422.36 1.057.413 2.227.057 1.266.07 1.646.07 4.85s-.015 3.585-.074 4.85c-.061 1.17-.256 1.805-.421 2.227-.224.562-.479.96-.9 1.382-.419.419-.824.679-1.38.896-.42.164-1.065.36-2.235.413-1.274.057-1.649.07-4.859.07-3.211 0-3.586-.015-4.859-.074-1.171-.061-1.816-.256-2.236-.421-.569-.224-.96-.479-1.379-.9-.421-.419-.69-.824-.9-1.38-.165-.42-.359-1.065-.42-2.235-.045-1.26-.061-1.649-.061-4.844 0-3.196.016-3.586.061-4.861.061-1.17.255-1.814.42-2.234.21-.57.479-.96.9-1.381.419-.419.81-.689 1.379-.898.42-.166 1.051-.361 2.221-.421 1.275-.045 1.65-.06 4.859-.06l.045.03zm0 3.678c-3.405 0-6.162 2.76-6.162 6.162 0 3.405 2.76 6.162 6.162 6.162 3.405 0 6.162-2.76 6.162-6.162 0-3.405-2.76-6.162-6.162-6.162zM12 16c-2.21 0-4-1.79-4-4s1.79-4 4-4 4 1.79 4 4-1.79 4-4 4zm7.846-10.405c0 .795-.646 1.44-1.44 1.44-.795 0-1.44-.646-1.44-1.44 0-.794.646-1.439 1.44-1.439.793-.001 1.44.645 1.44 1.439z',
        'Facebook' => 'M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z',
        'TikTok' => 'M12.525.02c1.31-.02 2.61-.01 3.91-.02.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 1.4-.54 2.79-1.35 3.94-1.31 1.92-3.58 3.17-5.91 3.21-1.43.08-2.86-.31-4.08-1.03-2.02-1.19-3.44-3.37-3.65-5.71-.02-.5-.03-1-.01-1.49.18-1.9 1.12-3.72 2.58-4.96 1.66-1.44 3.98-2.13 6.15-1.72.02 1.48-.04 2.96-.04 4.44-.99-.32-2.15-.23-3.02.37-.63.41-1.11 1.04-1.36 1.75-.21.51-.15 1.07-.14 1.61.24 1.64 1.82 3.02 3.5 2.87 1.12-.01 2.19-.66 2.77-1.61.19-.33.4-.67.41-1.06.1-1.79.06-3.57.07-5.36.01-4.03-.01-8.05.02-12.07z',
        'YouTube' => 'M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z',
        'X' => 'M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z',
    ];
@endphp

<footer id="kontak" class="bg-[#5D50C6] text-white">
    <div class="max-w-[88rem] mx-auto px-6 py-12 md:py-16 grid grid-cols-1 md:grid-cols-2 gap-10 md:gap-12">

        {{-- Kiri: Logo, Nama, Deskripsi --}}
        <div class="max-w-sm">
            <div class="flex items-center gap-2 mb-4">
                @if ($siteSetting->logo_bawah)
                    <img src="{{ Storage::url($siteSetting->logo_bawah) }}"
                         alt="{{ $siteSetting->app_name }}"
                         width="36" height="36"
                         class="h-9 w-auto object-contain">
                @elseif ($siteSetting->icon)
                    <img src="{{ Storage::url($siteSetting->icon) }}"
                         alt="{{ $siteSetting->app_name }}"
                         width="32" height="32"
                         class="h-8 w-8 object-contain rounded">
                @endif

                @if ($siteSetting->app_name)
                    <span class="text-lg font-bold text-white">{{ $siteSetting->app_name }}</span>
                @endif
            </div>
            @if ($siteSetting->deskripsi)
                <p class="text-sm text-white/80 leading-relaxed">
                    {{ $siteSetting->deskripsi }}
                </p>
            @endif
        </div>

        {{-- Kanan: Menu, Kontak, Sosmed --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-10 sm:gap-8">

            {{-- Menu --}}
            <div>
                <p class="text-xs font-semibold tracking-widest uppercase text-white/80 mb-4">Menu</p>
                <ul class="space-y-2.5 text-sm text-white/80">
                    <li><a href="{{ url('/') }}" class="inline-block py-2 sm:py-1 hover:text-white transition-colors">Home</a></li>
                    <li><a href="{{ route('tentang-kami') }}" class="inline-block py-2 sm:py-1 hover:text-white transition-colors">About</a></li>
                    <li><a href="{{ url('/') }}" class="inline-block py-2 sm:py-1 hover:text-white transition-colors">Destinations</a></li>
                    <li><a href="{{ route('kontak') }}" class="inline-block py-2 sm:py-1 hover:text-white transition-colors">Contact</a></li>
                </ul>
            </div>

            {{-- Kontak --}}
            <div>
                <p class="text-xs font-semibold tracking-widest uppercase text-white/80 mb-4">Contact</p>
                <ul class="space-y-3 text-sm text-white/80">
                    @if ($siteSetting->alamat)
                        <li class="flex items-start gap-2.5">
                            <svg class="w-4 h-4 mt-0.5 shrink-0 text-white/70" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/>
                            </svg>
                            <span class="leading-relaxed">{{ $siteSetting->alamat }}</span>
                        </li>
                    @endif
                    @if ($siteSetting->no_telp)
                        <li class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 shrink-0 text-white/70" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 0 0 2.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 0 1-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 0 0-1.091-.852H4.5A2.25 2.25 0 0 0 2.25 4.5v2.25Z"/>
                            </svg>
                            <span>{{ $siteSetting->no_telp }}</span>
                        </li>
                    @endif
                    @if ($siteSetting->no_whatsapp)
                        <li class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 shrink-0 text-white/70" fill="currentColor" viewBox="0 0 448 512">
                                <path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.9 34.9 55.9 81.2 55.8 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/>
                            </svg>
                            <span>{{ $siteSetting->no_whatsapp }}</span>
                        </li>
                    @endif
                    @if ($siteSetting->email)
                        <li class="flex items-center gap-2.5">
                            <svg class="w-4 h-4 shrink-0 text-white/70" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 0 1-2.25 2.25h-15a2.25 2.25 0 0 1-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0 0 19.5 4.5h-15a2.25 2.25 0 0 0-2.25 2.25m19.5 0v.243a2.25 2.25 0 0 1-1.07 1.916l-7.5 4.615a2.25 2.25 0 0 1-2.36 0L3.32 8.91a2.25 2.25 0 0 1-1.07-1.916V6.75"/>
                            </svg>
                            <a href="mailto:{{ $siteSetting->email }}" class="inline-block py-2 sm:py-1 hover:text-white transition-colors">
                                {{ $siteSetting->email }}
                            </a>
                        </li>
                    @endif
                </ul>
            </div>

            {{-- Sosmed --}}
            @if ($sosmedList->isNotEmpty())
                <div>
                    <p class="text-xs font-semibold tracking-widest uppercase text-white/80 mb-4">Social Media</p>
                    <ul class="space-y-3 text-sm text-white/80">
                        @foreach ($sosmedList as $sosmed)
                            <li>
                                <a href="{{ $sosmed['link'] }}" target="_blank" rel="noopener noreferrer"
                                   class="flex items-center gap-2.5 py-2 sm:py-1 hover:text-white transition-colors">
                                    @if (isset($sosmedIconPaths[$sosmed['label']]))
                                        <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="{{ $sosmedIconPaths[$sosmed['label']] }}"/>
                                        </svg>
                                    @endif
                                    {{ $sosmed['nama'] ?: $sosmed['label'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>

    {{-- Bawah: Copyright --}}
    <div class="border-t border-white/10">
        <p class="max-w-[88rem] mx-auto px-6 py-5 text-center text-xs text-white/80">
            &copy; {{ date('Y') }} {{ $siteSetting->app_name ?? config('app.name') }}. All rights reserved.
        </p>
    </div>
</footer>

{{-- Floating Action Buttons --}}
<div class="fixed bottom-6 right-6 z-50 flex flex-col items-center gap-4">
    @if ($siteSetting->no_whatsapp)
        <a href="https://wa.me/{{ preg_replace('/\D/', '', $siteSetting->no_whatsapp) }}" target="_blank" rel="noopener noreferrer"
           aria-label="Chat WhatsApp"
           class="flex items-center justify-center w-14 h-14 rounded-full bg-[#25D366] text-white shadow-lg hover:bg-[#1ebe57] transition-colors duration-200">
            <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 448 512">
                <path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.9 34.9 55.9 81.2 55.8 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/>
            </svg>
        </a>
    @endif

    <button
        id="back-to-top-btn"
        type="button"
        aria-label="Back to top"
        class="hidden items-center justify-center w-14 h-14 rounded-full bg-white text-pink-600 shadow-lg hover:bg-slate-50 transition-colors duration-200"
    >
        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 17a.75.75 0 01-.75-.75V5.612L5.29 9.77a.75.75 0 01-1.08-1.04l5.25-5.5a.75.75 0 011.08 0l5.25 5.5a.75.75 0 11-1.08 1.04l-3.96-4.158V16.25A.75.75 0 0110 17z" clip-rule="evenodd"/>
        </svg>
    </button>
</div>

<script>
    (function () {
        var backToTopBtn = document.getElementById('back-to-top-btn');
        if (!backToTopBtn) return;

        var threshold = 400;

        function updateVisibility() {
            var visible = window.scrollY > threshold;
            backToTopBtn.classList.toggle('flex', visible);
            backToTopBtn.classList.toggle('hidden', !visible);
        }

        backToTopBtn.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        window.addEventListener('scroll', updateVisibility, { passive: true });
        updateVisibility();
    })();
</script>
