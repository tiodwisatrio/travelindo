@extends('layouts.admin')

@section('title', 'Edit Doctor')

@section('header')
    <h1 class="text-lg font-semibold text-slate-800">Edit Doctor</h1>
@endsection

@section('content')
    <div>
        <div class="bg-card rounded-xl shadow-card border border-border p-6">
            <form method="POST" action="{{ route('admin.doctors.update', $doctor) }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Dokter <span class="text-danger">*</span></label>
                        <x-admin.input-text name="nama_dokter" :value="old('nama_dokter', $doctor->nama_dokter)" placeholder="Nama Dokter" />
                        @error('nama_dokter') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Jabatan Dokter <span class="text-danger">*</span></label>
                        <x-admin.input-text name="jabatan_dokter" :value="old('jabatan_dokter', $doctor->jabatan_dokter)" placeholder="Jabatan Dokter" />
                        @error('jabatan_dokter') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Deskripsi Dokter <span class="text-slate-400 font-normal">(opsional)</span></label>
                        <x-admin.textarea name="deskripsi_dokter">{{ old('deskripsi_dokter', $doctor->deskripsi_dokter) }}</x-admin.textarea>
                        @error('deskripsi_dokter') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Image Dokter <span class="text-danger">*</span></label>
                        @if ($doctor->image_dokter)<div class="mb-3"><img src="{{ Storage::url($doctor->image_dokter) }}" class="h-24 w-auto rounded-lg object-cover border border-border"></div>@endif
                        <x-admin.file-upload name="image_dokter" hint="Biarkan kosong jika tidak ingin mengubah. Maks. 2MB" accept="image/*" :preview="true" />
                        @error('image_dokter') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                    </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Urutan</label>
                <x-admin.input-number name="urutan" :value="old('urutan', $doctor->urutan)" min="0" />
                @error('urutan') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Status <span class="text-danger">*</span></label>
                <x-admin.select name="status" :options="['1' => 'Aktif', '0' => 'Nonaktif']" :selected="old('status', (string) $doctor->status)" />
                @error('status') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
            </div>

                <div class="flex items-center gap-3 pt-2">
                    <x-admin.button type="submit">Perbarui</x-admin.button>
                    <a href="{{ route('admin.doctors.index') }}">
                        <x-admin.button type="button" variant="outline">Batal</x-admin.button>
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
