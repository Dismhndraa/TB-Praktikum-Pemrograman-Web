@extends('layouts.app')

@section('judul', 'Pesan Tiket')

@section('konten')
<div class="page-header">
    <h1>🎟️ Pesan Tiket Pertandingan</h1>
    <a href="{{ route('pertandingan.index') }}" class="btn btn-secondary">← Kembali</a>
</div>

<div class="form-container">
    <form method="POST" action="{{ route('pemesanan.store') }}" class="data-form" id="formPemesanan">
        @csrf

        <!-- Section Data Pemesan -->
        <div class="info-box">
            <h3>📋 Data Pemesan</h3>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="nama_lengkap">Nama Lengkap <span class="required">*</span></label>
                <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required placeholder="Masukkan nama lengkap Anda">
                @error('nama_lengkap')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Email <span class="required">*</span></label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="Masukkan email Anda">
                @error('email')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="nomor_telepon">Nomor Telepon <span class="required">*</span></label>
                <input type="text" id="nomor_telepon" name="nomor_telepon" value="{{ old('nomor_telepon') }}" required placeholder="Contoh: 081234567890">
                @error('nomor_telepon')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <!-- Section Pemesanan Tiket -->
        <div class="info-box">
            <h3>🎟️ Pemesanan Tiket</h3>
        </div>

        <div class="form-group">
            <label for="id_pertandingan">Pilih Pertandingan <span class="required">*</span></label>
            <select id="id_pertandingan" name="id_pertandingan" required onchange="updatePertandinganInfo()">
                <option value="">-- Pilih Pertandingan --</option>
                @foreach($daftarPertandingan as $item)
                    <option value="{{ $item->id_pertandingan }}" 
                            data-harga="{{ $item->harga_tiket }}"
                            data-tersedia="{{ $item->tiket_tersedia }}"
                            {{ ($pertandingan && $pertandingan->id_pertandingan == $item->id_pertandingan) || old('id_pertandingan') == $item->id_pertandingan ? 'selected' : '' }}>
                        {{ $item->nama_tim_tuan_rumah }} vs {{ $item->nama_tim_tamu }} - 
                        {{ $item->tanggal_waktu_pertandingan->format('d M Y, H:i') }} - 
                        {{ $item->nama_stadion }}
                    </option>
                @endforeach
            </select>
            @error('id_pertandingan')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <div id="infoPertandingan" class="info-box" style="display: none;">
            <h3>Informasi Pertandingan</h3>
            <p><strong>Harga per Tiket:</strong> <span id="hargaTiket">-</span></p>
            <p><strong>Tiket Tersedia:</strong> <span id="tiketTersedia">-</span></p>
        </div>

        <div class="form-group">
            <label for="jumlah_tiket">Jumlah Tiket <span class="required">*</span></label>
            <input type="number" id="jumlah_tiket" name="jumlah_tiket" value="{{ old('jumlah_tiket', 1) }}" min="1" max="10" required onchange="hitungTotal()">
            <small>Maksimal 10 tiket per pemesanan</small>
            @error('jumlah_tiket')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <div class="info-box total-box" id="totalBox" style="display: none;">
            <h3>Total Pembayaran</h3>
            <p class="total-harga" id="totalHarga">Rp 0</p>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">💳 Pesan Sekarang</button>
            <a href="{{ route('pertandingan.index') }}" class="btn btn-secondary">❌ Batal</a>
        </div>
    </form>
</div>

<script>
function updatePertandinganInfo() {
    const select = document.getElementById('id_pertandingan');
    const option = select.options[select.selectedIndex];
    
    if (option.value) {
        const harga = parseFloat(option.dataset.harga);
        const tersedia = parseInt(option.dataset.tersedia);
        
        document.getElementById('hargaTiket').textContent = 'Rp ' + harga.toLocaleString('id-ID');
        document.getElementById('tiketTersedia').textContent = tersedia + ' tiket';
        document.getElementById('infoPertandingan').style.display = 'block';
        
        // Update max jumlah tiket
        const inputJumlah = document.getElementById('jumlah_tiket');
        inputJumlah.max = Math.min(10, tersedia);
        
        hitungTotal();
    } else {
        document.getElementById('infoPertandingan').style.display = 'none';
        document.getElementById('totalBox').style.display = 'none';
    }
}

function hitungTotal() {
    const select = document.getElementById('id_pertandingan');
    const option = select.options[select.selectedIndex];
    const jumlah = parseInt(document.getElementById('jumlah_tiket').value) || 0;
    
    if (option.value && jumlah > 0) {
        const harga = parseFloat(option.dataset.harga);
        const total = harga * jumlah;
        
        document.getElementById('totalHarga').textContent = 'Rp ' + total.toLocaleString('id-ID');
        document.getElementById('totalBox').style.display = 'block';
    } else {
        document.getElementById('totalBox').style.display = 'none';
    }
}

// Init jika sudah ada yang dipilih
document.addEventListener('DOMContentLoaded', function() {
    updatePertandinganInfo();
});
</script>

@endsection