@extends('layouts.admin')

@section('title', 'Header')

@section('header')
    <h1 class="text-lg font-semibold text-slate-800">Header</h1>
@endsection

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <x-admin.search :action="route('admin.headers.index')" placeholder="Cari Header..." />
        @can('header.create')
            <a href="{{ route('admin.headers.create') }}">
                <x-admin.button>+ Tambah Header</x-admin.button>
            </a>
        @endcan
    </div>

    <div class="bg-card rounded-xl shadow-card border border-border overflow-hidden">
        <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-border bg-slate-50">
                    <th class="text-left px-6 py-3 font-semibold text-slate-600">No</th>
                    <th class="text-left px-6 py-3 font-semibold text-slate-600">Key</th>
                    <th class="text-left px-6 py-3 font-semibold text-slate-600">Tagline</th>
                    <th class="text-left px-6 py-3 font-semibold text-slate-600">Judul</th>
                    <th class="text-right px-6 py-3 font-semibold text-slate-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @forelse ($headers as $header)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-3 text-slate-400">{{ $loop->iteration }}</td>
                        <td class="px-6 py-3">
                            <code class="text-xs bg-slate-100 text-slate-600 px-2 py-1 rounded">{{ $header->key_header }}</code>
                        </td>
                        <td class="px-6 py-3 text-slate-500">{{ $header->tagline_header ?: '—' }}</td>
                        <td class="px-6 py-3 text-slate-800">{{ $header->judul_header ?: '—' }}</td>
                        <td class="px-6 py-3">
                            <div class="flex items-center justify-end gap-2">
                                @can('header.edit')
                                    <a href="{{ route('admin.headers.edit', $header) }}">
                                        <x-admin.button variant="outline" size="sm">Edit</x-admin.button>
                                    </a>
                                @endcan
                                @can('header.delete')
                                    <form method="POST" action="{{ route('admin.headers.destroy', $header) }}"
                                        onsubmit="return confirm('Hapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <x-admin.button variant="danger" size="sm" type="submit">Hapus</x-admin.button>
                                    </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                            Belum ada data.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>

        @if ($headers->hasPages())
            <div class="px-6 py-4 border-t border-border">
                {{ $headers->links() }}
            </div>
        @endif
    </div>
@endsection
