<?php

namespace Modules\Doctor\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDoctorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('doctor.create') ?? false;
    }

    public function rules(): array
    {
        return [
            'nama_dokter' => ['required', 'string', 'max:255'],
            'jabatan_dokter' => ['required', 'string', 'max:255'],
            'deskripsi_dokter' => ['nullable', 'string'],
            'image_dokter' => ['nullable', 'image', 'max:2048'],
            'urutan' => ['nullable', 'integer', 'min:0'],
            'status' => ['required', 'in:0,1'],
        ];
    }
}
