<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donasi extends Model
{
    protected $table    = 'donasis'; // Pastikan nama tabel sesuai
    protected $fillable = [
        'nama',
        'email',
        'nominal',
        'pesan',
        'program_id',
    ];

    public $timestamps = true; // Jika tabel tidak punya timestamps, ubah ke false
}
