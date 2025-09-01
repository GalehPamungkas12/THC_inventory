<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // Nama tabel
    protected $table = 'users';

    // Primary key tabel
    protected $primaryKey = 'id';

    // Field yang boleh diisi
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'google_id',
        'facebook_id',
        'email_verified_at', // Tambahkan jika field ini ada di database
    ];

    // Field yang disembunyikan saat serialisasi
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Cast tipe data
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Ambil semua data user terbaru
    public function getAllData()
    {
        return self::latest()->get();
    }

    // Cari user berdasarkan ID
    public function findById($id)
    {
        return self::find($id);
    }

    // Update data user
    public function updateData($id, array $data)
    {
        return self::where('id', $id)->update($data);
    }

    // Hapus user
    public function deleteById($id)
    {
        return self::where('id', $id)->delete();
    }

    // Ambil satu user
    public function getDataById($id)
    {
        return self::find($id);
    }
}
