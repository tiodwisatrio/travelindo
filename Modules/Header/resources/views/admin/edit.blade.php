@extends('layouts.admin')

@section('title', 'Edit Header')

@section('header')
    <h1 class="text-lg font-semibold text-slate-800">Edit Header</h1>
@endsection

@section('content')
    <div>
        <div class="bg-card rounded-xl shadow-card border border-border p-6">
            <form method="POST" action="{{ route('admin.headers.update', $header) }}" class="space-y-5">
                @csrf
                @method('PUT')

                <x-admin.input-text
                    label="Key"
                    name="key_header"
                    :value="$header->key_header"
                    hint="Key tidak bisa diubah — dipakai kode frontend untuk mencocokkan section ini."
                    disabled
                />

                <x-admin.input-text
                    label="Tagline"
                    name="tagline_header"
                    :value="old('tagline_header', $header->tagline_header)"
                    placeholder="mis. Got Questions?"
                />

                <x-admin.input-text
                    label="Judul"
                    name="judul_header"
                    :value="old('judul_header', $header->judul_header)"
                    placeholder="mis. Frequently Asked Questions"
                />

                <x-admin.textarea
                    label="Deskripsi"
                    name="deskripsi_header"
                    placeholder="Deskripsi singkat (opsional)"
                >{{ old('deskripsi_header', $header->deskripsi_header) }}</x-admin.textarea>

                <div class="flex items-center gap-3 pt-2">
                    <x-admin.button type="submit">Perbarui</x-admin.button>
                    <a href="{{ route('admin.headers.index') }}">
                        <x-admin.button type="button" variant="outline">Batal</x-admin.button>
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
