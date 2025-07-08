<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KendaraanKeluar extends Model
{
    use HasFactory;

    protected $filelable = [
        'id_kendaraan_masuk',
        'waktu_keluar',
        'status',
    ];

    protected $casts = [
        'waktu_keluar'=> 'datetime',
        'status'=> 'string',
    ];

    public function kendaraanMasuk()
    {
        return $this->belongsTo(kendaraanMasuk::class, 'id_kendaraan_masuk');
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class,'id_kendaraan_keluar');
    }
}
