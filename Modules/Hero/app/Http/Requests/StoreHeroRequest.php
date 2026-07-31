<?php

namespace Modules\Hero\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreHeroRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('hero.create') ?? false;
    }

    public function rules(): array
    {
        return [
            'judul_hero' => ['required', 'string', 'max:255'],
            'tagline_hero' => ['nullable', 'string', 'max:255'],
            'deskripsi_hero' => ['required', 'string'],
            'button_hero' => ['required', 'string', 'max:255'],
            'image_hero' => ['nullable', 'image', 'max:2048'],
            'stat1_hero' => ['nullable', 'string', 'max:255'],
            'stat2_hero' => ['nullable', 'string', 'max:255'],
            'stat3_hero' => ['nullable', 'string', 'max:255'],
        ];
    }
}
