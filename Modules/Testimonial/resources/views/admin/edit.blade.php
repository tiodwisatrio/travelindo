@extends('layouts.admin')

@section('title', 'Edit Testimonial')

@section('header')
    <h1 class="text-lg font-semibold text-slate-800">Edit Testimonial</h1>
@endsection

@section('content')
    <div>
        <div class="bg-card rounded-xl shadow-card border border-border p-6">
            <form method="POST" action="{{ route('admin.testimonials.update', $testimonial) }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Testimonial Nama <span class="text-danger">*</span></label>
                        <x-admin.input-text name="testimonial_nama" :value="old('testimonial_nama', $testimonial->testimonial_nama)" placeholder="Testimonial Nama" />
                        @error('testimonial_nama') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Testimonial Deskripsi <span class="text-danger">*</span></label>
                        <x-admin.textarea name="testimonial_deskripsi">{{ old('testimonial_deskripsi', $testimonial->testimonial_deskripsi) }}</x-admin.textarea>
                        @error('testimonial_deskripsi') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Testimonial Image <span class="text-danger">*</span></label>
                        @if ($testimonial->testimonial_image)<div class="mb-3"><img src="{{ Storage::url($testimonial->testimonial_image) }}" class="h-24 w-auto rounded-lg object-cover border border-border"></div>@endif
                        <x-admin.file-upload name="testimonial_image" hint="Biarkan kosong jika tidak ingin mengubah. Maks. 2MB" accept="image/*" :preview="true" />
                        @error('testimonial_image') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Testimonial Jabatan <span class="text-slate-400 font-normal">(opsional)</span></label>
                        <x-admin.input-text name="testimonial_jabatan" :value="old('testimonial_jabatan', $testimonial->testimonial_jabatan)" placeholder="Testimonial Jabatan" />
                        @error('testimonial_jabatan') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                    </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Urutan</label>
                <x-admin.input-number name="urutan" :value="old('urutan', $testimonial->urutan)" min="0" />
                @error('urutan') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Status <span class="text-danger">*</span></label>
                <x-admin.select name="status" :options="['1' => 'Aktif', '0' => 'Nonaktif']" :selected="old('status', (string) $testimonial->status)" />
                @error('status') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
            </div>

                <div class="flex items-center gap-3 pt-2">
                    <x-admin.button type="submit">Perbarui</x-admin.button>
                    <a href="{{ route('admin.testimonials.index') }}">
                        <x-admin.button type="button" variant="outline">Batal</x-admin.button>
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
