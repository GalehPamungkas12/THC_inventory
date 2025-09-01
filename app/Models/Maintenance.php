<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Maintenance extends Model
{
    use HasFactory, SoftDeletes;

    // Nama tabel
    protected $table = 'maintenances';

    // Kolom yang boleh diisi massal
    protected $fillable = [
        'item_id',
        'title',
        'description',
        'vendor_name',
        'start_date',
        'end_date',
    ];

    // Kolom tanggal
    protected $dates = [
        'start_date',
        'end_date',
        'created_at',
        'updated_at',
        'deleted_at', // untuk soft delete
    ];

    /**
     * Relasi ke tabel items
     * Satu maintenance hanya untuk satu barang
     */
    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }
}
