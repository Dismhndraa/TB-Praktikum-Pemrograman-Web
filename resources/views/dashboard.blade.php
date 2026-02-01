@extends('layouts.app')

@section('judul', 'Dashboard')

@section('konten')
<div class="dashboard-header">
    <h1>Selamat Datang, {{ $penggunaLogin->nama_lengkap }}! 👋</h1>
    <p>Kelola pemesanan tiket pertandingan sepak bola Anda</p>
</div>

<!-- Statistik Cards -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon">🏟️</div>
        <div class="stat-info">
            <h3>{{ $totalPertandingan }}</h3>
            <p>Total Pertandingan</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">✅</div>
        <div class="stat-info">
            <h3>{{ $pertandinganTersedia }}</h3>
            <p>Pertandingan Tersedia</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">🎫</div>
        <div class="stat-info">
            <h3>{{ $totalPemesanan }}</h3>
            <p>Total Pemesanan</p>
        </div>
    </div>

    <div class="stat-card">
        <div class="stat-icon">💰</div>
        <div class="stat-info">
            <h3>{{ $pemesananDibayar }}</h3>
            <p>Pemesanan Dibayar</p>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="quick-actions">
    <h2>Aksi Cepat</h2>
    <div class="action-buttons">
        <a href="{{ route('pertandingan.index') }}" class="btn btn-primary">📋 Lihat Semua Pertandingan</a>
        @if($penggunaLogin->peran === 'admin')
            <a href="{{ route('pertandingan.create') }}" class="btn btn-success">➕ Tambah Pertandingan</a>
            <a href="{{ route('pemesanan.index') }}" class="btn btn-info">📊 Daftar Pemesanan Pelanggan</a>
        @else
            <a href="{{ route('pemesanan.create') }}" class="btn btn-success">🎟️ Pesan Tiket Baru</a>
            <a href="{{ route('pemesanan.index') }}" class="btn btn-info">📊 Riwayat Pemesanan</a>
        @endif
    </div>
</div>

<!-- Pertandingan Mendatang -->
<div class="upcoming-matches">
    <h2>Pertandingan Mendatang</h2>
    @if($pertandinganMendatang->count() > 0)
        <div class="matches-grid">
            @foreach($pertandinganMendatang as $pertandingan)
                <div class="match-card">
                    <div class="match-header">
                        <span class="match-date">{{ $pertandingan->tanggal_waktu_pertandingan->format('d M Y, H:i') }}</span>
                        <span class="badge badge-tersedia">{{ $pertandingan->status }}</span>
                    </div>
                    <div class="match-teams">
                        <div class="team">{{ $pertandingan->nama_tim_tuan_rumah }}</div>
                        <div class="vs">VS</div>
                        <div class="team">{{ $pertandingan->nama_tim_tamu }}</div>
                    </div>
                    <div class="match-venue">
                        <p>📍 {{ $pertandingan->nama_stadion }}, {{ $pertandingan->kota_stadion }}</p>
                        <p>🎫 Tersedia: {{ $pertandingan->tiket_tersedia }} / {{ $pertandingan->kapasitas_tiket }}</p>
                        <p class="price">💵 Rp {{ number_format($pertandingan->harga_tiket, 0, ',', '.') }}</p>
                    </div>
                    <div class="match-actions">
                        @if($penggunaLogin->peran === 'admin')
                            <a href="{{ route('pertandingan.edit', $pertandingan->id_pertandingan) }}" class="btn btn-sm btn-warning">✏️ Edit</a>
                        @else
                            <a href="{{ route('pemesanan.create', ['id_pertandingan' => $pertandingan->id_pertandingan]) }}" class="btn btn-sm btn-primary">Pesan Tiket</a>
                        @endif
                        <a href="{{ route('pertandingan.show', $pertandingan->id_pertandingan) }}" class="btn btn-sm btn-secondary">Detail</a>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="empty-state">
            <p>Tidak ada pertandingan yang tersedia saat ini</p>
        </div>
    @endif
</div>

@endsection