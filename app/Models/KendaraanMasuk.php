<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KendaraanMasuk extends Model
{
    use HasFactory;

    protected $fillable = [
        'waktu_masuk',
        'status',
        'id_kendaraan'
    ];

    protected $casts = [
        'waktu_masuk' => 'datetime',
        'status'=> 'string',
    ];

    public function dataKendaraan()
    {
        return $this->belongsTo(DataKendaraan::class, 'id_kendaraan');
    }

    public function kendaraanKeluar()
    {
        return $this->hasOne(KendaraanKeluar::class, 'id_kendaraan_masuk');
    }

    public function pembayarans()
    {
        return $this->hasMany(Pembayaran::class, 'id_kendaraan_masuk');
    }
    public function kompensasis()
        {
           return $this->hasMany(Kompensasi::class, 'id_kendaraan_masuk');
        }
    
}
