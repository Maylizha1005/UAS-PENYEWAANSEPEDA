<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penyewaan extends Model
{
    use HasFactory;

    protected $table = 'penyewaan';

    protected $fillable = [
        'kode_transaksi',
        'sepeda_id',
        'user_id',
        'tanggal_sewa',
        'jam_sewa',
        'durasi_jam',
        'tanggal_kembali',
        'jam_kembali',
        'total_bayar',
        'status',
        'denda',
        'payment_status'
    ];

    protected $casts = [
        'tanggal_sewa' => 'date',
        'jam_sewa' => 'datetime:H:i',
        'tanggal_kembali' => 'date',
        'jam_kembali' => 'datetime:H:i',
        'total_bayar' => 'decimal:2',
        'denda' => 'decimal:2'
    ];

    public function sepeda()
    {
        return $this->belongsTo(Sepeda::class, 'sepeda_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
