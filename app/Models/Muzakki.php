<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Muzakki extends Model
{
    use HasFactory;

    protected $table = 'donors';

    protected $fillable = [
        'nama',
        'nama_keluarga',
        'alamat',
        'no_telepon',
        'sosial_media',
        'tipe_donatur',
        'donatur',
        'user_id',
    ];

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'donor_id');
    }
}
