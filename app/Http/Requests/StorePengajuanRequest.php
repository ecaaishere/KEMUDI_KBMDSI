<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePengajuanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // belum ada login; nanti batasi sesuai peran
    }

    public function rules(): array
    {
        return [
            'tipe' => [
                'required',
                Rule::in(['lpj', 'lak']),
            ],

            // Validasi Program Kerja berdasarkan data di database
            'program_kerja' => [
                'required',
                Rule::exists('program_kerja', 'nama'),
            ],

            'tanggal_pelaksanaan' => [
                'required',
                'date',
            ],

            'ketua' => [
                'required',
                'string',
                'max:120',
            ],

            'berkas' => [
                'required',
                'file',
                'mimes:pdf',
                'max:25600',
            ],

            'keterangan' => [
                'nullable',
                'string',
                'max:2000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'tipe.required' => 'Pilih tipe instrumen dokumen.',
            'tipe.in' => 'Tipe instrumen tidak valid.',

            'program_kerja.required' => 'Pilih program kerja.',
            'program_kerja.exists' => 'Program kerja tidak terdaftar.',

            'tanggal_pelaksanaan.required' => 'Tanggal pelaksanaan wajib diisi.',
            'tanggal_pelaksanaan.date' => 'Format tanggal tidak valid.',

            'ketua.required' => 'Ketua pelaksana / NIM wajib diisi.',
            'ketua.max' => 'Maksimal 120 karakter.',

            'berkas.required' => 'Berkas laporan (PDF) wajib diunggah.',
            'berkas.file' => 'Berkas gagal diunggah.',
            'berkas.mimes' => 'Berkas harus berformat PDF.',
            'berkas.max' => 'Ukuran berkas maksimal 25 MB.',
            'berkas.uploaded' => 'Berkas gagal diunggah (cek batas upload_max_filesize di php.ini).',

            'keterangan.max' => 'Maksimal 2000 karakter.',
        ];
    }
}
