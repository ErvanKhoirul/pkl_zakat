<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    protected $fillable = [
        'nama_program',
        'deskripsi',
        'anggaran',
        'dana_terkumpul',
        'tanggal_mulai',
        'tanggal_selesai',
        'foto',
        'status', // optional: misal aktif / non-aktif
    ];

    /**
     * Relasi ke JenisZakat (jika ada)
     */
    public function jenis()
    {
        return $this->belongsTo(JenisZakat::class, 'jenis_id');
    }

    /**
     * Relasi ke Zakat
     */
    public function zakat()
    {
        return $this->hasMany(Zakat::class, 'program_id');
    }

    /**
     * Relasi ke Distribution
     */
    public function distributions()
    {
        return $this->hasMany(Distribution::class, 'program_id');
    }
      public function donasis()
    {
        return $this->hasMany(Donasi::class, 'program_id');
    }

    // Attribute untuk total donasi (otomatis dihitung)
    public function getTotalDonasiAttribute()
    {
        return $this->donasis()->sum('jumlah');
    }
}
