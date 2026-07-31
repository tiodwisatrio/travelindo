@extends('layouts.admin')

@section('title', 'Edit Product')

@section('header')
    <h1 class="text-lg font-semibold text-slate-800">Edit Product</h1>
@endsection

@section('content')
    <div>
        <div class="bg-card rounded-xl shadow-card border border-border p-6">
            <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @method('PUT')

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Nama Product <span class="text-danger">*</span></label>
                        <x-admin.input-text name="nama_product" :value="old('nama_product', $product->nama_product)" placeholder="Nama Product" />
                        @error('nama_product') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Deskripsi Product <span class="text-danger">*</span></label>
                        <x-admin.textarea name="deskripsi_product">{{ old('deskripsi_product', $product->deskripsi_product) }}</x-admin.textarea>
                        @error('deskripsi_product') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Harga Product <span class="text-danger">*</span></label>
                        <x-admin.input-number name="harga_product" :value="old('harga_product', $product->harga_product)" />
                        @error('harga_product') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Image Product <span class="text-danger">*</span></label>
                        @if ($product->image_product)<div class="mb-3"><img src="{{ Storage::url($product->image_product) }}" class="h-24 w-auto rounded-lg object-cover border border-border"></div>@endif
                        <x-admin.file-upload name="image_product" hint="Biarkan kosong jika tidak ingin mengubah. Maks. 2MB" accept="image/*" :preview="true" />
                        @error('image_product') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">Tipe Product <span class="text-slate-400 font-normal">(opsional)</span></label>
                        <x-admin.input-text name="tipe_product" :value="old('tipe_product', $product->tipe_product)" placeholder="Tipe Product" />
                        @error('tipe_product') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
                    </div>

            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Urutan</label>
                <x-admin.input-number name="urutan" :value="old('urutan', $product->urutan)" min="0" />
                @error('urutan') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">Status <span class="text-danger">*</span></label>
                <x-admin.select name="status" :options="['1' => 'Aktif', '0' => 'Nonaktif']" :selected="old('status', (string) $product->status)" />
                @error('status') <p class="mt-1 text-xs text-danger">{{ $message }}</p> @enderror
            </div>

                <div class="flex items-center gap-3 pt-2">
                    <x-admin.button type="submit">Perbarui</x-admin.button>
                    <a href="{{ route('admin.products.index') }}">
                        <x-admin.button type="button" variant="outline">Batal</x-admin.button>
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
