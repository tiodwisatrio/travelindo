<?php

namespace Modules\TentangKami\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\TentangKami\Http\Requests\StoreTentangKamiRequest;
use Modules\TentangKami\Http\Requests\UpdateTentangKamiRequest;
use Modules\TentangKami\Models\TentangKami;
use Modules\TentangKami\Services\TentangKamiService;

class TentangKamiController extends Controller implements HasMiddleware
{
    public function __construct(private TentangKamiService $service) {}

    public static function middleware(): array
    {
        return [
            new Middleware('permission:tentang-kami.view', only: ['index', 'show']),
            new Middleware('permission:tentang-kami.create', only: ['create', 'store']),
            new Middleware('permission:tentang-kami.edit', only: ['edit', 'update']),
            new Middleware('permission:tentang-kami.delete', only: ['destroy']),
        ];
    }

    public function index()
    {
        $tentangKamis = TentangKami::when(request('search'), fn ($q, $search) => $q->where('judul_tentang', 'like', "%{$search}%"))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('tentangkami::admin.index', compact('tentangKamis'));
    }

    public function create()
    {
        return view('tentangkami::admin.create');
    }

    public function store(StoreTentangKamiRequest $request)
    {
        $this->service->store(
            $request->safe()->except(['image_tentang']),
            [
                'image_tentang' => $request->file('image_tentang'),
            ]
        );

        return redirect()->route('admin.tentang-kamis.index')
            ->with('success', 'TentangKami berhasil ditambahkan.');
    }

    public function edit(TentangKami $tentangKami)
    {
        return view('tentangkami::admin.edit', compact('tentangKami'));
    }

    public function update(UpdateTentangKamiRequest $request, TentangKami $tentangKami)
    {
        $this->service->update(
            $tentangKami,
            $request->safe()->except(['image_tentang']),
            [
                'image_tentang' => $request->file('image_tentang'),
            ]
        );

        return redirect()->route('admin.tentang-kamis.index')
            ->with('success', 'TentangKami berhasil diperbarui.');
    }

    public function destroy(TentangKami $tentangKami)
    {
        $this->service->destroy($tentangKami);

        return redirect()->route('admin.tentang-kamis.index')
            ->with('success', 'TentangKami berhasil dihapus.');
    }
}
