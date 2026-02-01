

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migration untuk membuat tabel pertandingan
     */
    public function up(): void
    {
        Schema::create('pertandingan', function (Blueprint $table) {
            $table->id('id_pertandingan');
            $table->string('nama_tim_tuan_rumah');
            $table->string('nama_tim_tamu');
            $table->dateTime('tanggal_waktu_pertandingan');
            $table->string('nama_stadion');
            $table->string('kota_stadion');
            $table->integer('kapasitas_tiket');
            $table->integer('tiket_tersedia');
            $table->decimal('harga_tiket', 10, 2);
            $table->string('status')->default('tersedia');
            $table->timestamps();
        });
    }

    /**
     * Rollback migration
     */
    public function down(): void
    {
        Schema::dropIfExists('pertandingan');
    }
};
