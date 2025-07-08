<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kompensasi extends Model
{
    use HasFactory;

    protected $fillable = [
        'id_kendaraan_masuk',
        'tipe_kompensasi',
        'nama_pemilik',
        'keterangan',
    ];

    protected $casts = [
        'tipe_kompensasi' => 'boolean',
    ];

    public function kendaraanMasuk()
    {
        return $this->belongsTo(KendaraanMasuk::class, 'id_kendaraan_masuk');
    }
}
