@if (session('success') || session('error'))
    @php $isError = (bool) session('error'); @endphp
    <div class="fixed top-24 left-1/2 -translate-x-1/2 z-[95] pointer-events-none">
        <div id="flash-toast" class="flash-toast @if ($isError) flash-toast-error @endif">
            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                @if ($isError)
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12"/>
                @else
                    <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/>
                @endif
            </svg>
            <span>{{ session('success') ?? session('error') }}</span>
        </div>
    </div>

    <style>
        .flash-toast {
            display: flex;
            align-items: center;
            margin-top: 16px;
            gap: 0.6rem;
            background: #db2777;
            color: #fff;
            padding: 0.75rem 1.25rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 500;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.25);
            opacity: 0;
            transform: translateY(-18px) scale(0.92);
            transition: opacity 0.35s cubic-bezier(0.16, 1, 0.3, 1), transform 0.35s cubic-bezier(0.16, 1, 0.3, 1);
            max-width: calc(100vw - 3rem);
            width: max-content;
        }
        .flash-toast.flash-toast-error {
            background: #dc2626;
        }
        .flash-toast.flash-toast-visible {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
        .flash-toast svg {
            width: 1.1rem;
            height: 1.1rem;
            flex-shrink: 0;
        }
    </style>

    <script>
        (function () {
            var toast = document.getElementById('flash-toast');
            if (!toast) return;

            requestAnimationFrame(function () {
                requestAnimationFrame(function () {
                    toast.classList.add('flash-toast-visible');
                });
            });

            setTimeout(function () {
                toast.classList.remove('flash-toast-visible');
                setTimeout(function () { toast.remove(); }, 350);
            }, 2600);
        })();
    </script>
@endif
