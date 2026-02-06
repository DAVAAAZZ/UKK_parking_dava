<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarif extends Model
{
    // Tambahkan ini agar Laravel mengizinkan input data
    protected $fillable = [
    'jenis_kendaraan',
    'tarif_perjam',
];
}