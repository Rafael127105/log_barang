<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table = 'barang';
    protected $primaryKey = 'id_barang';
    public $timestamps = true; // Set true karena Anda menambahkan timestamps() di migrasi

    protected $fillable = ['nama_barang', 'id_kategori', 'stok', 'satuan'];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    public function logMasuk()
    {
        return $this->hasMany(LogMasuk::class, 'id_barang', 'id_barang');
    }

    public function logKeluar()
    {
        return $this->hasMany(LogKeluar::class, 'id_barang', 'id_barang');
    }
}