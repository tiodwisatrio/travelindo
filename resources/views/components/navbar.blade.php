{{-- Navbar --}}
<nav id="site-navbar" class="fixed top-0 inset-x-0 z-[60] bg-white">
    <div class="px-6 sm:px-10 lg:px-16 xl:px-20 py-4 md:py-6 flex items-center justify-between max-w-[100rem] mx-auto relative z-50">
        <a href="{{ url('/') }}" class="flex items-center gap-2">
            @if ($siteSetting->logo_atas)
                <img src="{{ Storage::url($siteSetting->logo_atas) }}"
                     alt="{{ $siteSetting->app_name }}"
                     width="32" height="32"
                     class="h-6 md:h-8 w-auto object-contain rounded-full">
            @elseif ($siteSetting->icon)
                <img src="{{ Storage::url($siteSetting->icon) }}"
                     alt="{{ $siteSetting->app_name }}"
                     width="28" height="28"
                     class="h-7 w-7 object-contain rounded">
            @endif
            <span class="text-sm md:text-base font-semibold text-slate-900">{{ $siteSetting->app_name }}</span>
        </a>

        @php
            $navLinks = [
                ['label' => 'Home', 'href' => '/', 'active' => request()->is('/')],
                ['label' => 'About', 'href' => route('tentang-kami'), 'active' => request()->routeIs('tentang-kami')],
                ['label' => 'Destinations', 'href' => '/destinations', 'active' => request()->is('destinations') || request()->is('destinations/*')],
                ['label' => 'Contact', 'href' => route('kontak'), 'active' => request()->routeIs('kontak')],
            ];
        @endphp
        <div class="hidden md:flex items-center gap-12 absolute inset-y-0 left-1/2 -translate-x-1/2">
            @foreach ($navLinks as $navLink)
                <a href="{{ $navLink['href'] }}"
                   class="text-sm transition-colors {{ $navLink['active'] ? 'font-semibold text-slate-900' : 'font-medium text-slate-500 hover:text-slate-900' }}">
                    {{ $navLink['label'] }}
                </a>
            @endforeach
        </div>

        {{-- Login (desktop) --}}
        <div class="hidden md:flex items-center">
            <a href="{{ route('login') }}"
               class="inline-flex items-center bg-[#5D50C6] hover:bg-[#4A40A0] text-white text-sm font-medium px-6 py-2.5 rounded-full transition-colors duration-200">
                Login
            </a>
        </div>

        {{-- Hamburger (mobile) --}}
        <div class="flex md:hidden items-center gap-1">
            <button
                id="nav-hamburger-btn"
                type="button"
                class="p-3 -mr-3 text-slate-900"
                aria-label="Buka menu"
                aria-expanded="false"
            >
                <svg id="nav-icon-open" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
                </svg>
                <svg id="nav-icon-close" class="w-6 h-6 hidden" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile full-screen menu --}}
    <div
        id="nav-mobile-panel"
        class="hidden md:hidden fixed inset-0 z-40 bg-white flex-col items-center justify-center gap-6 sm:gap-8 px-6 py-20 overflow-y-auto"
    >
        @foreach ($navLinks as $navLink)
            <a href="{{ $navLink['href'] }}"
               class="py-2 transition-colors text-3xl sm:text-4xl md:text-5xl tracking-tight {{ $navLink['active'] ? 'font-semibold text-slate-900' : 'font-normal text-slate-500 hover:text-slate-900' }}"
               style="font-family: 'Instrument Serif', serif;">
                {{ $navLink['label'] }}
            </a>
        @endforeach

        <a href="{{ route('login') }}"
           class="mt-4 inline-flex items-center bg-[#5D50C6] hover:bg-[#4A40A0] text-white text-lg font-medium px-8 py-3 rounded-full transition-colors duration-200">
            Login
        </a>
    </div>
</nav>

<style>
    #nav-mobile-panel {
        clip-path: inset(0 0 100% 0);
        transition: clip-path 0.5s cubic-bezier(0.65, 0, 0.35, 1);
    }
    #nav-mobile-panel.nav-menu-open {
        clip-path: inset(0 0 0 0);
    }
</style>

<script>
    (function () {
        var navbar = document.getElementById('site-navbar');
        if (!navbar) {
            return;
        }

        var hamburgerBtn = document.getElementById('nav-hamburger-btn');
        var iconOpen = document.getElementById('nav-icon-open');
        var iconClose = document.getElementById('nav-icon-close');
        var mobilePanel = document.getElementById('nav-mobile-panel');
        var menuAnimationMs = 500;
        var closeTimeoutId = null;

        function openMobileMenu() {
            clearTimeout(closeTimeoutId);

            mobilePanel.classList.remove('hidden');
            mobilePanel.classList.add('flex');


            void mobilePanel.offsetHeight;

            mobilePanel.classList.add('nav-menu-open');
            iconOpen.classList.add('hidden');
            iconClose.classList.remove('hidden');
            hamburgerBtn.setAttribute('aria-expanded', 'true');
            document.body.style.overflow = 'hidden';
        }

        function closeMobileMenu() {
            mobilePanel.classList.remove('nav-menu-open');
            iconOpen.classList.remove('hidden');
            iconClose.classList.add('hidden');
            hamburgerBtn.setAttribute('aria-expanded', 'false');
            document.body.style.overflow = '';

            clearTimeout(closeTimeoutId);
            closeTimeoutId = setTimeout(function () {
                mobilePanel.classList.add('hidden');
                mobilePanel.classList.remove('flex');
            }, menuAnimationMs);
        }

        hamburgerBtn.addEventListener('click', function (event) {
            event.stopPropagation();
            var isOpen = hamburgerBtn.getAttribute('aria-expanded') === 'true';
            if (isOpen) {
                closeMobileMenu();
            } else {
                openMobileMenu();
            }
        });

        mobilePanel.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', closeMobileMenu);
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth >= 768) {
                closeMobileMenu();
            }
        });
    })();

    // Dipanggil dari halaman lain (mis. tombol Add to Cart) supaya badge
    // keranjang di navbar ikut update tanpa reload halaman.
    window.updateCartBadge = function (count) {
        document.querySelectorAll('.cart-badge').forEach(function (badge) {
            badge.textContent = count > 9 ? '9+' : count;
            badge.classList.toggle('hidden', count <= 0);
        });
    };
</script>
