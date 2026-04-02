<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table    = 'transaksis';
    protected $fillable = [
        'donor_id',
        'jenis_zakat_id',
        'amount',
        'date',
        'payment_method',
        'status',
        'description',
    ];

    // Relasi ke Donor
    public function donor()
    {
        return $this->belongsTo(Donor::class, 'donor_id');
    }

    public function muzakki()
    {
        return $this->belongsTo(Muzakki::class, 'donor_id');
    }

    // Relasi ke JenisZakat
    public function jenisZakat()
    {
        return $this->belongsTo(JenisZakat::class, 'jenis_zakat_id');
    }
    public function donasi()
    {
        return $this->belongsTo(Donasi::class, 'donasi_id');
    }

}
