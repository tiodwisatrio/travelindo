<?php

namespace Modules\Destination\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Destination\Http\Requests\StoreDestinationRequest;
use Modules\Destination\Http\Requests\UpdateDestinationRequest;
use Modules\Destination\Models\Destination;
use Modules\Destination\Services\DestinationService;

class DestinationController extends Controller implements HasMiddleware
{
    public function __construct(private DestinationService $service) {}

    public static function middleware(): array
    {
        return [
            new Middleware('permission:destination.view', only: ['index', 'show']),
            new Middleware('permission:destination.create', only: ['create', 'store']),
            new Middleware('permission:destination.edit', only: ['edit', 'update']),
            new Middleware('permission:destination.delete', only: ['destroy']),
        ];
    }

    public function index()
    {
        $destinations = Destination::when(request('search'), fn ($q, $search) => $q->where('nama_destinasi', 'like', "%{$search}%"))
            ->orderBy('urutan')->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view('destination::admin.index', compact('destinations'));
    }

    public function create()
    {
        return view('destination::admin.create');
    }

    public function store(StoreDestinationRequest $request)
    {
        $this->service->store(
            $request->safe()->except(['gambar_destinasi']),
            [
                'gambar_destinasi' => $request->file('gambar_destinasi'),
            ]
        );

        return redirect()->route('admin.destinations.index')
            ->with('success', 'Destination berhasil ditambahkan.');
    }

    public function edit(Destination $destination)
    {
        return view('destination::admin.edit', compact('destination'));
    }

    public function update(UpdateDestinationRequest $request, Destination $destination)
    {
        $this->service->update(
            $destination,
            $request->safe()->except(['gambar_destinasi']),
            [
                'gambar_destinasi' => $request->file('gambar_destinasi'),
            ]
        );

        return redirect()->route('admin.destinations.index')
            ->with('success', 'Destination berhasil diperbarui.');
    }

    public function destroy(Destination $destination)
    {
        $this->service->destroy($destination);

        return redirect()->route('admin.destinations.index')
            ->with('success', 'Destination berhasil dihapus.');
    }
}
