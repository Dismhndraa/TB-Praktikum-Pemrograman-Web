<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pertandingan extends Model
{
    use HasFactory;

    protected $table = 'pertandingan';
    protected $primaryKey = 'id_pertandingan';

    protected $fillable = [
        'nama_tim_tuan_rumah',
        'nama_tim_tamu',
        'tanggal_waktu_pertandingan',
        'nama_stadion',
        'kota_stadion',
        'kapasitas_tiket',
        'tiket_tersedia',
        'harga_tiket',
        'status'
    ];

    protected $casts = [
        'tanggal_waktu_pertandingan' => 'datetime',
        'harga_tiket' => 'decimal:2'
    ];

    //Relasi dengan Pemesanan (One to Many)//
    public function pemesanan()
    {
        return $this->hasMany(Pemesanan::class, 'id_pertandingan', 'id_pertandingan');
    }

    //Method untuk format tanggal ke bahasa Indonesia//
    public function getFormattedDate()
    {
        $months = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];
        
        $day = $this->tanggal_waktu_pertandingan->format('d');
        $month = $months[$this->tanggal_waktu_pertandingan->format('n')];
        $year = $this->tanggal_waktu_pertandingan->format('Y');
        $time = $this->tanggal_waktu_pertandingan->format('H:i');
        
        return "{$day} {$month} {$year}, {$time}";
    }

    //Method untuk mengupdate status berdasarkan tiket tersedia//
    public function updateStatus()
    {
        if ($this->tiket_tersedia <= 0) {
            $this->status = 'penuh';
        } else {
            $this->status = 'tersedia';
        }
        $this->save();
    }
}