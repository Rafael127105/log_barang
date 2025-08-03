<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LogKeluar extends Model
{
    use HasFactory;

    protected $table = 'log_keluar';
    protected $primaryKey = 'id_log_keluar';

    protected $fillable = [
        'id_barang',
        'jumlah_keluar',
        'tanggal_keluar',
        'user_id', // <-- PASTIKAN INI ADA!
        'keterangan'
    ];

    // Pastikan Anda melakukan casting untuk tanggal
    protected $casts = [
        'tanggal_keluar' => 'datetime',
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