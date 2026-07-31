<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $siteSetting->app_name ?? config('app.name') }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-page">
        <div class="min-h-screen flex items-center justify-center p-4 sm:p-6">
            <div class="w-full max-w-4xl bg-card rounded-3xl shadow-card overflow-hidden grid md:grid-cols-2">

                <div class="hidden md:block relative">
                    <img src="{{ asset('images/travel_login_img.jpeg') }}"
                         alt=""
                         class="absolute inset-0 w-full h-full object-cover">
                </div>

                <div class="p-8 sm:p-12 flex flex-col justify-center">
                    <a href="/" wire:navigate class="inline-flex items-center gap-2 mb-8">
                        @if ($siteSetting->logo_atas)
                            <img src="{{ Storage::url($siteSetting->logo_atas) }}"
                                 alt="{{ $siteSetting->app_name }}"
                                 class="h-8 w-auto object-contain">
                        @else
                            <x-application-logo class="w-8 h-8 fill-current text-slate-900" />
                        @endif
                        <span class="text-sm font-bold tracking-wide text-slate-900 uppercase">
                            {{ $siteSetting->app_name ?? config('app.name') }}
                        </span>
                    </a>

                    {{ $slot }}
                </div>

            </div>
        </div>
    </body>
</html>
