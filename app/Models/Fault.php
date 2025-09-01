<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fault extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'kerusakan'; 

    // Primary key
    protected $primaryKey = 'id';

    // Kolom yang bisa diisi mass-assignment
    protected $fillable = [
        'name',
        'jenis_barang',
        'kondisi',
        'kode_barang',
    ];

    // Gunakan timestamps jika tabel punya created_at & updated_at
    public $timestamps = true;

    /**
     * Relasi ke kategori barang (jenis_barang)
     */
    public function category()
    {
        return $this->belongsTo(Category::class, 'jenis_barang', 'id');
    }

    /**
     * Relasi ke item (opsional, jika ingin akses data item)
     */
    public function item()
    {
        return $this->belongsTo(Item::class, 'kode_barang', 'kode_inventaris_barang');
    }

    /**
     * Ambil semua data, urut dari terbaru
     */
    public static function getAllData()
    {
        return self::orderBy('id', 'desc')->get();
    }

    /**
     * Cari data berdasarkan ID
     */
    public static function findById(int $id)
    {
        return self::find($id);
    }

    /**
     * Update data berdasarkan ID
     */
    public static function updateData(int $id, array $data)
    {
        return self::where('id', $id)->update($data);
    }

    /**
     * Hapus data berdasarkan ID
     */
    public static function deleteById(int $id)
    {
        return self::where('id', $id)->delete();
    }
}
