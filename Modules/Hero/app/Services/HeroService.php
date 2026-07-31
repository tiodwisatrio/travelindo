<?php

namespace Modules\Hero\Services;

use App\Support\ImageOptimizer;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\Hero\Models\Hero;

class HeroService
{
    /**
     * @param  array<string, ?UploadedFile>  $files
     */
    public function store(array $data, array $files = []): Hero
    {
        $data = $this->handleUploads($data, $files);

        return Hero::create($data);
    }

    /**
     * @param  array<string, ?UploadedFile>  $files
     */
    public function update(Hero $hero, array $data, array $files = []): void
    {
        foreach ($files as $field => $file) {
            if ($file && $hero->{$field}) {
                Storage::disk('public')->delete($hero->{$field});
            }
        }

        $data = $this->handleUploads($data, $files);

        $hero->update($data);
    }

    public function destroy(Hero $hero): void
    {
        if ($hero->image_hero) {
            Storage::disk('public')->delete($hero->image_hero);
        }

        $hero->delete();
    }

    /**
     * @param  array<string, ?UploadedFile>  $files
     */
    private function handleUploads(array $data, array $files): array
    {
        foreach ($files as $field => $file) {
            if ($file) {
                $data[$field] = ImageOptimizer::storeAsWebp($file, 'heroes');
            }
        }

        return $data;
    }
}
