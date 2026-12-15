<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="app">

    {{-- menu atas --}}
    <nav class="navbar">
        <div class="navbar-isi">
            <div class="navbar-kiri">
                <span class="merek">CRUD</span>

                <div class="menu">
                    {{-- routeIs(...) dipakai untuk menandai menu yang sedang dibuka --}}
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'aktif' : '' }}">Dashboard</a>

                    {{-- Menu Data User hanya muncul untuk admin --}}
                    @if (Auth::user()->isAdmin())
                        <a href="{{ route('users.index') }}" class="{{ request()->routeIs('users.*') ? 'aktif' : '' }}">Data User</a>
                    @endif
                </div>
            </div>

            <div class="navbar-kanan">
                {{-- Auth::user() = data user yang sedang login --}}
                <span class="nama-user">{{ Auth::user()->name }}</span>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-abu btn-kecil">Keluar</button>
                </form>
            </div>
        </div>
    </nav>

    {{-- isi halaman --}}
    <div class="konten">
        @yield('isi')
    </div>

    <script>
        document.querySelectorAll('.mata').forEach(function (tombol) {
            tombol.addEventListener('click', function () {
                var kolom = tombol.parentElement.querySelector('input');
                var sedangTerlihat = (kolom.type === 'text');
                kolom.type = sedangTerlihat ? 'password' : 'text';
                tombol.classList.toggle('terlihat', !sedangTerlihat);
            });
        });
    </script>
</body>
</html>