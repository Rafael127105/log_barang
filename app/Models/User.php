<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'user';
    protected $primaryKey = 'id';
    public $timestamps = true; // PASTIKAN INI TRUE, karena migrasi user Anda memiliki timestamps()

    // UBAH BARIS INI: Pastikan 'name' ada di fillable
    protected $fillable = ['name', 'username', 'password', 'role', 'nama_user'];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Relasi lainnya (pastikan foreign key juga sudah dikoreksi seperti panduan sebelumnya)
    public function logLogin()
    {
        return $this->hasMany(LogLogin::class, 'user_id', 'id');
    }

    public function logMasuk()
    {
        return $this->hasMany(LogMasuk::class, 'id_user', 'id');
    }

    public function logKeluar()
    {
        return $this->hasMany(LogKeluar::class, 'id_user', 'id');
    }
}