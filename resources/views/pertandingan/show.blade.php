@extends('layouts.app')

@section('judul', 'Detail Pertandingan')

@section('konten')
<div class="page-header">
    <h1>🏟️ Detail Pertandingan</h1>
    <a href="{{ route('pertandingan.index') }}" class="btn btn-secondary">← Kembali</a>
</div>

<div class="detail-container">
    <!-- Card Informasi Pertandingan -->
    <div class="detail-card">
        <div class="card-header">
            <h2>Informasi Pertandingan</h2>
        </div>
        
        <div class="detail-content match-info">
            <!-- Tim -->
            <div class="teams">
                <div>
                    <h3>{{ $pertandingan->nama_tim_tuan_rumah }}</h3>
                    <p style="color: #666; margin-top: 0.5rem;">Tim Tuan Rumah</p>
                </div>
                <div class="vs">VS</div>
                <div>
                    <h3>{{ $pertandingan->nama_tim_tamu }}</h3>
                    <p style="color: #666; margin-top: 0.5rem;">Tim Tamu</p>
                </div>
            </div>

            <!-- Detail Waktu dan Tempat -->
            <div class="detail-row">
                <div class="label">📅 Tanggal & Waktu</div>
                <div class="value">{{ $pertandingan->getFormattedDate() }} WIB</div>
            </div>

            <div class="detail-row">
                <div class="label">🏟️ Stadion</div>
                <div class="value">{{ $pertandingan->nama_stadion }}</div>
            </div>

            <div class="detail-row">
                <div class="label">📍 Kota</div>
                <div class="value">{{ $pertandingan->kota_stadion }}</div>
            </div>

            <div class="detail-row">
                <div class="label">💺 Kapasitas Stadion</div>
                <div class="value">{{ number_format($pertandingan->kapasitas_tiket, 0, ',', '.') }} tempat</div>
            </div>

            <div class="detail-row">
                <div class="label">🎟️ Tiket Tersedia</div>
                <div class="value">
                    {{ $pertandingan->tiket_tersedia }} / {{ $pertandingan->kapasitas_tiket }} tiket
                    @if($pertandingan->status === 'Sudah Selesai')
                        <span class="badge badge-selesai" style="margin-left: 1rem;">Sudah Selesai</span>
                    @elseif($pertandingan->tiket_tersedia > 0)
                        <span class="badge badge-tersedia" style="margin-left: 1rem;">Tersedia</span>
                    @elseif($pertandingan->status === 'penuh')
                        <span class="badge badge-penuh" style="margin-left: 1rem;">Penuh</span>
                    @else
                        <span class="badge badge-batal" style="margin-left: 1rem;">Batal</span>
                    @endif
                </div>
            </div>

            <div class="detail-row" style="border-bottom: 2px solid #667eea; padding-bottom: 1rem; margin-bottom: 1rem;">
                <div class="label">💰 Harga per Tiket</div>
                <div class="value" style="font-size: 1.5rem; font-weight: bold; color: #28a745;">
                    Rp {{ number_format($pertandingan->harga_tiket, 0, ',', '.') }}
                </div>
            </div>
        </div>
    </div>

    <!-- Card Status -->
    <div class="detail-card">
        <div class="card-header">
            <h2>Status Pertandingan</h2>
        </div>

        <div class="detail-content">
            <div class="detail-row">
                <div class="label">Status Saat Ini</div>
                <div class="value">
                    @if($pertandingan->status === 'Sudah Selesai')
                        <span class="badge badge-selesai" style="padding: 0.5rem 1rem; font-size: 0.95rem;">✅ Sudah Selesai</span>
                    @elseif($pertandingan->status === 'tersedia')
                        <span class="badge badge-tersedia" style="padding: 0.5rem 1rem; font-size: 0.95rem;">✅ Tersedia untuk Dipesan</span>
                    @elseif($pertandingan->status === 'penuh')
                        <span class="badge badge-penuh" style="padding: 0.5rem 1rem; font-size: 0.95rem;">⚠️ Tiket Penuh</span>
                    @else
                        <span class="badge badge-batal" style="padding: 0.5rem 1rem; font-size: 0.95rem;">❌ Pertandingan Dibatalkan</span>
                    @endif
                </div>
            </div>

            <div class="detail-row">
                <div class="label">Persentase Terjual</div>
                <div class="value">
                    {{ number_format(((($pertandingan->kapasitas_tiket - $pertandingan->tiket_tersedia) / $pertandingan->kapasitas_tiket) * 100), 1, ',', '.') }}%
                </div>
            </div>

            <div style="margin-top: 1.5rem; background: #f8f9fa; padding: 1rem; border-radius: 8px;">
                <div style="width: 100%; background: #e9ecef; border-radius: 10px; height: 30px; overflow: hidden;">
                    <div style="width: {{ (($pertandingan->kapasitas_tiket - $pertandingan->tiket_tersedia) / $pertandingan->kapasitas_tiket) * 100 }}%; background: linear-gradient(90deg, #667eea, #764ba2); height: 100%; border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; font-weight: bold;">
                        @if((($pertandingan->kapasitas_tiket - $pertandingan->tiket_tersedia) / $pertandingan->kapasitas_tiket) * 100 > 10)
                            {{ number_format(((($pertandingan->kapasitas_tiket - $pertandingan->tiket_tersedia) / $pertandingan->kapasitas_tiket) * 100), 0, ',', '.') }}%
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Aksi -->
    <div class="detail-card">
        <div class="card-header">
            <h2>Aksi</h2>
        </div>

        <div class="detail-content">
            @if($pertandingan->status === 'Sudah Selesai')
                <div style="text-align: center; background: #d1ecf1; padding: 1.5rem; border-radius: 8px; border-left: 4px solid #17a2b8;">
                    <p style="color: #0c5460; font-weight: bold; margin: 0;">
                        ✅ Pertandingan ini telah selesai
                    </p>
                </div>
            @elseif($pertandingan->status === 'tersedia' && $pertandingan->tiket_tersedia > 0)
                <div style="text-align: center; margin-bottom: 1rem;">
                    <a href="{{ route('pemesanan.create', ['id_pertandingan' => $pertandingan->id_pertandingan]) }}" class="btn btn-primary btn-block" style="padding: 1rem; font-size: 1.1rem;">
                        🎫 Pesan Tiket Sekarang
                    </a>
                </div>
            @else
                <div style="text-align: center; background: #f8d7da; padding: 1.5rem; border-radius: 8px; border-left: 4px solid #e74c3c;">
                    <p style="color: #721c24; font-weight: bold; margin: 0;">
                        @if($pertandingan->status === 'penuh')
                            ⚠️ Tiket pertandingan ini sudah penuh
                        @else
                            ❌ Pertandingan ini telah dibatalkan
                        @endif
                    </p>
                </div>
            @endif

            @if(Auth::check() && Auth::user()->peran === 'admin')
                <div style="margin-top: 1.5rem; display: flex !important; flex-direction: column !important; gap: 0.5rem !important; align-items: stretch !important;">
                    <a href="{{ route('pertandingan.edit', $pertandingan->id_pertandingan) }}" class="btn btn-sm btn-warning" style="padding: 0.65rem 1rem; font-size: 0.85rem; margin: 0; text-align: center; line-height: 1.2; width: 100%;">✏️ Edit</a>
                    <form action="{{ route('pertandingan.destroy', $pertandingan->id_pertandingan) }}" method="POST" style="display: block; margin: 0;" onsubmit="return confirm('Yakin ingin menghapus pertandingan ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" style="padding: 0.65rem 1rem; font-size: 0.85rem; margin: 0; width: 100%; line-height: 1.2;">🗑️ Hapus</button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection
