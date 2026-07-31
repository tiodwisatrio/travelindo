<?php

namespace Modules\TentangKami\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\TentangKami\Models\TentangKami;

class TentangKamiService
{
    /**
     * @param  array<string, ?UploadedFile>  $files
     */
    public function store(array $data, array $files = []): TentangKami
    {
        $data = $this->handleUploads($data, $files);

        return TentangKami::create($data);
    }

    /**
     * @param  array<string, ?UploadedFile>  $files
     */
    public function update(TentangKami $tentangKami, array $data, array $files = []): void
    {
        foreach ($files as $field => $file) {
            if ($file && $tentangKami->{$field}) {
                Storage::disk('public')->delete($tentangKami->{$field});
            }
        }

        $data = $this->handleUploads($data, $files);

        $tentangKami->update($data);
    }

    public function destroy(TentangKami $tentangKami): void
    {
        foreach (['image_tentang'] as $field) {
            if ($tentangKami->{$field}) {
                Storage::disk('public')->delete($tentangKami->{$field});
            }
        }

        $tentangKami->delete();
    }

    /**
     * @param  array<string, ?UploadedFile>  $files
     */
    private function handleUploads(array $data, array $files): array
    {
        foreach ($files as $field => $file) {
            if ($file) {
                $data[$field] = $file->store('tentang_kamis', 'public');
            }
        }

        return $data;
    }
}
