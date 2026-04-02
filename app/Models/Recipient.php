<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recipient extends Model
{
    protected $fillable = [
        'no_induk',
        'name',
        'category',
        'education_level',
    ];


    /**
     * Relasi ke distributions (1 mustahik bisa banyak distribusi bantuan)
     */
    public function distributions()
    {
        return $this->hasMany(Distribution::class);
    }
}
