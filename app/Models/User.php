<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Pengajuan;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Kolom yang bisa diisi (mass assignable).
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // 'user' atau 'admin'
    ];

    /**
     * Kolom yang disembunyikan saat toArray() / toJson().
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Relasi ke tabel Pengajuan.
     * Satu user bisa punya banyak pengajuan.
     */
    public function pengajuans()
    {
        return $this->hasMany(Pengajuan::class, 'user_id', 'id');
    }
}
