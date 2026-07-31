<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <x-seo-meta title="Cart" description="Your shopping cart." />
    @if ($siteSetting->icon)
        <link rel="icon" type="image/x-icon" href="{{ Storage::url($siteSetting->icon) }}">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F9F9F9]">

<x-navbar />
<x-flash-message />

{{-- ================================================================
     PAGE HEADER
     ================================================================ --}}
<section class="px-6 pt-32 pb-6">
    <div class="reveal max-w-[88rem] mx-auto">
        <h3 class="text-pink-600 uppercase text-sm tracking-[0.2em] font-semibold mb-3">Cart</h3>
        <h1 class="text-4xl md:text-5xl font-bold text-slate-900 leading-tight">
            Shopping Cart
        </h1>
    </div>
</section>

{{-- ================================================================
     CART CONTENT
     ================================================================ --}}
<section class="px-6 py-10">
    <div class="max-w-[88rem] mx-auto">
        @if ($items->isEmpty())
            <div class="reveal text-center py-24">
                <p class="text-slate-400 mb-4">Your shopping cart is empty.</p>
                <a href="{{ url('/#product') }}" class="inline-flex items-center gap-2 text-pink-600 font-medium hover:text-pink-700 transition-colors duration-200">
                    Start shopping
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                    </svg>
                </a>
            </div>
        @else
            <div class="grid lg:grid-cols-3 gap-6 items-start">

                {{-- Left — Cart items --}}
                <div class="lg:col-span-2 space-y-4">
                    @foreach ($items as $index => $item)
                        <div class="reveal bg-white rounded-3xl p-4 sm:p-6 flex flex-wrap sm:flex-nowrap items-center gap-4 sm:gap-6" style="transition-delay: {{ $index * 0.08 }}s">
                            <div class="w-20 h-20 sm:w-24 sm:h-24 rounded-2xl overflow-hidden bg-slate-100 flex-shrink-0">
                                @if ($item['product']->image_product)
                                    <img src="{{ Storage::url($item['product']->image_product) }}"
                                         alt="{{ $item['product']->nama_product }}"
                                         class="w-full h-full object-cover">
                                @endif
                            </div>

                            <div class="flex-1 min-w-[10rem]">
                                <h4 class="text-slate-900 font-semibold">{{ $item['product']->nama_product }}</h4>
                                <p class="text-pink-600 text-sm font-medium mt-1">
                                    {{ \App\Support\Money::rupiah($item['product']->harga_product) }}
                                </p>
                            </div>

                            <form action="{{ route('cart.update', $item['product']) }}" method="POST" class="quantity-form flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <button type="button" class="quantity-decrease w-8 h-8 flex-shrink-0 flex items-center justify-center rounded-full border border-slate-200 text-slate-500 hover:border-pink-600 hover:text-pink-600 transition-colors duration-200" aria-label="Decrease quantity">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14"/>
                                    </svg>
                                </button>
                                <label class="sr-only" for="quantity-{{ $item['product']->id }}">Quantity</label>
                                <input type="number" name="quantity" id="quantity-{{ $item['product']->id }}"
                                       value="{{ $item['quantity'] }}" min="1"
                                       class="quantity-input w-12 text-center rounded-full border border-slate-200 focus:border-pink-600 outline-none py-2 text-sm transition-colors duration-200"
                                       onchange="this.form.submit()">
                                <button type="button" class="quantity-increase w-8 h-8 flex-shrink-0 flex items-center justify-center rounded-full border border-slate-200 text-slate-500 hover:border-pink-600 hover:text-pink-600 transition-colors duration-200" aria-label="Increase quantity">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14M5 12h14"/>
                                    </svg>
                                </button>
                            </form>

                            <p class="hidden sm:block text-slate-900 font-semibold w-28 text-right flex-shrink-0">
                                {{ \App\Support\Money::rupiah($item['subtotal']) }}
                            </p>

                            <form action="{{ route('cart.remove', $item['product']) }}" method="POST" class="flex-shrink-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" aria-label="Remove from cart"
                                        class="p-2 text-slate-400 hover:text-red-600 transition-colors duration-200">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>

                {{-- Right — Order summary --}}
                <div class="reveal lg:sticky lg:top-32 bg-white rounded-3xl p-6 sm:p-8">
                    <h3 class="text-lg font-bold text-slate-900 mb-6">Order Summary</h3>

                    <div class="space-y-3 mb-6">
                        @foreach ($items as $item)
                            <div class="flex items-start justify-between gap-4 text-sm">
                                <span class="text-slate-500">
                                    {{ $item['product']->nama_product }}
                                    <span class="text-slate-400">&times;{{ $item['quantity'] }}</span>
                                </span>
                                <span class="text-slate-900 font-medium flex-shrink-0">
                                    {{ \App\Support\Money::rupiah($item['subtotal']) }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    <div class="border-t border-slate-100 pt-4 space-y-2">
                        <div class="flex items-center justify-between text-sm text-slate-500">
                            <span>Subtotal</span>
                            <span>{{ \App\Support\Money::rupiah($total) }}</span>
                        </div>
                        <div class="flex items-center justify-between text-lg font-bold text-slate-900 pt-1">
                            <span>Total</span>
                            <span>{{ \App\Support\Money::rupiah($total) }}</span>
                        </div>
                    </div>

                    <a href="{{ route('cart.checkout') }}"
                       class="mt-6 w-full inline-flex items-center justify-center gap-2 bg-pink-600 hover:bg-pink-700 text-white font-semibold rounded-full px-8 py-4 transition-colors duration-200">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 448 512">
                            <path d="M380.9 97.1C339 55.1 283.2 32 223.9 32c-122.4 0-222 99.6-222 222 0 39.1 10.2 77.3 29.6 111L0 480l117.7-30.9c32.4 17.7 68.9 27 106.1 27h.1c122.3 0 224.1-99.6 224.1-222 0-59.3-25.2-115-67.1-157zm-157 341.6c-33.2 0-65.7-8.9-94-25.7l-6.7-4-69.8 18.3L72 359.2l-4.4-7c-18.5-29.4-28.2-63.3-28.2-98.2 0-101.7 82.8-184.5 184.6-184.5 49.3 0 95.6 19.2 130.4 54.1 34.9 34.9 55.9 81.2 55.8 130.5 0 101.8-84.9 184.6-186.6 184.6zm101.2-138.2c-5.5-2.8-32.8-16.2-37.9-18-5.1-1.9-8.8-2.8-12.5 2.8-3.7 5.6-14.3 18-17.6 21.8-3.2 3.7-6.5 4.2-12 1.4-32.6-16.3-54-29.1-75.5-66-5.7-9.8 5.7-9.1 16.3-30.3 1.8-3.7.9-6.9-.5-9.7-1.4-2.8-12.5-30.1-17.1-41.2-4.5-10.8-9.1-9.3-12.5-9.5-3.2-.2-6.9-.2-10.6-.2-3.7 0-9.7 1.4-14.8 6.9-5.1 5.6-19.4 19-19.4 46.3 0 27.3 19.9 53.7 22.6 57.4 2.8 3.7 39.1 59.7 94.8 83.8 35.2 15.2 49 16.5 66.6 13.9 10.7-1.6 32.8-13.4 37.4-26.4 4.6-13 4.6-24.1 3.2-26.4-1.3-2.5-5-3.9-10.5-6.6z"/>
                        </svg>
                        Checkout via WhatsApp
                    </a>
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

<script>
    (function () {
        document.querySelectorAll('.quantity-form').forEach(function (form) {
            var input = form.querySelector('.quantity-input');

            form.querySelector('.quantity-decrease').addEventListener('click', function () {
                input.value = Math.max(1, (parseInt(input.value, 10) || 1) - 1);
                form.submit();
            });

            form.querySelector('.quantity-increase').addEventListener('click', function () {
                input.value = (parseInt(input.value, 10) || 1) + 1;
                form.submit();
            });
        });
    })();
</script>

</body>
</html>
