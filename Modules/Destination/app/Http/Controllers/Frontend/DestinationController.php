<?php

namespace Modules\Destination\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Modules\Destination\Models\Destination;

class DestinationController extends Controller
{
    public function index()
    {
        $destinations = Destination::where('status', 1)
            ->orderBy('urutan')
            ->get();

        return view('destination::frontend.index', compact('destinations'));
    }

    public function show(Destination $destination)
    {
        abort_unless($destination->status === 1, 404);

        $otherDestinations = Destination::where('status', 1)
            ->where('id', '!=', $destination->id)
            ->orderBy('urutan')
            ->get();

        return view('destination::frontend.show', compact('destination', 'otherDestinations'));
    }
}
