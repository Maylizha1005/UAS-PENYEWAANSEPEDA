<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisSepeda extends Model
{
    use HasFactory;

    protected $table = 'jenis_sepeda';

    protected $fillable = [
        'nama_jenis',
        'tarif_per_jam',
        'deskripsi'
    ];

    protected $casts = [
        'tarif_per_jam' => 'decimal:2'
    ];

    public function sepedas()
    {
        return $this->hasMany(Sepeda::class, 'jenis_id');
    }
}
