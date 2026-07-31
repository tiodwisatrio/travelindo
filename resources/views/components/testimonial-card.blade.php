@props(['testimonial'])

<div class="flex gap-1 mb-4">
    @for ($i = 0; $i < 5; $i++)
        <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.958a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.367 2.447a1 1 0 00-.363 1.118l1.287 3.957c.3.922-.755 1.688-1.538 1.118l-3.367-2.446a1 1 0 00-1.176 0l-3.367 2.446c-.783.57-1.838-.196-1.538-1.118l1.287-3.957a1 1 0 00-.364-1.118L2.113 9.385c-.783-.57-.38-1.81.588-1.81h4.163a1 1 0 00.95-.69l1.286-3.958z"/>
        </svg>
    @endfor
</div>
<p class="text-slate-600 text-base leading-relaxed mb-6">{{ $testimonial->testimonial_deskripsi }}</p>
<div class="mt-auto flex items-center gap-3">
    <div class="w-11 h-11 rounded-full overflow-hidden bg-slate-200 flex-shrink-0">
        @if ($testimonial->testimonial_image)
            <img src="{{ Storage::url($testimonial->testimonial_image) }}" alt="{{ $testimonial->testimonial_nama }}" class="w-full h-full object-cover" loading="lazy" decoding="async">
        @endif
    </div>
    <div>
        <p class="text-slate-900 font-semibold text-sm">{{ $testimonial->testimonial_nama }}</p>
        @if ($testimonial->testimonial_jabatan)
            <p class="text-slate-500 text-sm">{{ $testimonial->testimonial_jabatan }}</p>
        @endif
    </div>
</div>
