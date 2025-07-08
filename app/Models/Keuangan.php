<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Keuangan extends Model
{
    use HasFactory;

    protected $fillable = [
        'jumlah',
        'id_pembayaran',
        'waktu_transaksi',
    ];

    protected $casts = [
        'jumlah' => 'decimal:2',
        'waktu_transaksi'=> 'datetime',
    ];
    
    public function pembayaran()
    {
    return  $this->belongsTo(Pembayaran::class, 'id_pembayaran');
    }
}
