@extends('layouts.auth')
@section('title', 'Login')
@section('isi')
    <h2>Selamat datang</h2>
    <p class="sub">Masuk ke akun kamu untuk melanjutkan.</p>

    @if (session('success'))
        <div class="sukses">{{ session('success') }}</div>
    @endif

    {{-- Form login, datanya dikirim ke route 'login' --}}
    <form action="{{ route('login') }}" method="POST">
        {{-- @csrf wajib ada di setiap form POST (pengaman bawaan Laravel) --}}
        @csrf

        <div class="grup">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com">
            @error('email')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="grup">
            <label>Password</label>
            @include('partials.input-password', ['name' => 'password', 'placeholder' => 'Masukkan password'])
            @error('password')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="baris">
            <label><input type="checkbox" name="remember"> Ingat saya</label>
            <a href="{{ route('password.request') }}">Lupa password?</a>
        </div>

        <button type="submit">Masuk</button>
    </form>

    <p class="bawah">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
@endsection