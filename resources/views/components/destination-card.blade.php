@props(['destination', 'delay' => 0])

<div class="reveal h-full flex flex-col bg-white rounded-3xl shadow-[0_4px_24px_rgba(15,23,42,0.08)] overflow-hidden" style="transition-delay: {{ $delay }}s">
    <div class="">
        <div class="relative aspect-[4/3] overflow-hidden bg-slate-100">
            @if ($destination->gambar_destinasi)
                <img src="{{ Storage::url($destination->gambar_destinasi) }}"
                     alt="{{ $destination->nama_destinasi }}"
                     class="w-full h-full object-cover" loading="lazy" decoding="async">
            @endif

            @if ($destination->rating_destinasi)
                <span class="absolute top-3 right-3 inline-flex items-center gap-1 bg-white/80 backdrop-blur px-3 py-1.5 rounded-full text-sm font-semibold text-slate-800">
                    <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.958a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.367 2.447a1 1 0 00-.363 1.118l1.287 3.957c.3.922-.755 1.688-1.538 1.118l-3.367-2.446a1 1 0 00-1.176 0l-3.367 2.446c-.783.57-1.838-.196-1.538-1.118l1.287-3.957a1 1 0 00-.364-1.118L2.113 9.385c-.783-.57-.38-1.81.588-1.81h4.163a1 1 0 00.95-.69l1.286-3.958z"/>
                    </svg>
                    {{ $destination->rating_destinasi }}
                </span>
            @endif
        </div>
    </div>

    <div class="px-5 pb-5 flex flex-col flex-1 py-5">
        @if ($destination->daerah_destinasi)
            <p class="text-slate-400 text-xs truncate mb-1">{{ Str::limit(strip_tags($destination->daerah_destinasi), 30) }}</p>
        @endif

        <h3 class="text-slate-900 text-xl font-bold mb-2">{{ $destination->nama_destinasi }}</h3>

        @if ($destination->deskripsi_destinasi)
            <p class="text-slate-500 text-sm leading-relaxed mb-4">
                {{ Str::limit(strip_tags($destination->deskripsi_destinasi), 90) }}
            </p>
        @endif

        <div class="mt-auto flex items-center justify-between gap-3 rounded-2xl py-3">
            <p class="text-slate-900 font-bold text-base sm:text-lg whitespace-nowrap">
                Rp {{ number_format($destination->harga_destinasi, 0, ',', '.') }}
            </p>
            <a href="{{ route('destinations.show', $destination) }}"
               class="inline-flex items-center bg-[#5D50C6] hover:bg-[#4A40A0] text-white text-sm font-medium px-5 py-2.5 rounded-full transition-colors duration-200">
                See More<span class="sr-only"> {{ $destination->nama_destinasi }}</span>
            </a>
            <!-- <span class="flex-shrink-0 inline-flex items-center justify-center bg-[#5D50C6] text-white text-sm font-medium px-5 py-2.5 rounded-full">
                See More
            </span> -->
        </div>
    </div>
</div>
