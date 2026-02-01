<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pemesanan extends Model
{
    use HasFactory;

    protected $table = 'pemesanan';
    protected $primaryKey = 'id_pemesanan';

    protected $fillable = [
        'id_pengguna',
        'id_pertandingan',
        'kode_pemesanan',
        'jumlah_tiket',
        'total_harga',
        'status_pembayaran'
    ];

    protected $casts = [
        'total_harga' => 'decimal:2'
    ];

    //Relasi dengan Pengguna (Many to One)

    public function pengguna()
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    //Relasi dengan Pertandingan (Many to One)

    public function pertandingan()
    {
        return $this->belongsTo(Pertandingan::class, 'id_pertandingan', 'id_pertandingan');
    }

    //Generate kode pemesanan unik

    public static function buatKodePemesanan()
    {
        return 'TKT-' . strtoupper(uniqid());
    }
}