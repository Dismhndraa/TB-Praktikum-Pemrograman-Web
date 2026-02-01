@extends('layouts.app')

@section('judul', 'Edit Pertandingan')

@section('konten')
<div class="page-header">
    <h1>✏️ Edit Pertandingan</h1>
    <a href="{{ route('pertandingan.index') }}" class="btn btn-secondary">← Kembali</a>
</div>

<div class="form-container">
    <form method="POST" action="{{ route('pertandingan.update', $pertandingan->id_pertandingan) }}" class="data-form">
        @csrf
        @method('PUT')

        <div class="form-row">
            <div class="form-group">
                <label for="nama_tim_tuan_rumah">Nama Tim Tuan Rumah <span class="required">*</span></label>
                <input type="text" id="nama_tim_tuan_rumah" name="nama_tim_tuan_rumah" value="{{ old('nama_tim_tuan_rumah', $pertandingan->nama_tim_tuan_rumah) }}" required>
                @error('nama_tim_tuan_rumah')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="nama_tim_tamu">Nama Tim Tamu <span class="required">*</span></label>
                <input type="text" id="nama_tim_tamu" name="nama_tim_tamu" value="{{ old('nama_tim_tamu', $pertandingan->nama_tim_tamu) }}" required>
                @error('nama_tim_tamu')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="tanggal_waktu_pertandingan">Tanggal & Waktu Pertandingan <span class="required">*</span></label>
            <input type="datetime-local" id="tanggal_waktu_pertandingan" name="tanggal_waktu_pertandingan" value="{{ old('tanggal_waktu_pertandingan', $pertandingan->tanggal_waktu_pertandingan->format('Y-m-d\TH:i')) }}" required>
            @error('tanggal_waktu_pertandingan')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="nama_stadion">Nama Stadion <span class="required">*</span></label>
                <input type="text" id="nama_stadion" name="nama_stadion" value="{{ old('nama_stadion', $pertandingan->nama_stadion) }}" required>
                @error('nama_stadion')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="kota_stadion">Kota Stadion <span class="required">*</span></label>
                <input type="text" id="kota_stadion" name="kota_stadion" value="{{ old('kota_stadion', $pertandingan->kota_stadion) }}" required>
                @error('kota_stadion')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="kapasitas_tiket">Kapasitas Tiket <span class="required">*</span></label>
                <input type="number" id="kapasitas_tiket" name="kapasitas_tiket" value="{{ old('kapasitas_tiket', $pertandingan->kapasitas_tiket) }}" min="1" required>
                @error('kapasitas_tiket')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="harga_tiket">Harga Tiket (Rp) <span class="required">*</span></label>
                <input type="number" id="harga_tiket" name="harga_tiket" value="{{ old('harga_tiket', $pertandingan->harga_tiket) }}" min="0" step="1000" required>
                @error('harga_tiket')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-group">
            <label for="status">Status <span class="required">*</span></label>
            <select id="status" name="status" required>
                <option value="tersedia" {{ old('status', $pertandingan->status) == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                <option value="penuh" {{ old('status', $pertandingan->status) == 'penuh' ? 'selected' : '' }}>Penuh</option>
                <option value="batal" {{ old('status', $pertandingan->status) == 'batal' ? 'selected' : '' }}>Batal</option>
            </select>
            @error('status')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <div class="info-box">
            <p><strong>Info:</strong> Tiket tersedia saat ini: {{ $pertandingan->tiket_tersedia }}</p>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">💾 Update</button>
            <a href="{{ route('pertandingan.index') }}" class="btn btn-secondary">❌ Batal</a>
        </div>
    </form>
</div>

@endsection