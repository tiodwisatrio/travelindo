@extends('layouts.admin')

@section('title', 'Destination')

@section('header')
    <h1 class="text-lg font-semibold text-slate-800">Destination</h1>
@endsection

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <x-admin.search :action="route('admin.destinations.index')" placeholder="Cari Destination..." />
        @can('destination.create')
            <a href="{{ route('admin.destinations.create') }}">
                <x-admin.button>+ Tambah Destination</x-admin.button>
            </a>
        @endcan
    </div>

    <div class="bg-card rounded-xl shadow-card border border-border overflow-hidden">
        <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-border bg-slate-50">
                    <th class="text-left px-6 py-3 font-semibold text-slate-600">No</th>
                    <th class="text-left px-6 py-3 font-semibold text-slate-600">Nama Destinasi</th>
                    <th class="text-left px-6 py-3 font-semibold text-slate-600">Deskripsi Destinasi</th>
                    <th class="text-left px-6 py-3 font-semibold text-slate-600">Daerah Destinasi</th>
                    <th class="text-left px-6 py-3 font-semibold text-slate-600">Harga Destinasi</th>
                    <th class="text-left px-6 py-3 font-semibold text-slate-600">Gambar Destinasi</th>
                    <th class="text-left px-6 py-3 font-semibold text-slate-600">Rating Destinasi</th>
                    <th class="text-left px-6 py-3 font-semibold text-slate-600">Urutan</th>
                    <th class="text-left px-6 py-3 font-semibold text-slate-600">Status</th>
                    <th class="text-right px-6 py-3 font-semibold text-slate-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @forelse ($destinations as $destination)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-3 text-slate-400">{{ $loop->iteration }}</td>
                        <td class="px-6 py-3 text-slate-800">{{ $destination->nama_destinasi }}</td>
                        <td class="px-6 py-3 text-slate-500">{{ Str::limit(strip_tags($destination->deskripsi_destinasi), 50) }}</td>
                        <td class="px-6 py-3 text-slate-500">{{ Str::limit(strip_tags($destination->daerah_destinasi), 50) }}</td>
                        <td class="px-6 py-3 text-slate-800">{{ $destination->harga_destinasi }}</td>
                        <td class="px-6 py-3">@if ($destination->gambar_destinasi)<img src="{{ Storage::url($destination->gambar_destinasi) }}" class="w-10 h-10 rounded-lg object-cover border border-border">@else<span class="text-slate-300">—</span>@endif</td>
                        <td class="px-6 py-3 text-slate-800">{{ $destination->rating_destinasi }}</td>
                        <td class="px-6 py-3 text-slate-500">{{ $destination->urutan }}</td>
                        <td class="px-6 py-3">
                            @if ($destination->status)
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-success-light text-success-text">Aktif</span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-slate-100 text-slate-500">Nonaktif</span>
                            @endif
                        </td>
                        <td class="px-6 py-3">
                            <div class="flex items-center justify-end gap-2">
                                @can('destination.edit')
                                    <a href="{{ route('admin.destinations.edit', $destination) }}">
                                        <x-admin.button variant="outline" size="sm">Edit</x-admin.button>
                                    </a>
                                @endcan
                                @can('destination.delete')
                                    <form method="POST" action="{{ route('admin.destinations.destroy', $destination) }}"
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
                        <td colspan="10" class="px-6 py-12 text-center text-slate-400">
                            Belum ada data.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>

        @if ($destinations->hasPages())
            <div class="px-6 py-4 border-t border-border">
                {{ $destinations->links() }}
            </div>
        @endif
    </div>
@endsection
