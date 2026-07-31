<?php

namespace Modules\Doctor\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\Doctor\Models\Doctor;

class DoctorService
{
    /**
     * @param  array<string, ?UploadedFile>  $files
     */
    public function store(array $data, array $files = []): Doctor
    {
        $data = $this->handleUploads($data, $files);

        return Doctor::create($data);
    }

    /**
     * @param  array<string, ?UploadedFile>  $files
     */
    public function update(Doctor $doctor, array $data, array $files = []): void
    {
        foreach ($files as $field => $file) {
            if ($file && $doctor->{$field}) {
                Storage::disk('public')->delete($doctor->{$field});
            }
        }

        $data = $this->handleUploads($data, $files);

        $doctor->update($data);
    }

    public function destroy(Doctor $doctor): void
    {
        foreach (['image_dokter'] as $field) {
            if ($doctor->{$field}) {
                Storage::disk('public')->delete($doctor->{$field});
            }
        }

        $doctor->delete();
    }

    /**
     * @param  array<string, ?UploadedFile>  $files
     */
    private function handleUploads(array $data, array $files): array
    {
        foreach ($files as $field => $file) {
            if ($file) {
                $data[$field] = $file->store('doctors', 'public');
            }
        }

        return $data;
    }
}
