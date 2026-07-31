<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <x-seo-meta title="Booking" description="Book a consultation with our aesthetic clinic." />
    @if ($siteSetting->icon)
        <link rel="icon" type="image/x-icon" href="{{ Storage::url($siteSetting->icon) }}">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F9F9F9]">

<x-navbar />

@php
    $sosmedQuickConnect = collect([
        ['label' => 'Instagram', 'link' => $siteSetting->instagram_link, 'icon' => 'instagram'],
        ['label' => 'Facebook', 'link' => $siteSetting->facebook_link, 'icon' => 'facebook'],
    ])->filter(fn ($sosmed) => filled($sosmed['link']));
@endphp

<section class="px-6 pt-32 pb-20 w-full">
    <div class="max-w-[88rem] mx-auto grid lg:grid-cols-[2fr_1fr] gap-8 items-start">

        {{-- Left — Booking Form --}}
        <div class="bg-white rounded-3xl p-6 sm:p-10">
            <h1 class="flex items-center gap-3 text-2xl sm:text-3xl font-bold text-slate-900 mb-8">
                <svg class="w-7 h-7 text-pink-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5"/>
                </svg>
                Book a Consultation
            </h1>

            <form class="space-y-6">
                <div class="grid sm:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-slate-800 mb-2">Full Name</label>
                        <input type="text" name="full_name" placeholder="Jane Doe"
                               class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-pink-600/40 focus:border-pink-600">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-800 mb-2">Phone Number</label>
                        <input type="tel" name="phone" placeholder="+62 812-3456-7890"
                               class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-pink-600/40 focus:border-pink-600">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-2">Treatment Interest</label>
                    <select name="treatment"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-pink-600/40 focus:border-pink-600">
                        @forelse ($layanans as $layanan)
                            <option value="{{ $layanan->name }}">{{ $layanan->name }}</option>
                        @empty
                            <option value="">Belum ada data layanan</option>
                        @endforelse
                    </select>
                </div>

                <div class="grid sm:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-semibold text-slate-800 mb-2">Preferred Date</label>
                        <input type="date" name="preferred_date"
                               class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-pink-600/40 focus:border-pink-600">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-800 mb-2">Preferred Time</label>
                        <input type="time" name="preferred_time"
                               class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-pink-600/40 focus:border-pink-600">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-slate-800 mb-2">Additional Notes</label>
                    <textarea name="notes" rows="4" placeholder="Tell us about your skin concerns..."
                              class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-pink-600/40 focus:border-pink-600"></textarea>
                </div>

                <button type="submit"
                        class="w-full bg-pink-600 hover:bg-pink-700 text-white font-semibold rounded-xl py-4 transition-colors duration-200">
                    Confirm Appointment Request
                </button>
            </form>
        </div>

        {{-- Right — Sidebar --}}
        <div class="space-y-6">

            {{-- Quick Connect --}}
            <div class="bg-pink-50 rounded-3xl p-6">
                <h2 class="text-lg font-bold text-slate-900 mb-4">Quick Connect</h2>

                @if ($siteSetting->no_whatsapp)
                    <a href="https://wa.me/{{ preg_replace('/\D/', '', $siteSetting->no_whatsapp) }}" target="_blank" rel="noopener noreferrer"
                       class="flex items-center justify-center gap-2 bg-[#25D366] hover:bg-[#1ebe57] text-white font-semibold rounded-xl py-3 mb-3 transition-colors duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zM21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.457-.133-.901-.467-1.226C3.93 16.178 3 14.189 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"/>
                        </svg>
                        Chat via WhatsApp
                    </a>
                @endif

                @if ($sosmedQuickConnect->isNotEmpty())
                    <div class="grid {{ $sosmedQuickConnect->count() > 1 ? 'grid-cols-2' : 'grid-cols-1' }} gap-3">
                        @foreach ($sosmedQuickConnect as $sosmed)
                            <a href="{{ $sosmed['link'] }}" target="_blank" rel="noopener noreferrer"
                               class="flex items-center justify-center gap-2 bg-white rounded-xl py-3 text-sm font-medium text-slate-900 hover:bg-slate-50 transition-colors duration-200">
                                @if ($sosmed['icon'] === 'instagram')
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <rect x="3" y="3" width="18" height="18" rx="5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <circle cx="12" cy="12" r="4"/>
                                        <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/>
                                    </svg>
                                @else
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 320 512">
                                        <path d="M279.14 288l14.22-92.66h-88.91v-60.13c0-25.35 12.42-50.06 52.24-50.06h40.42V6.26S260.43 0 225.36 0c-73.22 0-121.08 44.38-121.08 124.72v70.62H22.89V288h81.39v224h100.17V288z"/>
                                    </svg>
                                @endif
                                {{ $sosmed['label'] }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Clinic Hours --}}
            <div>
                <h3 class="flex items-center gap-2 text-base font-bold text-slate-900 mb-3">
                    <svg class="w-5 h-5 text-pink-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Clinic Hours
                </h3>
                <div class="space-y-2 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Monday - Sunday</span>
                        <span class="font-semibold text-slate-900">09:00 - 20:00</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">Wednesday</span>
                        <span class="font-semibold text-pink-600">Closed</span>
                    </div>
                </div>
            </div>

            {{-- Location --}}
            <div>
                <h3 class="flex items-center gap-2 text-base font-bold text-slate-900 mb-3">
                    <svg class="w-5 h-5 text-pink-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"/>
                    </svg>
                    Location
                </h3>
                @if ($siteSetting->alamat)
                    <p class="text-sm text-slate-500 leading-relaxed mb-4">{{ $siteSetting->alamat }}</p>
                @endif

                @if ($siteSetting->iframe_map)
                    <div class="rounded-2xl overflow-hidden bg-slate-100" style="aspect-ratio: 4 / 3;">
                        <iframe src="{{ $siteSetting->iframe_map }}"
                                class="w-full h-full border-0"
                                loading="lazy"
                                referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                @elseif ($siteSetting->alamat)
                    <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($siteSetting->alamat) }}" target="_blank" rel="noopener noreferrer"
                       class="flex flex-col items-center justify-center gap-2 bg-slate-100 hover:bg-slate-200 rounded-2xl py-16 transition-colors duration-200">
                        <svg class="w-8 h-8 text-pink-600" fill="currentColor" viewBox="0 0 24 24">
                            <path fill-rule="evenodd" d="M11.54 22.351l.07.04.028.016a.76.76 0 00.723 0l.028-.015.071-.041a16.975 16.975 0 001.144-.742 19.58 19.58 0 002.683-2.282c1.944-1.99 3.963-4.98 3.963-8.827a8.25 8.25 0 00-16.5 0c0 3.846 2.02 6.837 3.963 8.827a19.58 19.58 0 002.683 2.282 16.975 16.975 0 001.144.742zM12 13.5a3 3 0 100-6 3 3 0 000 6z" clip-rule="evenodd"/>
                        </svg>
                        <span class="text-xs font-semibold uppercase tracking-wide text-slate-500">View on Google Maps</span>
                    </a>
                @else
                    <p class="text-sm text-slate-400">Alamat belum tersedia.</p>
                @endif
            </div>

        </div>

    </div>
</section>

<x-footer />

</body>
</html>
