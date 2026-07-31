<?php

namespace Modules\Testimonial\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTestimonialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('testimonial.create') ?? false;
    }

    public function rules(): array
    {
        return [
            'testimonial_nama' => ['required', 'string', 'max:255'],
            'testimonial_deskripsi' => ['required', 'string'],
            'testimonial_image' => ['nullable', 'image', 'max:2048'],
            'testimonial_jabatan' => ['nullable', 'string', 'max:255'],
            'urutan' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', 'in:0,1'],
        ];
    }
}
