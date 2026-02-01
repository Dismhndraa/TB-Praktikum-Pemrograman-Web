@extends('layouts.app')

@section('judul', 'Detail Pemesanan')

@section('konten')
<div class="page-header">
    <h1>📄 Detail Pemesanan</h1>
    <a href="{{ route('pemesanan.index') }}" class="btn btn-secondary">← Kembali</a>
</div>

<div class="detail-container">
    <!-- Informasi Pemesanan -->
    <div class="detail-card">
        <div class="card-header">
            <h2>Informasi Pemesanan</h2>
            @if($pemesanan->status_pembayaran === 'menunggu')
                <span class="badge badge-warning">Menunggu Pembayaran</span>
            @elseif($pemesanan->status_pembayaran === 'dibayar')
                <span class="badge badge-success">Sudah Dibayar</span>
            @else
                <span class="badge badge-danger">Dibatalkan</span>
            @endif
        </div>
        
        <div class="detail-content">
            <div class="detail-row">
                <span class="label">Kode Pemesanan:</span>
                <span class="value"><strong>{{ $pemesanan->kode_pemesanan }}</strong></span>
            </div>
            <div class="detail-row">
                <span class="label">Nama Pemesan:</span>
                <span class="value">{{ $pemesanan->pengguna->nama_lengkap }}</span>
            </div>
            <div class="detail-row">
                <span class="label">Email:</span>
                <span class="value">{{ $pemesanan->pengguna->email }}</span>
            </div>
            <div class="detail-row">
                <span class="label">No. Telepon:</span>
                <span class="value">{{ $pemesanan->pengguna->nomor_telepon ?? '-' }}</span>
            </div>
            <div class="detail-row">
                <span class="label">Tanggal Pemesanan:</span>
                <span class="value">{{ $pemesanan->created_at->format('d M Y, H:i') }}</span>
            </div>
        </div>
    </div>

    <!-- Informasi Pertandingan -->
    <div class="detail-card">
        <div class="card-header">
            <h2>Informasi Pertandingan</h2>
        </div>
        
        <div class="detail-content">
            <div class="match-info">
                <div class="teams">
                    <h3>{{ $pemesanan->pertandingan->nama_tim_tuan_rumah }}</h3>
                    <div class="vs">VS</div>
                    <h3>{{ $pemesanan->pertandingan->nama_tim_tamu }}</h3>
                </div>
            </div>
            
            <div class="detail-row">
                <span class="label">📅 Tanggal & Waktu:</span>
                <span class="value">{{ $pemesanan->pertandingan->tanggal_waktu_pertandingan->format('d M Y, H:i') }} WIB</span>
            </div>
            <div class="detail-row">
                <span class="label">🏟️ Stadion:</span>
                <span class="value">{{ $pemesanan->pertandingan->nama_stadion }}</span>
            </div>
            <div class="detail-row">
                <span class="label">📍 Kota:</span>
                <span class="value">{{ $pemesanan->pertandingan->kota_stadion }}</span>
            </div>
        </div>
    </div>

    <!-- Informasi Tiket & Pembayaran -->
    <div class="detail-card">
        <div class="card-header">
            <h2>Informasi Tiket & Pembayaran</h2>
        </div>
        
        <div class="detail-content">
            <div class="detail-row">
                <span class="label">Jumlah Tiket:</span>
                <span class="value"><strong>{{ $pemesanan->jumlah_tiket }} tiket</strong></span>
            </div>
            <div class="detail-row">
                <span class="label">Harga per Tiket:</span>
                <span class="value">Rp {{ number_format($pemesanan->pertandingan->harga_tiket, 0, ',', '.') }}</span>
            </div>
            <div class="detail-row total-row">
                <span class="label"><strong>Total Pembayaran:</strong></span>
                <span class="value total-price"><strong>Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</strong></span>
            </div>
        </div>
    </div>

    <!-- Aksi Admin -->
    @if(Auth::user()->peran === 'admin' && $pemesanan->status_pembayaran === 'menunggu')
        <div class="detail-card">
            <div class="card-header">
                <h2>Aksi Admin</h2>
            </div>
            
            <div class="detail-content">
                <form method="POST" action="{{ route('pemesanan.updateStatus', $pemesanan->id_pemesanan) }}" style="margin-bottom: 10px;">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status_pembayaran" value="dibayar">
                    <button type="submit" class="btn btn-success" onclick="return confirm('Konfirmasi pembayaran untuk pemesanan ini?')">
                        ✅ Konfirmasi Pembayaran
                    </button>
                </form>

                <form method="POST" action="{{ route('pemesanan.updateStatus', $pemesanan->id_pemesanan) }}">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status_pembayaran" value="batal">
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Batalkan pemesanan ini?')">
                        ❌ Batalkan Pemesanan
                    </button>
                </form>
            </div>
        </div>
    @endif

    <!-- Instruksi Pembayaran -->
    @if($pemesanan->status_pembayaran === 'menunggu')
        <div class="detail-card warning-card">
            <div class="card-header">
                <h2>⚠️ Instruksi Pembayaran</h2>
            </div>
            
            <div class="detail-content">
                <p>Silakan lakukan pembayaran dengan transfer ke rekening berikut:</p>
                <div class="payment-info">
                    <p><strong>Bank BCA</strong></p>
                    <p>No. Rekening: <strong>1234567890</strong></p>
                    <p>Atas Nama: <strong>PT Tiket Bola Indonesia</strong></p>
                    <p>Jumlah: <strong class="total-price">Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</strong></p>
                </div>
                <p><small>* Setelah melakukan pembayaran, hubungi admin untuk konfirmasi</small></p>
            </div>
        </div>
    @endif
</div>

@endsection