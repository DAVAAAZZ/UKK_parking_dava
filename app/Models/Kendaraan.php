<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kendaraan extends Model
{
    // Menggunakan guarded [] berarti semua kolom boleh diisi (Mass Assignment ON)
    protected $guarded = [];

    /**
     * Relasi ke tabel Transaksi
     */
    public function transaksi(): HasMany
    {
        // Parameter kedua adalah Foreign Key di tabel transaksis
        return $this->hasMany(Transaksi::class, 'id_kendaraan');
    }
}