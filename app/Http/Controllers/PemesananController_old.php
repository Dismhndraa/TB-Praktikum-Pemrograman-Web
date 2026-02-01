<?php

namespace App\Http\Controllers;

use App\Models\Pemesanan;
use App\Models\Pertandingan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PemesananController extends Controller
{
    /**
     * READ - Tampilkan semua pemesanan
     */
    public function index(Request $request)
    {
        $kataPencarian = $request->input('cari');

        $query = Pemesanan::with(['pengguna', 'pertandingan']);

        // Fitur Pencarian
        if ($kataPencarian) {
            $query->where(function($q) use ($kataPencarian) {
                $q->where('kode_pemesanan', 'like', "%{$kataPencarian}%")
                  ->orWhereHas('pengguna', function($q2) use ($kataPencarian) {
                      $q2->where('nama_lengkap', 'like', "%{$kataPencarian}%")
                         ->orWhere('email', 'like', "%{$kataPencarian}%");
                  })
                  ->orWhereHas('pertandingan', function($q2) use ($kataPencarian) {
                      $q2->where('nama_tim_tuan_rumah', 'like', "%{$kataPencarian}%")
                         ->orWhere('nama_tim_tamu', 'like', "%{$kataPencarian}%");
                  });
            });
        }

        $daftarPemesanan = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('pemesanan.index', compact('daftarPemesanan', 'kataPencarian'));
    }

   //Tampilkan form buat pemesanan//

    public function create(Request $request)
    {
        // Admin tidak boleh membuat pemesanan
        if (Auth::user()->peran === 'admin') {
            abort(403, 'Admin tidak dapat membuat pemesanan');
        }

        $idPertandingan = $request->input('id_pertandingan');
        $pertandingan = null;

        if ($idPertandingan) {
            $pertandingan = Pertandingan::findOrFail($idPertandingan);
        }

        $daftarPertandingan = Pertandingan::where('status', 'tersedia')
                                        ->where('tiket_tersedia', '>', 0)
                                        ->where('tanggal_waktu_pertandingan', '>', now())
                                        ->orderBy('tanggal_waktu_pertandingan', 'asc')
                                        ->get();

        return view('pemesanan.create', compact('daftarPertandingan', 'pertandingan'));
    }

     //Simpan pemesanan baru//

    public function store(Request $request)
    {
        $dataValidasi = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'nomor_telepon' => 'required|string|max:20',
            'id_pertandingan' => 'required|exists:pertandingan,id_pertandingan',
            'jumlah_tiket' => 'required|integer|min:1|max:10'
        ], [
            'nama_lengkap.required' => 'Nama lengkap harus diisi',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Email tidak valid',
            'nomor_telepon.required' => 'Nomor telepon harus diisi',
            'id_pertandingan.required' => 'Pilih pertandingan terlebih dahulu',
            'id_pertandingan.exists' => 'Pertandingan tidak ditemukan',
            'jumlah_tiket.required' => 'Jumlah tiket harus diisi',
            'jumlah_tiket.min' => 'Jumlah tiket minimal 1',
            'jumlah_tiket.max' => 'Jumlah tiket maksimal 10 per pemesanan'
        ]);

        $pertandingan = Pertandingan::findOrFail($dataValidasi['id_pertandingan']);

        // Validasi ketersediaan tiket
        if ($pertandingan->tiket_tersedia < $dataValidasi['jumlah_tiket']) {
            return back()->withErrors(['jumlah_tiket' => 'Tiket yang tersedia hanya ' . $pertandingan->tiket_tersedia])->withInput();
        }

        // Validasi status pertandingan
        if ($pertandingan->status !== 'tersedia') {
            return back()->withErrors(['id_pertandingan' => 'Pertandingan tidak tersedia untuk dipesan'])->withInput();
        }

        DB::beginTransaction();
        try {
            // Buat pemesanan dengan user yang login
            $totalHarga = $pertandingan->harga_tiket * $dataValidasi['jumlah_tiket'];
            
            // Cari pengguna dari tabel pengguna berdasarkan email dari form
            $pengguna = \App\Models\Pengguna::where('email', $dataValidasi['email'])->first();
            
            if (!$pengguna) {
                // Jika tidak ada, buat pengguna baru
                $pengguna = \App\Models\Pengguna::create([
                    'nama_lengkap' => $dataValidasi['nama_lengkap'],
                    'email' => $dataValidasi['email'],
                    'nomor_telepon' => $dataValidasi['nomor_telepon'],
                    'kata_sandi' => \Illuminate\Support\Facades\Hash::make('temp_' . time()),
                    'peran' => 'pengguna'
                ]);
            } else {
                // Update data jika sudah ada
                $pengguna->update([
                    'nama_lengkap' => $dataValidasi['nama_lengkap'],
                    'nomor_telepon' => $dataValidasi['nomor_telepon']
                ]);
            }
            
            $pemesanan = Pemesanan::create([
                'id_pengguna' => $pengguna->id_pengguna,  // Link ke pengguna dari form
                'id_pertandingan' => $dataValidasi['id_pertandingan'],
                'kode_pemesanan' => Pemesanan::buatKodePemesanan(),
                'jumlah_tiket' => $dataValidasi['jumlah_tiket'],
                'total_harga' => $totalHarga,
                'status_pembayaran' => 'menunggu'
            ]);

            // Kurangi tiket tersedia
            $pertandingan->tiket_tersedia -= $dataValidasi['jumlah_tiket'];
            $pertandingan->save();
            $pertandingan->updateStatus();

            DB::commit();

            return redirect()->route('pemesanan.index')
                           ->with('sukses', 'Pemesanan berhasil dibuat! Kode pemesanan: ' . $pemesanan->kode_pemesanan);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan saat membuat pemesanan'])->withInput();
        }
    }

    //Tampilkan detail pemesanan//

    public function show(Pemesanan $pemesanan)
    {
        return view('pemesanan.show', compact('pemesanan'));
    }


     //EDIT - Tampilkan form edit pemesanan

    public function edit(Pemesanan $pemesanan)
    {
        // Hanya pemilik pemesanan atau admin yang bisa edit
        // Pelanggan hanya bisa edit pemesanan mereka sendiri
        // Admin tidak bisa edit pemesanan, hanya bisa view dan ubah status
        if (Auth::user()->peran === 'admin') {
            abort(403, 'Admin hanya dapat melihat pemesanan, tidak dapat mengedit');
        }

        if (Auth::user()->id_pengguna !== $pemesanan->id_pengguna) {
            abort(403, 'Anda hanya dapat mengedit pemesanan Anda sendiri');
        }

        return view('pemesanan.edit', compact('pemesanan'));
    }

 
    //UPDATE - Simpan perubahan pemesanan
 
    public function update(Request $request, Pemesanan $pemesanan)
    {
        // Hanya pemilik pemesanan yang bisa update
        if (Auth::user()->peran === 'admin') {
            abort(403, 'Admin tidak dapat mengedit pemesanan');
        }

        if (Auth::user()->id_pengguna !== $pemesanan->id_pengguna) {
            abort(403, 'Anda hanya dapat mengedit pemesanan Anda sendiri');
        }

        $dataValidasi = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'nomor_telepon' => 'required|string|max:20',
        ], [
            'nama_lengkap.required' => 'Nama lengkap harus diisi',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Email tidak valid',
            'nomor_telepon.required' => 'Nomor telepon harus diisi',
        ]);

        DB::beginTransaction();
        try {
            // Update data pengguna
            $pemesanan->pengguna->update([
                'nama_lengkap' => $dataValidasi['nama_lengkap'],
                'email' => $dataValidasi['email'],
                'nomor_telepon' => $dataValidasi['nomor_telepon']
            ]);

            DB::commit();

            return redirect()->route('pemesanan.index')
                           ->with('sukses', 'Data pemesanan berhasil diperbarui!');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan saat mengupdate pemesanan'])->withInput();
        }
    }

    //UPDATE - Update status pembayaran
 
    public function updateStatus(Request $request, string $id)
    {
        $pemesanan = Pemesanan::findOrFail($id);

        $dataValidasi = $request->validate([
            'status_pembayaran' => 'required|in:menunggu,dibayar,batal'
        ]);

        DB::beginTransaction();
        try {
            // Jika dibatalkan, kembalikan tiket
            if ($dataValidasi['status_pembayaran'] === 'batal' && $pemesanan->status_pembayaran !== 'batal') {
                $pertandingan = $pemesanan->pertandingan;
                $pertandingan->tiket_tersedia += $pemesanan->jumlah_tiket;
                $pertandingan->save();
                $pertandingan->updateStatus();
            }

            $pemesanan->update($dataValidasi);

            DB::commit();

            return redirect()->route('pemesanan.show', $id)
                           ->with('sukses', 'Status pembayaran berhasil diperbarui');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan saat memperbarui status']);
        }
    }

    //DELETE - Hapus pemesanan (hanya jika statusnya menunggu)

    public function destroy(string $id)
    {
        $pemesanan = Pemesanan::findOrFail($id);

        // Hanya bisa hapus jika status menunggu
        if ($pemesanan->status_pembayaran !== 'menunggu') {
            return back()->with('gagal', 'Hanya pemesanan dengan status menunggu yang dapat dihapus');
        }

        DB::beginTransaction();
        try {
            // Kembalikan tiket
            $pertandingan = $pemesanan->pertandingan;
            $pertandingan->tiket_tersedia += $pemesanan->jumlah_tiket;
            $pertandingan->save();
            $pertandingan->updateStatus();

            $pemesanan->delete();

            DB::commit();

            return redirect()->route('pemesanan.index')
                           ->with('sukses', 'Pemesanan berhasil dihapus');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Terjadi kesalahan saat menghapus pemesanan']);
        }
    }
}