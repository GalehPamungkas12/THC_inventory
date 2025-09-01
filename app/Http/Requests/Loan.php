<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class Loan extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'email_karyawan' => 'required|email|exists:karyawan,email',
            'kode_barang'    => 'required|array',
            'kode_barang.*'  => 'exists:data_barang,kode_inventaris_barang',
            'tanggal_mulai'  => 'required|date',
            'tanggal_kembali'=> 'required|date|after_or_equal:tanggal_mulai',
        ];
    }

    public function messages()
    {
        return [
            'email_karyawan.required' => 'Email peminjam wajib diisi',
            'email_karyawan.email'    => 'Format email tidak valid',
            'email_karyawan.exists'   => 'Email peminjam tidak ditemukan',
            'kode_barang.required'    => 'Pilih minimal satu barang',
            'kode_barang.*.exists'    => 'Kode barang tidak valid',
            'tanggal_mulai.required'  => 'Tanggal pinjam wajib diisi',
            'tanggal_kembali.required'=> 'Tanggal kembali wajib diisi',
            'tanggal_kembali.after_or_equal' => 'Tanggal kembali harus sama atau lebih besar dari tanggal pinjam',
        ];
    }
}
