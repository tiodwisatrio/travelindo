<?php

namespace Modules\TentangKami\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTentangKamiRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('tentang-kami.create') ?? false;
    }

    public function rules(): array
    {
        return [
            'judul_tentang' => ['required', 'string', 'max:255'],
            'deskripsi_tentang' => ['required', 'string'],
            'image_tentang' => ['nullable', 'image', 'max:2048'],
            'statistik_1_tentang' => ['nullable', 'string', 'max:255'],
            'statistik_2_tentang' => ['nullable', 'string', 'max:255'],
            'statistik_3_tentang' => ['nullable', 'string', 'max:255'],
            'statistik_4_tentang' => ['nullable', 'string', 'max:255'],
        ];
    }
}
