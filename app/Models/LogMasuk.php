<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogMasuk extends Model
{
    use HasFactory;

    protected $table = 'log_masuk';
    protected $primaryKey = 'id_log_masuk';
    public $timestamps = true;

    protected $fillable = [
        'id_barang',
        'user_id',
        'jumlah_masuk',
        'tanggal_masuk',
        'keterangan',
    ];

    // TAMBAHKAN BAGIAN INI UNTUK CASTING TANGGAL_MASUK
    protected $casts = [
        'tanggal_masuk' => 'datetime',
    ];

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}