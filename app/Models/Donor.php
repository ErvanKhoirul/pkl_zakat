<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donor extends Model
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


    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke transaksi
    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'donor_id');
    }
}
