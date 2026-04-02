<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisZakat extends Model
{
    use HasFactory;

    protected $table = 'jenis_zakats';

    protected $fillable = [
        'jenis_zakat',
        'description',
    ];

    // Relasi: satu jenis zakat bisa punya banyak transaksi
    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'jenis_zakat_id');
    }

    // Relasi: satu jenis zakat bisa punya banyak distribusi
    public function distributions()
    {
        return $this->hasMany(Distribution::class, 'jenis_zakat_id');
    }
}
