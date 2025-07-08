<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $filelable = [
        'id_kendaraan_masuk',
        'id_kendaraan_keluar',
        'id_kompensasi',
        'harga',
        'pembayaran',
    ];

    protected $casts = [
        'harga' => 'decimal:2',
        'pembayaran' => 'string',
    ];

    public function kendaraanMasuk()
    {
        return $this->belongsTo(KendaraanMasuk::class, 'id_kendaraan_masuk');
    }

    public function kendaraanKeluar()
    {
        return $this->belongsTo(KendaraanKeluar::class,  'id_kendaraan_keluar');
    }

    public function keuangans()
    {
        return $this->hasMany(Keuangan::class, 'id_pembayaran');
    }
};
