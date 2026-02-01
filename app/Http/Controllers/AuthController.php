<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Pengguna;

class AuthController extends Controller
{
   //Tampilkan halaman login//
    public function tampilkanLogin()
    {
        return view('auth.login');
    }

   //Proses login//

    public function prosesLogin(Request $request)
    {
        $kredensial = $request->validate([
            'email' => 'required|email',
            'kata_sandi' => 'required|min:6'
        ], [
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'kata_sandi.required' => 'Kata sandi harus diisi',
            'kata_sandi.min' => 'Kata sandi minimal 6 karakter'
        ]);

        $pengguna = Pengguna::where('email', $kredensial['email'])->first();

        if ($pengguna && Hash::check($kredensial['kata_sandi'], $pengguna->kata_sandi)) {
            Auth::login($pengguna);
            $request->session()->regenerate();
            
            return redirect()->intended('/dashboard')->with('sukses', 'Login berhasil! Selamat datang, ' . $pengguna->nama_lengkap);
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi salah',
        ])->withInput($request->only('email'));
    }

    //Tampilkan halaman register//

    public function tampilkanRegister()
    {
        return view('auth.register');
    }

    //Proses registrasi//
    public function prosesRegister(Request $request)
    {
        $dataValidasi = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email' => 'required|email|unique:pengguna,email',
            'kata_sandi' => 'required|min:6|confirmed',
            'nomor_telepon' => 'nullable|string|max:15'
        ], [
            'nama_lengkap.required' => 'Nama lengkap harus diisi',
            'email.required' => 'Email harus diisi',
            'email.email' => 'Format email tidak valid',
            'email.unique' => 'Email sudah terdaftar',
            'kata_sandi.required' => 'Kata sandi harus diisi',
            'kata_sandi.min' => 'Kata sandi minimal 6 karakter',
            'kata_sandi.confirmed' => 'Konfirmasi kata sandi tidak cocok'
        ]);

        $pengguna = Pengguna::create([
            'nama_lengkap' => $dataValidasi['nama_lengkap'],
            'email' => $dataValidasi['email'],
            'kata_sandi' => Hash::make($dataValidasi['kata_sandi']),
            'nomor_telepon' => $dataValidasi['nomor_telepon'] ?? null,
            'peran' => 'pengguna'
        ]);

        Auth::login($pengguna);

        return redirect('/dashboard')->with('sukses', 'Registrasi berhasil! Selamat datang, ' . $pengguna->nama_lengkap);
    }

    /**
     * Proses logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login')->with('sukses', 'Anda telah berhasil logout');
    }
}