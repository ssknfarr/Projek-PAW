<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'user_id';
    public $timestamps = false;

    protected $fillable = [
        'full_name', 'email', 'password_hash', 'phone_number',
        'city', 'address', 'wallet_balance', 'everpoints', 'membership_level',
    ];

    protected $hidden = ['password_hash'];

    // Laravel memakai method ini untuk verifikasi password saat login.
    // Karena kolom kita bernama password_hash (bukan 'password' standar),
    // kita arahkan ke sini.
    public function getAuthPassword()
    {
        return $this->password_hash;
    }

    // Ambil huruf depan nama untuk avatar (dipakai di navbar)
    public function initial(): string
    {
        $n = trim((string) $this->full_name);
        return $n === '' ? 'U' : strtoupper(substr($n, 0, 1));
    }
}