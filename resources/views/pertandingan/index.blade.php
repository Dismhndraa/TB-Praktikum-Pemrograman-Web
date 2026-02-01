@extends('layouts.app')

@section('judul', 'Daftar Pertandingan')

@section('konten')
<div class="page-header">
    <h1>📋 Daftar Pertandingan</h1>
    @if(Auth::user()->peran === 'admin')
        <a href="{{ route('pertandingan.create') }}" class="btn btn-primary">➕ Tambah Pertandingan</a>
    @endif
</div>

<!-- Filter & Search -->
<div class="filter-section">
    <form method="GET" action="{{ route('pertandingan.index') }}" class="filter-form">
        <div class="search-box">
            <input type="text" name="cari" placeholder="Cari tim, stadion, atau kota..." value="{{ $kataPencarian }}">
            <button type="submit" class="btn btn-secondary">🔍 Cari</button>
        </div>
        
        <div class="sort-box">
            <label>Urutkan:</label>
            <select name="urutan" onchange="this.form.submit()">
                <option value="terbaru" {{ $urutan == 'terbaru' ? 'selected' : '' }}>Tanggal Terbaru</option>
                <option value="terlama" {{ $urutan == 'terlama' ? 'selected' : '' }}>Tanggal Terlama</option>
                <option value="harga_tertinggi" {{ $urutan == 'harga_tertinggi' ? 'selected' : '' }}>Harga Tertinggi</option>
                <option value="harga_terendah" {{ $urutan == 'harga_terendah' ? 'selected' : '' }}>Harga Terendah</option>
            </select>
        </div>

        @if($kataPencarian)
            <a href="{{ route('pertandingan.index') }}" class="btn btn-secondary">❌ Reset</a>
        @endif
    </form>
</div>

<!-- Hasil Pencarian -->
@if($kataPencarian)
    <div class="search-result">
        <p>Menampilkan hasil pencarian untuk: <strong>{{ $kataPencarian }}</strong></p>
        <p>Ditemukan: {{ $daftarPertandingan->total() }} pertandingan</p>
    </div>
@endif

<!-- Tabel Pertandingan -->
@if($daftarPertandingan->count() > 0)
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Pertandingan</th>
                    <th>Tanggal & Waktu</th>
                    <th>Stadion</th>
                    <th>Harga Tiket</th>
                    <th>Tiket Tersedia</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($daftarPertandingan as $index => $pertandingan)
                    <tr>
                        <td>{{ $daftarPertandingan->firstItem() + $index }}</td>
                        <td>
                            <strong>{{ $pertandingan->nama_tim_tuan_rumah }}</strong>
                            <span class="vs-text">vs</span>
                            <strong>{{ $pertandingan->nama_tim_tamu }}</strong>
                        </td>
                        <td>{{ $pertandingan->tanggal_waktu_pertandingan->format('d M Y, H:i') }}</td>
                        <td>{{ $pertandingan->nama_stadion }}<br><small>{{ $pertandingan->kota_stadion }}</small></td>
                        <td class="price">Rp {{ number_format($pertandingan->harga_tiket, 0, ',', '.') }}</td>
                        <td>{{ $pertandingan->tiket_tersedia }} / {{ $pertandingan->kapasitas_tiket }}</td>
                        <td>
                            @if($pertandingan->status === 'tersedia')
                                <span class="badge badge-tersedia">Tersedia</span>
                            @elseif($pertandingan->status === 'penuh')
                                <span class="badge badge-penuh">Penuh</span>
                            @elseif($pertandingan->status === 'Sudah Selesai')
                                <span class="badge badge-selesai">Sudah Selesai</span>
                            @else
                                <span class="badge badge-batal">Batal</span>
                            @endif
                        </td>
                        <td>
                            <div class="action-buttons" style="display: flex; flex-direction: column; gap: 0.5rem; align-items: stretch;">
                                @if(Auth::user()->peran === 'pengguna')
                                    <a href="{{ route('pemesanan.create', ['id_pertandingan' => $pertandingan->id_pertandingan]) }}" class="btn btn-sm btn-success" style="text-align: center;">🎫 Pesan</a>
                                @endif
                                <a href="{{ route('pertandingan.show', $pertandingan->id_pertandingan) }}" class="btn btn-sm btn-info" style="text-align: center;">👁️ Lihat</a>
                                
                                @if(Auth::user()->peran === 'admin')
                                    <a href="{{ route('pertandingan.edit', $pertandingan->id_pertandingan) }}" class="btn btn-sm btn-warning" style="text-align: center;">✏️ Edit</a>
                                    <form action="{{ route('pertandingan.destroy', $pertandingan->id_pertandingan) }}" method="POST" style="display: block;" onsubmit="return confirm('Yakin ingin menghapus pertandingan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" style="width: 100%; text-align: center;">🗑️ Hapus</button>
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
        {{ $daftarPertandingan->links() }}
    </div>
@else
    <div class="empty-state">
        <p>Tidak ada pertandingan yang ditemukan</p>
        @if(Auth::user()->peran === 'admin')
            <a href="{{ route('pertandingan.create') }}" class="btn btn-primary">Tambah Pertandingan Pertama</a>
        @endif
    </div>
@endif

@endsection