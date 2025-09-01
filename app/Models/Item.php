<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\User;
use App\Models\Maintenance;


/**
 * Model Item mewakili data barang inventaris.
 */
class Item extends Model
{
    use HasFactory;

    protected $table = 'data_barang';
    protected $primaryKey = 'id';

    protected $fillable = [
        'kode_inventaris_barang',
        'nama_barang',
        'kategori_id',
        'spesifikasi',
        'kelengkapan',
        'tahun_perolehan',
        'lokasi',
        'status',
        'user_id',
        'kondisi',
        'stok',
    ];

    public $timestamps = true;

    // Relasi
    public function kategori()
    {
        return $this->belongsTo(Category::class, 'kategori_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function maintenances()
    {
        return $this->hasMany(Maintenance::class, 'item_id');
    }
    /* =========================
       SCOPE QUERY
    =========================== */

    public function scopeLatestData($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    public function scopeGoodCondition($query)
    {
        return $query->where('kondisi', 'baik');
    }

    public function scopeBadCondition($query)
    {
        return $query->where('kondisi', 'rusak');
    }

    public function scopeInMaintenance($query)
    {
        return $query->where('kondisi', 'sedang maintenance');
    }

    public function scopeAvailable($query)
    {
        return $query->where('status', 'tersedia');
    }

    /* =========================
       METHOD BANTUAN CRUD
    =========================== */

    public function findById($id)
    {
        return self::find($id);
    }

    public function getDataByCode($code)
    {
        return self::where('kode_inventaris_barang', $code)->first();
    }

    public function updateData($id, array $data)
    {
        return self::where('id', $id)->update($data);
    }

    public function updateDataByCode($code, array $data)
    {
        return self::where('kode_inventaris_barang', $code)->update($data);
    }

    public function deleteById($id)
    {
        return self::where('id', $id)->delete();
    }

    public static function getWithCategory()
    {
        return self::with('kategori')->get();
    }

    public function getDataReady()
    {
        return self::where('status', 'tersedia')->get();
    }

    public function goodDataCount(): int
    {
        return self::where('kondisi', 'baik')->count();
    }

    public function badDataCount(): int
    {
        return self::where('kondisi', 'rusak')->count();
    }

    /* =========================
       METHOD KHUSUS KONDISI
    =========================== */

    /**
     * Update kondisi barang.
     *
     * @param string $condition
     * @return bool
     */
    public function setCondition(string $condition): bool
    {
        $this->kondisi = strtolower($condition);
        return $this->save();
    }

    /**
     * Tandai barang sedang maintenance dan status tidak tersedia.
     *
     * @return bool
     */
    public function markAsMaintenance(): bool
    {
        $this->status = 'tidak tersedia';
        $this->kondisi = 'sedang maintenance';
        return $this->save();
    }

    /**
     * Reset barang ke kondisi baik dan status tersedia.
     *
     * @return bool
     */
    public function markAsAvailable(): bool
    {
        $this->status = 'tersedia';
        $this->kondisi = 'baik';
        return $this->save();
    }
}
