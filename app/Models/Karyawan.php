<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use App\Models\Loan;

class Karyawan extends Model
{
    use HasFactory, Notifiable;

    /**
     * Nama tabel yang digunakan
     *
     * @var string
     */
    protected $table = 'karyawan';

    /**
     * Primary key dari tabel
     *
     * @var string
     */
    protected $primaryKey = 'id';

    /**
     * Kolom yang bisa diisi secara massal
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'email',
        'no_hp',
    ];

    /**
     * Relasi ke peminjaman (Loan).
     * Satu karyawan bisa memiliki banyak peminjaman.
     */
    public function loans()
    {
        return $this->hasMany(Loan::class, 'karyawan_id', 'id');
    }
}
