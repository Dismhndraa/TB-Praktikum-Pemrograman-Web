<?php

namespace App\Http\Controllers;

use App\Models\Pertandingan;
use Illuminate\Http\Request;

class PertandinganController extends Controller
{
    /**
     * READ - Tampilkan semua data pertandingan
     */
    public function index(Request $request)
    {
        $kataPencarian = $request->input('cari');
        $urutan = $request->input('urutan', 'terbaru');

        $query = Pertandingan::query();

        // Fitur Pencarian
        if ($kataPencarian) {
            $query->where(function($q) use ($kataPencarian) {
                $q->where('nama_tim_tuan_rumah', 'like', "%{$kataPencarian}%")
                  ->orWhere('nama_tim_tamu', 'like', "%{$kataPencarian}%")
                  ->orWhere('nama_stadion', 'like', "%{$kataPencarian}%")
                  ->orWhere('kota_stadion', 'like', "%{$kataPencarian}%");
            });
        }

        // Fitur Sorting
        switch ($urutan) {
            case 'terlama':
                $query->orderBy('tanggal_waktu_pertandingan', 'asc');
                break;
            case 'harga_tertinggi':
                $query->orderBy('harga_tiket', 'desc');
                break;
            case 'harga_terendah':
                $query->orderBy('harga_tiket', 'asc');
                break;
            default:
                $query->orderBy('tanggal_waktu_pertandingan', 'desc');
        }

        $daftarPertandingan = $query->paginate(10);

        return view('pertandingan.index', compact('daftarPertandingan', 'kataPencarian', 'urutan'));
    }

    /**
     * CREATE - Tampilkan form tambah pertandingan
     */
    public function create()
    {
        return view('pertandingan.create');
    }

    /**
     * CREATE - Simpan data pertandingan baru
     */
    public function store(Request $request)
    {
        $dataValidasi = $request->validate([
            'nama_tim_tuan_rumah' => 'required|string|max:255',
            'nama_tim_tamu' => 'required|string|max:255',
            'tanggal_waktu_pertandingan' => 'required|date|after:now',
            'nama_stadion' => 'required|string|max:255',
            'kota_stadion' => 'required|string|max:255',
            'kapasitas_tiket' => 'required|integer|min:1',
            'harga_tiket' => 'required|numeric|min:0'
        ], [
            'nama_tim_tuan_rumah.required' => 'Nama tim tuan rumah harus diisi',
            'nama_tim_tamu.required' => 'Nama tim tamu harus diisi',
            'tanggal_waktu_pertandingan.required' => 'Tanggal dan waktu pertandingan harus diisi',
            'tanggal_waktu_pertandingan.after' => 'Tanggal pertandingan harus di masa mendatang',
            'nama_stadion.required' => 'Nama stadion harus diisi',
            'kota_stadion.required' => 'Kota stadion harus diisi',
            'kapasitas_tiket.required' => 'Kapasitas tiket harus diisi',
            'kapasitas_tiket.min' => 'Kapasitas tiket minimal 1',
            'harga_tiket.required' => 'Harga tiket harus diisi',
            'harga_tiket.min' => 'Harga tiket tidak boleh negatif'
        ]);

        $dataValidasi['tiket_tersedia'] = $dataValidasi['kapasitas_tiket'];
        $dataValidasi['status'] = 'tersedia';

        Pertandingan::create($dataValidasi);

        return redirect()->route('pertandingan.index')->with('sukses', 'Data pertandingan berhasil ditambahkan');
    }

    /**
     * READ - Tampilkan detail pertandingan
     */
    public function show(string $id)
    {
        $pertandingan = Pertandingan::findOrFail($id);
        return view('pertandingan.show', compact('pertandingan'));
    }

    /**
     * UPDATE - Tampilkan form edit pertandingan
     */
    public function edit(string $id)
    {
        $pertandingan = Pertandingan::findOrFail($id);
        return view('pertandingan.edit', compact('pertandingan'));
    }

    /**
     * UPDATE - Simpan perubahan data pertandingan
     */
    public function update(Request $request, string $id)
    {
        $pertandingan = Pertandingan::findOrFail($id);

        $dataValidasi = $request->validate([
            'nama_tim_tuan_rumah' => 'required|string|max:255',
            'nama_tim_tamu' => 'required|string|max:255',
            'tanggal_waktu_pertandingan' => 'required|date',
            'nama_stadion' => 'required|string|max:255',
            'kota_stadion' => 'required|string|max:255',
            'kapasitas_tiket' => 'required|integer|min:1',
            'harga_tiket' => 'required|numeric|min:0',
            'status' => 'required|in:tersedia,penuh,batal'
        ]);

        // Update tiket tersedia jika kapasitas berubah
        if ($pertandingan->kapasitas_tiket != $dataValidasi['kapasitas_tiket']) {
            $selisih = $dataValidasi['kapasitas_tiket'] - $pertandingan->kapasitas_tiket;
            $dataValidasi['tiket_tersedia'] = $pertandingan->tiket_tersedia + $selisih;
        }

        $pertandingan->update($dataValidasi);
        $pertandingan->updateStatus();

        return redirect()->route('pertandingan.index')->with('sukses', 'Data pertandingan berhasil diperbarui');
    }

    //DELETE - Hapus data pertandingan

    public function destroy(string $id)
    {
        $pertandingan = Pertandingan::findOrFail($id);
        
        // Cek apakah ada pemesanan
        if ($pertandingan->pemesanan()->count() > 0) {
            return redirect()->route('pertandingan.index')->with('gagal', 'Tidak dapat menghapus pertandingan yang sudah memiliki pemesanan');
        }

        $pertandingan->delete();

        return redirect()->route('pertandingan.index')->with('sukses', 'Data pertandingan berhasil dihapus');
    }
}