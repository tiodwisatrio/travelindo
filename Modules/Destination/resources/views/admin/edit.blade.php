@extends('layouts.admin')

@section('title', 'Edit Destination')

@section('header')
    <h1 class="text-lg font-semibold text-slate-800">Edit Destination</h1>
@endsection

@section('content')
    <div>
        <div class="bg-card rounded-xl shadow-card border border-border p-6">
            <form method="POST" action="{{ route('admin.destinations.update', $destination) }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Destinasi <span class="text-danger">*</span></label>
                        <x-admin.input-text name="nama_destinasi" :value="old('nama_destinasi', $destination->nama_destinasi)" placeholder="Nama Destinasi" />
                        @error('nama_destinasi') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Deskripsi Destinasi <span class="text-danger">*</span></label>
                        <x-admin.rich-editor name="deskripsi_destinasi" :value="$destination->deskripsi_destinasi" />
                        @error('deskripsi_destinasi') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Daerah Destinasi <span class="text-danger">*</span></label>
                        <x-admin.textarea name="daerah_destinasi">{{ old('daerah_destinasi', $destination->daerah_destinasi) }}</x-admin.textarea>
                        @error('daerah_destinasi') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Harga Destinasi <span class="text-danger">*</span></label>
                        <x-admin.input-number name="harga_destinasi" :value="old('harga_destinasi', $destination->harga_destinasi)" />
                        @error('harga_destinasi') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Gambar Destinasi <span class="text-danger">*</span></label>
                        @if ($destination->gambar_destinasi)<div class="mb-3"><img src="{{ Storage::url($destination->gambar_destinasi) }}" class="h-24 w-auto rounded-lg object-cover border border-border"></div>@endif
                        <x-admin.file-upload name="gambar_destinasi" hint="Biarkan kosong jika tidak ingin mengubah. Maks. 2MB" accept="image/*" :preview="true" />
                        @error('gambar_destinasi') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Rating Destinasi <span class="text-slate-400 font-normal">(opsional)</span></label>
                        <x-admin.input-text name="rating_destinasi" :value="old('rating_destinasi', $destination->rating_destinasi)" placeholder="Rating Destinasi" />
                        @error('rating_destinasi') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                    </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Urutan</label>
                <x-admin.input-number name="urutan" :value="old('urutan', $destination->urutan)" min="0" />
                @error('urutan') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Status <span class="text-danger">*</span></label>
                <x-admin.select name="status" :options="['1' => 'Aktif', '0' => 'Nonaktif']" :selected="old('status', (string) $destination->status)" />
                @error('status') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
            </div>

                <div class="flex items-center gap-3 pt-2">
                    <x-admin.button type="submit">Perbarui</x-admin.button>
                    <a href="{{ route('admin.destinations.index') }}">
                        <x-admin.button type="button" variant="outline">Batal</x-admin.button>
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
