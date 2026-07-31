@extends('layouts.admin')

@section('title', 'Edit Tentang Kami')

@section('header')
    <h1 class="text-lg font-semibold text-slate-800">Edit Tentang Kami</h1>
@endsection

@section('content')
    <div>
        <div class="bg-card rounded-xl shadow-card border border-border p-6">
            <form method="POST" action="{{ route('admin.tentang-kamis.update', $tentangKami) }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Judul Tentang <span class="text-danger">*</span></label>
                        <x-admin.input-text name="judul_tentang" :value="old('judul_tentang', $tentangKami->judul_tentang)" placeholder="Judul Tentang" />
                        @error('judul_tentang') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Deskripsi Tentang <span class="text-danger">*</span></label>
                        <x-admin.rich-editor name="deskripsi_tentang" :value="$tentangKami->deskripsi_tentang" />
                        @error('deskripsi_tentang') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Image Tentang <span class="text-danger">*</span></label>
                        @if ($tentangKami->image_tentang)<div class="mb-3"><img src="{{ Storage::url($tentangKami->image_tentang) }}" class="h-24 w-auto rounded-lg object-cover border border-border"></div>@endif
                        <x-admin.file-upload name="image_tentang" hint="Biarkan kosong jika tidak ingin mengubah. Maks. 2MB" accept="image/*" :preview="true" />
                        @error('image_tentang') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Statistik 1 Tentang <span class="text-slate-400 font-normal">(opsional)</span></label>
                        <x-admin.input-text name="statistik_1_tentang" :value="old('statistik_1_tentang', $tentangKami->statistik_1_tentang)" placeholder="Statistik 1 Tentang" />
                        @error('statistik_1_tentang') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Statistik 2 Tentang <span class="text-slate-400 font-normal">(opsional)</span></label>
                        <x-admin.input-text name="statistik_2_tentang" :value="old('statistik_2_tentang', $tentangKami->statistik_2_tentang)" placeholder="Statistik 2 Tentang" />
                        @error('statistik_2_tentang') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Statistik 3 Tentang <span class="text-slate-400 font-normal">(opsional)</span></label>
                        <x-admin.input-text name="statistik_3_tentang" :value="old('statistik_3_tentang', $tentangKami->statistik_3_tentang)" placeholder="Statistik 3 Tentang" />
                        @error('statistik_3_tentang') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Statistik 4 Tentang <span class="text-slate-400 font-normal">(opsional)</span></label>
                        <x-admin.input-text name="statistik_4_tentang" :value="old('statistik_4_tentang', $tentangKami->statistik_4_tentang)" placeholder="Statistik 4 Tentang" />
                        @error('statistik_4_tentang') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                    </div>

                <div class="flex items-center gap-3 pt-2">
                    <x-admin.button type="submit">Perbarui</x-admin.button>
                    <a href="{{ route('admin.tentang-kamis.index') }}">
                        <x-admin.button type="button" variant="outline">Batal</x-admin.button>
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
