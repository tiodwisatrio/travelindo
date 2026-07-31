<?php

namespace Modules\TentangKami\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Modules\Banner\Models\Banner;
use Modules\Keunggulan\Models\Keunggulan;
use Modules\TentangKami\Models\TentangKami;

class TentangKamiController extends Controller
{
    public function index()
    {
        $tentangKami = TentangKami::latest()->first();
        $keunggulans = Keunggulan::where('status', 1)->orderBy('urutan')->get();
        $banner = Banner::where('status', 1)->latest()->first();

        return view('tentangkami::frontend.index', compact('tentangKami', 'keunggulans', 'banner'));
    }
}
