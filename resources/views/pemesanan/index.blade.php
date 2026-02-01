@extends('layouts.app')

@section('judul', 'Daftar Pemesanan')

@section('konten')
<div class="page-header">
    <h1>🎫 Daftar Pemesanan</h1>
    @if(Auth::user()->peran === 'pengguna')
        <a href="{{ route('pemesanan.create') }}" class="btn btn-primary">➕ Pesan Tiket Baru</a>
    @endif
</div>

<!-- Search -->
<div class="filter-section">
    <form method="GET" action="{{ route('pemesanan.index') }}" class="filter-form">
        <div class="search-box">
            <input type="text" name="cari" placeholder="Cari kode pemesanan atau pertandingan..." value="{{ $kataPencarian }}">
            <button type="submit" class="btn btn-secondary">🔍 Cari</button>
        </div>

        @if($kataPencarian)
            <a href="{{ route('pemesanan.index') }}" class="btn btn-secondary">❌ Reset</a>
        @endif
        
        @if(Auth::user()->peran === 'admin')
            <a href="{{ route('pemesanan.exportCsv') }}" class="btn btn-success" style="margin-left: auto;">📥 Export Excel</a>
        @endif
    </form>
</div>

<!-- Tabel Pemesanan -->
@if($daftarPemesanan->count() > 0)
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode Pemesanan</th>
                    <th>Pertandingan</th>
                    <th>Jumlah Tiket</th>
                    <th>Total Harga</th>
                    <th>Status Pembayaran</th>
                    <th>Tanggal Pesan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($daftarPemesanan as $index => $pemesanan)
                    <tr>
                        <td>{{ $daftarPemesanan->firstItem() + $index }}</td>
                        <td><strong>{{ $pemesanan->kode_pemesanan }}</strong></td>
                        <td>
                            {{ $pemesanan->pertandingan->nama_tim_tuan_rumah }} vs {{ $pemesanan->pertandingan->nama_tim_tamu }}
                            <br><small>{{ $pemesanan->pertandingan->tanggal_waktu_pertandingan->format('d M Y, H:i') }}</small>
                        </td>
                        <td>{{ $pemesanan->jumlah_tiket }} tiket</td>
                        <td class="price">Rp {{ number_format($pemesanan->total_harga, 0, ',', '.') }}</td>
                        <td>
                            @if($pemesanan->status_pembayaran === 'menunggu')
                                <span class="badge badge-warning">Menunggu</span>
                            @elseif($pemesanan->status_pembayaran === 'dibayar')
                                <span class="badge badge-success">Dibayar</span>
                            @else
                                <span class="badge badge-danger">Batal</span>
                            @endif
                        </td>
                        <td>{{ $pemesanan->created_at->format('d M Y, H:i') }}</td>
                        <td>
                            <div class="action-buttons-vertical" style="display: flex; flex-direction: column; gap: 0.5rem; align-items: stretch; width: 100px;">
                                <a href="{{ route('pemesanan.show', $pemesanan->id_pemesanan) }}" class="btn btn-sm btn-info" style="padding: 0.65rem 1rem; font-size: 0.85rem; margin: 0; text-align: center; line-height: 1.2;">👁️ Detail</a>
                                
                                @if(Auth::user()->peran === 'admin')
                                    <form action="{{ route('pemesanan.updateStatus', $pemesanan->id_pemesanan) }}" method="POST" style="display: block; margin: 0;" onsubmit="return confirm('Yakin ingin mengkonfirmasi pemesanan ini?')">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status_pembayaran" value="dibayar">
                                        <button type="submit" class="btn btn-sm btn-success" style="padding: 0.65rem 1rem; font-size: 0.85rem; margin: 0; width: 100%; line-height: 1.2;">✅ Konfirmasi</button>
                                    </form>
                                @else
                                    <a href="{{ route('pemesanan.edit', $pemesanan->id_pemesanan) }}" class="btn btn-sm btn-warning" style="padding: 0.65rem 1rem; font-size: 0.85rem; margin: 0; text-align: center; line-height: 1.2;">✏️ Edit</a>
                                @endif
                                
                                @if($pemesanan->status_pembayaran === 'menunggu' && Auth::user()->peran === 'pengguna')
                                    <form action="{{ route('pemesanan.destroy', $pemesanan->id_pemesanan) }}" method="POST" style="display: block; margin: 0;" onsubmit="return confirm('Yakin ingin membatalkan pemesanan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" style="padding: 0.65rem 1rem; font-size: 0.85rem; margin: 0; width: 100%; line-height: 1.2;">🗑️ Batal</button>
                                    </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="pagination">
        {{ $daftarPemesanan->links() }}
    </div>
@else
    <div class="empty-state">
        <p>Anda belum memiliki pemesanan</p>
        <a href="{{ route('pemesanan.create') }}" class="btn btn-primary">Pesan Tiket Sekarang</a>
    </div>
@endif

@endsection