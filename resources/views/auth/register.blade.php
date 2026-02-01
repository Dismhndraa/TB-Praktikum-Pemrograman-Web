<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Sistem Tiket Sepak Bola</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="auth-page">
    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <img src="{{ asset('images/Persib.png') }}" alt="Persib Logo" style="height: 50px; width: 50px; max-width: 50px; max-height: 50px; object-fit: contain; margin: 0 auto 1rem;">
                <h1>Persib App</h1>
                <p>Buat akun baru untuk memesan tiket</p>
            </div>

            @if($errors->any())
                <div class="alert alert-gagal">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="auth-form">
                @csrf
                
                <div class="form-group">
                    <label for="nama_lengkap">Nama Lengkap</label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required autofocus>
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                </div>

                <div class="form-group">
                    <label for="nomor_telepon">Nomor Telepon (Opsional)</label>
                    <input type="text" id="nomor_telepon" name="nomor_telepon" value="{{ old('nomor_telepon') }}">
                </div>

                <div class="form-group">
                    <label for="kata_sandi">Kata Sandi</label>
                    <input type="password" id="kata_sandi" name="kata_sandi" required>
                </div>

                <div class="form-group">
                    <label for="kata_sandi_confirmation">Konfirmasi Kata Sandi</label>
                    <input type="password" id="kata_sandi_confirmation" name="kata_sandi_confirmation" required>
                </div>

                <button type="submit" class="btn btn-primary btn-block">Daftar</button>
            </form>

            <div class="auth-footer">
                <p>Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a></p>
            </div>
        </div>
    </div>
</body>
</html>