<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pengguna extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'pengguna';
    protected $primaryKey = 'id_pengguna';

    protected $fillable = [
        'nama_lengkap',
        'email',
        'kata_sandi',
        'nomor_telepon',
        'peran'
    ];

    protected $hidden = [
        'kata_sandi',
        'remember_token',
    ];

    //Override method untuk autentikasi

    public function getAuthPassword()
    {
        return $this->kata_sandi;
    }

    //Relasi dengan Pemesanan (One to Many)
    
    public function pemesanan()
    {
        return $this->hasMany(Pemesanan::class, 'id_pengguna', 'id_pengguna');
    }
}