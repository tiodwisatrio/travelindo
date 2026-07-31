<?php

namespace Modules\Layanan\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Modules\Banner\Models\Banner;
use Modules\Layanan\Models\Layanan;

class LayananController extends Controller
{
    public function index()
    {
        $layanans = Layanan::where('status', 1)
            ->orderBy('urutan')
            ->get();

        return view('layanan::frontend.index', compact('layanans'));
    }

    public function show(Layanan $layanan)
    {
        abort_unless($layanan->status === 1, 404);

        $otherLayanans = Layanan::where('status', 1)
            ->where('id', '!=', $layanan->id)
            ->orderBy('urutan')
            ->take(4)
            ->get();

        $banner = Banner::where('status', 1)->latest()->first();

        return view('layanan::frontend.show', compact('layanan', 'otherLayanans', 'banner'));
    }
}
