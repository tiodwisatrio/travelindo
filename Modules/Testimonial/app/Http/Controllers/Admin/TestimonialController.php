<?php

namespace Modules\Testimonial\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Testimonial\Http\Requests\StoreTestimonialRequest;
use Modules\Testimonial\Http\Requests\UpdateTestimonialRequest;
use Modules\Testimonial\Models\Testimonial;
use Modules\Testimonial\Services\TestimonialService;

class TestimonialController extends Controller implements HasMiddleware
{
    public function __construct(private TestimonialService $service) {}

    public static function middleware(): array
    {
        return [
            new Middleware('permission:testimonial.view', only: ['index', 'show']),
            new Middleware('permission:testimonial.create', only: ['create', 'store']),
            new Middleware('permission:testimonial.edit', only: ['edit', 'update']),
            new Middleware('permission:testimonial.delete', only: ['destroy']),
        ];
    }

    public function index()
    {
        $testimonials = Testimonial::when(request('search'), fn ($q, $search) => $q->where('testimonial_nama', 'like', "%{$search}%"))
            ->orderBy('urutan')->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        return view('testimonial::admin.index', compact('testimonials'));
    }

    public function create()
    {
        return view('testimonial::admin.create');
    }

    public function store(StoreTestimonialRequest $request)
    {
        $this->service->store(
            $request->safe()->except(['testimonial_image']),
            [
                'testimonial_image' => $request->file('testimonial_image'),
            ]
        );

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimonial berhasil ditambahkan.');
    }

    public function edit(Testimonial $testimonial)
    {
        return view('testimonial::admin.edit', compact('testimonial'));
    }

    public function update(UpdateTestimonialRequest $request, Testimonial $testimonial)
    {
        $this->service->update(
            $testimonial,
            $request->safe()->except(['testimonial_image']),
            [
                'testimonial_image' => $request->file('testimonial_image'),
            ]
        );

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimonial berhasil diperbarui.');
    }

    public function destroy(Testimonial $testimonial)
    {
        $this->service->destroy($testimonial);

        return redirect()->route('admin.testimonials.index')
            ->with('success', 'Testimonial berhasil dihapus.');
    }
}
