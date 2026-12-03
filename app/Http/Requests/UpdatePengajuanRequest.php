<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePengajuanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'berkas' => [
                'required',
                'file',
                'mimes:pdf',
                'mimetypes:application/pdf',
                'max:10240',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'berkas.required' =>
                'Dokumen PDF wajib diunggah.',

            'berkas.file' =>
                'Dokumen yang diunggah tidak valid.',

            'berkas.mimes' =>
                'Dokumen harus berformat PDF.',

            'berkas.mimetypes' =>
                'File yang diunggah harus berupa PDF.',

            'berkas.max' =>
                'Ukuran dokumen maksimal 10 MB.',
        ];
    }
}
