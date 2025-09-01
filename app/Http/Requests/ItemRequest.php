<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ItemRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kode_inventaris_barang' => [
                'required',
                'string',
                'max:50',
                'regex:/^[A-Z0-9_]+$/',
                'unique:data_barang,kode_inventaris_barang,' . $this->id,
            ],
            'nama_barang' => 'required|string|max:255',
            'kategori_id' => 'required|exists:categories,id',
            'spesifikasi' => 'required|string',
            'kelengkapan' => 'required|string',
            'tahun_perolehan' => 'required|integer|min:1900|max:' . date('Y'),
            'lokasi' => 'required|string|max:255',
            'status' => 'required|in:tersedia,dipinjam,tidak tersedia',
            'kondisi' => 'required|in:baik,rusak,sedang maintenance',
            'stok' => 'nullable|integer|min:0',
        ];
    }

    public function messages(): array
    {
        return [
            'kode_inventaris_barang.required' => 'Kode inventaris wajib diisi.',
            'kode_inventaris_barang.string' => 'Kode inventaris harus berupa teks.',
            'kode_inventaris_barang.max' => 'Kode inventaris maksimal 50 karakter.',
            'kode_inventaris_barang.regex' => 'Kode inventaris hanya boleh huruf kapital, angka, dan underscore.',
            'kode_inventaris_barang.unique' => 'Kode inventaris sudah digunakan.',

            'nama_barang.required' => 'Nama barang wajib diisi.',
            'kategori_id.required' => 'Kategori wajib dipilih.',
            'kategori_id.exists' => 'Kategori tidak valid.',
            'spesifikasi.required' => 'Spesifikasi wajib diisi.',
            'kelengkapan.required' => 'Kelengkapan wajib diisi.',
            'tahun_perolehan.required' => 'Tahun perolehan wajib diisi.',
            'tahun_perolehan.integer' => 'Tahun perolehan harus angka.',
            'tahun_perolehan.min' => 'Tahun perolehan minimal 1900.',
            'tahun_perolehan.max' => 'Tahun perolehan tidak boleh lebih dari tahun ini.',
            'lokasi.required' => 'Lokasi wajib diisi.',
            'status.required' => 'Status wajib dipilih.',
            'kondisi.required' => 'Kondisi wajib dipilih.',
        ];
    }
}
