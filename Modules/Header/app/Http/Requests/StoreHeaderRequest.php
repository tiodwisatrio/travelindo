<?php

namespace Modules\Header\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreHeaderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('header.create') ?? false;
    }

    public function rules(): array
    {
        return [
            'key_header' => [
                'required', 'string', 'max:255', 'alpha_dash',
                Rule::unique('headers', 'key_header')->whereNull('deleted_at'),
            ],
            'tagline_header' => ['nullable', 'string', 'max:255'],
            'judul_header' => ['nullable', 'string', 'max:255'],
            'deskripsi_header' => ['nullable', 'string'],
        ];
    }
}
