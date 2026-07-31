@extends('layouts.admin')

@section('title', 'Tentang Kami')

@section('header')
    <h1 class="text-lg font-semibold text-slate-800">Tentang Kami</h1>
@endsection

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-6">
        <x-admin.search :action="route('admin.tentang-kamis.index')" placeholder="Cari Tentang Kami..." />
        @can('tentang-kami.create')
            <a href="{{ route('admin.tentang-kamis.create') }}">
                <x-admin.button>+ Tambah Tentang Kami</x-admin.button>
            </a>
        @endcan
    </div>

    <div class="bg-card rounded-xl shadow-card border border-border overflow-hidden">
        <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-border bg-slate-50">
                    <th class="text-left px-6 py-3 font-semibold text-slate-600">No</th>
                    <th class="text-left px-6 py-3 font-semibold text-slate-600">Judul Tentang</th>
                    <th class="text-left px-6 py-3 font-semibold text-slate-600">Deskripsi Tentang</th>
                    <th class="text-left px-6 py-3 font-semibold text-slate-600">Image Tentang</th>
                    <th class="text-left px-6 py-3 font-semibold text-slate-600">Statistik 1 Tentang</th>
                    <th class="text-left px-6 py-3 font-semibold text-slate-600">Statistik 2 Tentang</th>
                    <th class="text-left px-6 py-3 font-semibold text-slate-600">Statistik 3 Tentang</th>
                    <th class="text-left px-6 py-3 font-semibold text-slate-600">Statistik 4 Tentang</th>
                    <th class="text-right px-6 py-3 font-semibold text-slate-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @forelse ($tentangKamis as $tentangKami)
                    <tr class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-3 text-slate-400">{{ $loop->iteration }}</td>
                        <td class="px-6 py-3 text-slate-800">{{ $tentangKami->judul_tentang }}</td>
                        <td class="px-6 py-3 text-slate-500">{{ Str::limit(strip_tags($tentangKami->deskripsi_tentang), 50) }}</td>
                        <td class="px-6 py-3">@if ($tentangKami->image_tentang)<img src="{{ Storage::url($tentangKami->image_tentang) }}" class="w-10 h-10 rounded-lg object-cover border border-border">@else<span class="text-slate-300">—</span>@endif</td>
                        <td class="px-6 py-3 text-slate-800">{{ $tentangKami->statistik_1_tentang }}</td>
                        <td class="px-6 py-3 text-slate-800">{{ $tentangKami->statistik_2_tentang }}</td>
                        <td class="px-6 py-3 text-slate-800">{{ $tentangKami->statistik_3_tentang }}</td>
                        <td class="px-6 py-3 text-slate-800">{{ $tentangKami->statistik_4_tentang }}</td>
                        <td class="px-6 py-3">
                            <div class="flex items-center justify-end gap-2">
                                @can('tentang-kami.edit')
                                    <a href="{{ route('admin.tentang-kamis.edit', $tentangKami) }}">
                                        <x-admin.button variant="outline" size="sm">Edit</x-admin.button>
                                    </a>
                                @endcan
                                @can('tentang-kami.delete')
                                    <form method="POST" action="{{ route('admin.tentang-kamis.destroy', $tentangKami) }}"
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
                        <td colspan="9" class="px-6 py-12 text-center text-slate-400">
                            Belum ada data.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        </div>

        @if ($tentangKamis->hasPages())
            <div class="px-6 py-4 border-t border-border">
                {{ $tentangKamis->links() }}
            </div>
        @endif
    </div>
@endsection
