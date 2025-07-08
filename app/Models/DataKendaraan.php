<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DataKendaraan extends Model
{
    use HasFactory;

    protected $filelable = [
        'no_polisi',
        'jenis_kendaraan',
        'pemilik',
        'status_pemilik',
    ];

    protected $casts = [
        'jenis_kendaraan' => 'string',
        'status_pemilik' => 'string',
    ];

    public function kendaraanMasuks()
    {
        return $this->hasMany(KendaraanMasuk::class, 'id_kendaraan');
    }

    public function kompensasis()
    {
        return $this->hasMany(Kompensasi::class, 'id_kendaraan_masuk');
    }
}
