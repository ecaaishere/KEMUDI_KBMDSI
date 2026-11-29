<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/** Unggah ulang berkas perbaikan (hanya file PDF-nya). */
class UpdatePengajuanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'berkas' => ['required', 'file', 'mimes:pdf', 'max:25600'],
        ];
    }

    public function messages(): array
    {
        return [
            'berkas.required' => 'Pilih berkas PDF perbaikan.',
            'berkas.mimes' => 'Berkas harus berformat PDF.',
            'berkas.max' => 'Ukuran berkas maksimal 25 MB.',
            'berkas.uploaded' => 'Berkas gagal diunggah (cek batas upload_max_filesize di php.ini).',
        ];
    }
}
