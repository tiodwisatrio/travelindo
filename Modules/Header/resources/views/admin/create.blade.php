@extends('layouts.admin')

@section('title', 'Tambah Header')

@section('header')
    <h1 class="text-lg font-semibold text-slate-800">Tambah Header</h1>
@endsection

@section('content')
    <div>
        <div class="bg-card rounded-xl shadow-card border border-border p-6">
            <form method="POST" action="{{ route('admin.headers.store') }}" class="space-y-5">
                @csrf

                <x-admin.input-text
                    label="Key"
                    name="key_header"
                    :value="old('key_header')"
                    placeholder="mis. faq, layanan, keunggulan"
                    hint="Penanda unik yang dicocokkan oleh kode frontend untuk menentukan section ini muncul di mana. Tidak bisa diubah lagi setelah disimpan — pastikan sudah benar."
                    required
                />

                <x-admin.input-text
                    label="Tagline"
                    name="tagline_header"
                    :value="old('tagline_header')"
                    placeholder="mis. Got Questions?"
                />

                <x-admin.input-text
                    label="Judul"
                    name="judul_header"
                    :value="old('judul_header')"
                    placeholder="mis. Frequently Asked Questions"
                />

                <x-admin.textarea
                    label="Deskripsi"
                    name="deskripsi_header"
                    placeholder="Deskripsi singkat (opsional)"
                >{{ old('deskripsi_header') }}</x-admin.textarea>

                <div class="flex items-center gap-3 pt-2">
                    <x-admin.button type="submit">Simpan</x-admin.button>
                    <a href="{{ route('admin.headers.index') }}">
                        <x-admin.button type="button" variant="outline">Batal</x-admin.button>
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
