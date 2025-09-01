<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class Fault extends FormRequest
{
    /**
     * Tentukan apakah user berhak mengirim request ini.
     */
    public function authorize(): bool
    {
        // Set true supaya semua user yang sudah login bisa mengirim
        return true;
    }

    /**
     * Aturan validasi untuk request ini.
     */
    public function rules(): array
    {
        return [
            // Pastikan kode_barang wajib diisi dan ada di tabel data_barang
            'kode_barang' => 'required|exists:data_barang,kode_inventaris_barang',
        ];
    }

    /**
     * Pesan kustom untuk validasi.
     */
    public function messages(): array
    {
        return [
            'kode_barang.required' => 'Kode Barang wajib diisi.',
            'kode_barang.exists'   => 'Kode Barang tidak ditemukan di database.',
        ];
    }

    /**
     * Nama atribut kustom untuk pesan error.
     */
    public function attributes(): array
    {
        return [
            'kode_barang' => 'Kode Barang',
        ];
    }

    /**
     * Optional: handle failed validation jika mau pakai redirect custom.
     */
    /*
    protected function failedValidation(\Illuminate\Contracts\Validation\Validator $validator)
    {
        throw new \Illuminate\Validation\ValidationException($validator, response()->json([
            'status' => 'error',
            'errors' => $validator->errors()
        ], 422));
    }
    */
}
