<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;

    // Nama tabel di database
    protected $table = 'jenis_barang';

    // Primary key tabel
    protected $primaryKey = 'id';

    // Kolom yang dapat diisi secara massal
    protected $fillable = [
        'name',
    ];

    // Jika tabel tidak memiliki kolom timestamps created_at dan updated_at
    public $timestamps = false;

    /**
     * Relasi ke Item
     * Asumsi foreign key di tabel items adalah 'jenis_barang_id'
     */
    public function items()
    {
        return $this->hasMany(Item::class, 'jenis_barang_id');
    }

    /**
     * Ambil semua data kategori terbaru
     * @return \Illuminate\Database\Eloquent\Collection
     */
    public static function getAllData()
    {
        return self::latest()->get();
    }

    /**
     * Cari data kategori berdasarkan ID
     * @param int $id
     * @return Category|null
     */
    public static function findById(int $id)
    {
        return self::find($id);
    }

    /**
     * Tambah data kategori baru
     * @param array $data
     * @return Category
     */
    public static function createData(array $data)
    {
        return self::create($data);
    }

    /**
     * Update data kategori berdasarkan ID
     * @param int $id
     * @param array $data
     * @return bool
     */
    public static function updateData(int $id, array $data)
    {
        $category = self::find($id);
        return $category ? $category->update($data) : false;
    }

    /**
     * Hapus data kategori berdasarkan ID
     * @param int $id
     * @return bool|null
     */
    public static function deleteById(int $id)
    {
        $category = self::find($id);
        return $category ? $category->delete() : false;
    }

    /**
     * Hitung total data kategori
     * @return int
     */
    public static function total()
    {
        return self::count();
    }
}
