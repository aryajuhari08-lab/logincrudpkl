<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title')</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <div class="kotak">
        @yield('isi')
    </div>
        {{-- pw --}}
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