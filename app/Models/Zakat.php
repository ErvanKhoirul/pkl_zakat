<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Zakat extends Model
{
    use HasFactory;

    protected $fillable = [
        'donor_id',
        'program_id',
        'distribution_id',
        'jumlah',
        'metode',
        'tanggal',
    ];

    public function donor()
    {
        return $this->belongsTo(Donor::class);
    }

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

  public function distribution()
{
    return $this->belongsTo(Distribution::class);
}
public function jenisZakat()
{
    return $this->belongsTo(JenisZakat::class, 'jenis_zakat_id');
}

}
