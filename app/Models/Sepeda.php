<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sepeda extends Model
{
    use HasFactory;

    protected $table = 'sepeda';

    protected $fillable = [
        'kode_sepeda',
        'jenis_id',
        'merk',
        'warna',
        'status',
        'stok'
    ];

    protected $casts = [
        'stok' => 'integer'
    ];

    public function jenisSepeda()
    {
        return $this->belongsTo(JenisSepeda::class, 'jenis_id');
    }

    public function penyewaan()
    {
        return $this->hasMany(Penyewaan::class, 'sepeda_id');
    }
}
