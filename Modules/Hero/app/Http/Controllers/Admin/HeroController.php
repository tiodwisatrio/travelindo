<?php

namespace Modules\Hero\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Modules\Hero\Http\Requests\StoreHeroRequest;
use Modules\Hero\Http\Requests\UpdateHeroRequest;
use Modules\Hero\Models\Hero;
use Modules\Hero\Services\HeroService;

class HeroController extends Controller implements HasMiddleware
{
    public function __construct(private HeroService $service) {}

    public static function middleware(): array
    {
        return [
            new Middleware('permission:hero.view', only: ['index', 'show']),
            new Middleware('permission:hero.create', only: ['create', 'store']),
            new Middleware('permission:hero.edit', only: ['edit', 'update']),
            new Middleware('permission:hero.delete', only: ['destroy']),
        ];
    }

    public function index()
    {
        $heroes = Hero::when(request('search'), fn ($q, $search) => $q->where('judul_hero', 'like', "%{$search}%"))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('hero::admin.index', compact('heroes'));
    }

    public function create()
    {
        return view('hero::admin.create');
    }

    public function store(StoreHeroRequest $request)
    {
        $this->service->store(
            $request->safe()->except(['image_hero']),
            [
                'image_hero' => $request->file('image_hero'),
            ]
        );

        return redirect()->route('admin.heroes.index')
            ->with('success', 'Hero berhasil ditambahkan.');
    }

    public function edit(Hero $hero)
    {
        return view('hero::admin.edit', compact('hero'));
    }

    public function update(UpdateHeroRequest $request, Hero $hero)
    {
        $this->service->update(
            $hero,
            $request->safe()->except(['image_hero']),
            [
                'image_hero' => $request->file('image_hero'),
            ]
        );

        return redirect()->route('admin.heroes.index')
            ->with('success', 'Hero berhasil diperbarui.');
    }

    public function destroy(Hero $hero)
    {
        $this->service->destroy($hero);

        return redirect()->route('admin.heroes.index')
            ->with('success', 'Hero berhasil dihapus.');
    }
}
