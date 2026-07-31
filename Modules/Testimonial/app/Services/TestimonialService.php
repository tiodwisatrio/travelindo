<?php

namespace Modules\Testimonial\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\Testimonial\Models\Testimonial;

class TestimonialService
{
    /**
     * @param  array<string, ?UploadedFile>  $files
     */
    public function store(array $data, array $files = []): Testimonial
    {
        $data = $this->handleUploads($data, $files);

        return Testimonial::create($data);
    }

    /**
     * @param  array<string, ?UploadedFile>  $files
     */
    public function update(Testimonial $testimonial, array $data, array $files = []): void
    {
        foreach ($files as $field => $file) {
            if ($file && $testimonial->{$field}) {
                Storage::disk('public')->delete($testimonial->{$field});
            }
        }

        $data = $this->handleUploads($data, $files);

        $testimonial->update($data);
    }

    public function destroy(Testimonial $testimonial): void
    {
        foreach (['testimonial_image'] as $field) {
            if ($testimonial->{$field}) {
                Storage::disk('public')->delete($testimonial->{$field});
            }
        }

        $testimonial->delete();
    }

    /**
     * @param  array<string, ?UploadedFile>  $files
     */
    private function handleUploads(array $data, array $files): array
    {
        foreach ($files as $field => $file) {
            if ($file) {
                $data[$field] = $file->store('testimonials', 'public');
            }
        }

        return $data;
    }
}
