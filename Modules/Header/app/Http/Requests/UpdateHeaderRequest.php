<?php

namespace Modules\Header\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHeaderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('header.edit') ?? false;
    }

    /**
     * key_header sengaja tidak divalidasi di sini — kolom itu acuan yang
     * dipakai kode frontend buat mencocokkan section, jadi harus tetap
     * dikunci setelah dibuat. Karena tidak ada di rules(), key_header juga
     * otomatis tidak ikut ke $request->validated() dan tidak akan ter-update
     * walau ada yang coba kirim manual lewat request.
     */
    public function rules(): array
    {
        return [
            'tagline_header' => ['nullable', 'string', 'max:255'],
            'judul_header' => ['nullable', 'string', 'max:255'],
            'deskripsi_header' => ['nullable', 'string'],
        ];
    }
}
