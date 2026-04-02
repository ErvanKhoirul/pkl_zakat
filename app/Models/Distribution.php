<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Distribution extends Model
{
    use HasFactory;

    protected $table = 'distributions';

    protected $fillable = [
        'recipient_id',
        'program_id',
        'jenis_zakat_id',
        'amount',
        'date',
        'description',
    ];

    // Relasi ke Mustahik (Recipient)
    public function recipient()
    {
        return $this->belongsTo(Recipient::class);
    }

    // Relasi ke Program
    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    // Relasi ke Jenis Zakat
    public function jenisZakat()
    {
        return $this->belongsTo(JenisZakat::class);
    }

    // Relasi ke Zakat
    public function zakats()
    {
        return $this->hasMany(Zakat::class, 'distribution_id');
    }
}
