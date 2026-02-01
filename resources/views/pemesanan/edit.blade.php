@extends('layouts.app')

@section('judul', 'Edit Pemesanan')

@section('konten')
<div class="page-header">
    <h1>✏️ Edit Data Pemesanan</h1>
    <a href="{{ route('pemesanan.index') }}" class="btn btn-secondary">← Kembali</a>
</div>

<div class="form-container">
    <form method="POST" action="{{ route('pemesanan.update', $pemesanan->id_pemesanan) }}" class="data-form">
        @csrf
        @method('PUT')

        <!-- Section Info Pemesanan -->
        <div class="info-box">
            <h3>📋 Informasi Pemesanan</h3>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>🎟️ Kode Pemesanan</label>
                <input type="text" value="{{ $pemesanan->kode_pemesanan }}" disabled style="background: #f8f9fa;">
                <small>Tidak dapat diubah</small>
            </div>

            <div class="form-group">
                <label>⚽ Pertandingan</label>
                <input type="text" value="{{ $pemesanan->pertandingan->nama_tim_tuan_rumah }} vs {{ $pemesanan->pertandingan->nama_tim_tamu }}" disabled style="background: #f8f9fa;">
                <small>Tidak dapat diubah</small>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label>🎫 Jumlah Tiket</label>
                <input type="text" value="{{ $pemesanan->jumlah_tiket }} tiket" disabled style="background: #f8f9fa;">
                <small>Tidak dapat diubah</small>
            </div>

            <div class="form-group">
                <label>💰 Total Harga</label>
                <input type="text" value="Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}" disabled style="background: #f8f9fa;">
                <small>Tidak dapat diubah</small>
            </div>
        </div>

        <!-- Section Data Pemesan -->
        <div class="info-box" style="margin-top: 2rem;">
            <h3>👤 Data Pemesan (Dapat Diubah)</h3>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="nama_lengkap">Nama Lengkap <span class="required">*</span></label>
                <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap', $pemesanan->pengguna->nama_lengkap) }}" required placeholder="Masukkan nama lengkap">
                @error('nama_lengkap')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email <span class="required">*</span></label>
                <input type="email" id="email" name="email" value="{{ old('email', $pemesanan->pengguna->email) }}" required placeholder="Masukkan email">
                @error('email')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="nomor_telepon">Nomor Telepon <span class="required">*</span></label>
                <input type="text" id="nomor_telepon" name="nomor_telepon" value="{{ old('nomor_telepon', $pemesanan->pengguna->nomor_telepon) }}" required placeholder="Contoh: 081234567890">
                @error('nomor_telepon')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <!-- Section Status -->
        <div class="info-box" style="margin-top: 2rem;">
            <h3>📊 Status Pemesanan</h3>
        </div>

        <div class="form-group">
            <label>Status Pembayaran</label>
            <input type="text" value="
                @if($pemesanan->status_pembayaran === 'menunggu')
                    ⏳ Menunggu Pembayaran
                @elseif($pemesanan->status_pembayaran === 'dibayar')
                    ✅ Sudah Dibayar
                @else
                    ❌ Dibatalkan
                @endif
            " disabled style="background: #f8f9fa;">
            <small>Tidak dapat diubah di sini</small>
        </div>

        <!-- Action Buttons -->
        <div class="form-actions" style="margin-top: 2rem;">
            <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
            <a href="{{ route('pemesanan.index') }}" class="btn btn-secondary">❌ Batal</a>
        </div>

        <!-- Info Box -->
        <div class="info-box" style="margin-top: 2rem; background: #e7f3ff;">
            <h3>ℹ️ Catatan</h3>
            <p>Anda hanya dapat mengubah data pemesan (nama, email, dan nomor telepon). Untuk mengubah pertandingan atau jumlah tiket, silakan buat pemesanan baru atau hubungi admin.</p>
        </div>
    </form>
</div>

@endsection
