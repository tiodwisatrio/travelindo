<?php

namespace Modules\Product\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('product.create') ?? false;
    }

    public function rules(): array
    {
        return [
            'nama_product' => ['required', 'string', 'max:255'],
            'deskripsi_product' => ['required', 'string'],
            'harga_product' => ['required', 'integer'],
            'image_product' => ['nullable', 'image', 'max:2048'],
            'tipe_product' => ['nullable', 'string', 'max:255'],
            'urutan' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', 'in:0,1'],
        ];
    }
}
