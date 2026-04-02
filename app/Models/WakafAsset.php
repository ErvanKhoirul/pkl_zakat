<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WakafAsset extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaksi_id',
        'nama_aset',
        'asset_type',
        'value',
        'location',
        'description',
    ];

    // Relasi: WakafAsset dimiliki oleh 1 transaksi
    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'transaksi_id');
    }

    // Shortcut: supaya bisa langsung akses donor dari transaksi
    public function donor()
    {
        return $this->hasOneThrough(Donor::class, Transaksi::class, 'id', 'id', 'transaksi_id', 'donor_id');
    }
}
