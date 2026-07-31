<?php

namespace Modules\Header\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Header\Http\Requests\StoreHeaderRequest;
use Modules\Header\Http\Requests\UpdateHeaderRequest;
use Modules\Header\Models\Header;

class HeaderController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:header.view', only: ['index', 'show']),
            new Middleware('permission:header.create', only: ['create', 'store']),
            new Middleware('permission:header.edit', only: ['edit', 'update']),
            new Middleware('permission:header.delete', only: ['destroy']),
        ];
    }

    public function index()
    {
        $headers = Header::when(request('search'), fn ($q, $search) => $q->where('key_header', 'like', "%{$search}%"))
            ->orderBy('key_header')
            ->paginate(15)
            ->withQueryString();

        return view('header::admin.index', compact('headers'));
    }

    public function create()
    {
        return view('header::admin.create');
    }

    public function store(StoreHeaderRequest $request)
    {
        Header::create($request->validated());

        return redirect()->route('admin.headers.index')
            ->with('success', 'Header berhasil ditambahkan.');
    }

    public function edit(Header $header)
    {
        return view('header::admin.edit', compact('header'));
    }

    public function update(UpdateHeaderRequest $request, Header $header)
    {
        $header->update($request->validated());

        return redirect()->route('admin.headers.index')
            ->with('success', 'Header berhasil diperbarui.');
    }

    public function destroy(Header $header)
    {
        $header->delete();

        return redirect()->route('admin.headers.index')
            ->with('success', 'Header berhasil dihapus.');
    }
}
