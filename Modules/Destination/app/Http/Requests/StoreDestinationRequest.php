<?php

namespace Modules\Destination\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDestinationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('destination.create') ?? false;
    }

    public function rules(): array
    {
        return [
            'nama_destinasi' => ['required', 'string', 'max:255'],
            'deskripsi_destinasi' => ['required', 'string'],
            'daerah_destinasi' => ['required', 'string'],
            'harga_destinasi' => ['required', 'integer'],
            'gambar_destinasi' => ['nullable', 'image', 'max:2048'],
            'rating_destinasi' => ['nullable', 'string', 'max:255'],
            'urutan' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', 'in:0,1'],
        ];
    }
}
