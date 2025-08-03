<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogLogin extends Model
{
    protected $table = 'log_login';
    protected $primaryKey = 'id';
    public $timestamps = true;

    // UBAH 'waktu_logout' menjadi 'logout_at'
    protected $fillable = ['user_id', 'login_at', 'ip_address', 'logout_at'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }
}