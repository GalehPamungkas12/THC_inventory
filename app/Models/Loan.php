<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    // Nama tabel
    protected $table = "peminjaman_barang";
    protected $primaryKey = "id";

    // Kolom yang bisa diisi
    protected $fillable = [
        'karyawan_id',
        'user_id',
        'kode_barang',
        'status',
        'tanggal_pinjam',
        'tanggal_kembali',
        'kondisi',
        'kondisi_kembali',
    ];

    /**
     * Relasi ke User (pembuat / admin yang input)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Relasi ke Item (barang yang dipinjam)
     */
    public function item()
    {
        return $this->belongsTo(Item::class, 'kode_barang', 'kode_inventaris_barang');
    }

    /**
     * Relasi ke Karyawan (peminjam barang)
     */
    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class, 'karyawan_id', 'id');
    }

    /**
     * Scope untuk filter data sesuai role
     * - Admin & Superadmin bisa lihat semua
     * - Karyawan hanya lihat data dirinya
     */
    public function scopeByRole($query)
    {
        $user = auth()->user();

        if ($user->role === 'karyawan') {
            // hanya tampilkan data pinjamannya sendiri
            return $query->where('karyawan_id', $user->karyawan_id);
        }

        // admin/superadmin lihat semua
        return $query;
    }
}
