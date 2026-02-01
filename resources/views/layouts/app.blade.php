<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('judul') - Sistem Tiket Sepak Bola</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-brand">
                <img src="{{ asset('images/Persib.png') }}" alt="Persib Logo" class="logo-persib" style="height: 40px; width: 40px; max-width: 40px; max-height: 40px; object-fit: contain;">
                <a href="{{ route('dashboard') }}">Persib App</a>
            </div>
            <ul class="nav-menu">
                @auth
                    <li><a href="{{ route('dashboard') }}" class="{{ Request::is('dashboard') ? 'active' : '' }}">Dashboard</a></li>
                    <li><a href="{{ route('pertandingan.index') }}" class="{{ Request::is('pertandingan*') ? 'active' : '' }}">Pertandingan</a></li>
                    <li><a href="{{ route('pemesanan.index') }}" class="{{ Request::is('pemesanan*') ? 'active' : '' }}">Pemesanan Tiket</a></li>
                    <li class="user-info">
                        <span>{{ Auth::user()->nama_lengkap }}</span>
                        @if(Auth::user()->peran === 'admin')
                            <span class="badge-admin">Admin</span>
                        @endif
                    </li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                            @csrf
                            <button type="submit" class="btn-logout">Logout</button>
                        </form>
                    </li>
                @endauth
            </ul>
        </div>
    </nav>

    <!-- Notifikasi -->
    @if(session('sukses'))
        <div class="alert alert-sukses">
            {{ session('sukses') }}
        </div>
    @endif

    @if(session('gagal'))
        <div class="alert alert-gagal">
            {{ session('gagal') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-gagal">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Konten Utama -->
    <main class="main-content">
        <div class="container">
            @yield('konten')
        </div>
    </main>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2026 Sistem Pemesanan Tiket Sepak Bola. Tugas Besar Kelompok 2.</p>
        </div>
    </footer>
</body>
</html>