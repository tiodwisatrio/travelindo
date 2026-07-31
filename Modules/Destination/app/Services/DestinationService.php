<?php

namespace Modules\Destination\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\Destination\Models\Destination;

class DestinationService
{
    /**
     * @param  array<string, ?UploadedFile>  $files
     */
    public function store(array $data, array $files = []): Destination
    {
        $data = $this->handleUploads($data, $files);

        return Destination::create($data);
    }

    /**
     * @param  array<string, ?UploadedFile>  $files
     */
    public function update(Destination $destination, array $data, array $files = []): void
    {
        foreach ($files as $field => $file) {
            if ($file && $destination->{$field}) {
                Storage::disk('public')->delete($destination->{$field});
            }
        }

        $data = $this->handleUploads($data, $files);

        $destination->update($data);
    }

    public function destroy(Destination $destination): void
    {
        foreach (['gambar_destinasi'] as $field) {
            if ($destination->{$field}) {
                Storage::disk('public')->delete($destination->{$field});
            }
        }

        $destination->delete();
    }

    /**
     * @param  array<string, ?UploadedFile>  $files
     */
    private function handleUploads(array $data, array $files): array
    {
        foreach ($files as $field => $file) {
            if ($file) {
                $data[$field] = $file->store('destinations', 'public');
            }
        }

        return $data;
    }
}
