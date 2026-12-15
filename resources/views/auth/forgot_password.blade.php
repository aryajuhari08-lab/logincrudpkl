@extends('layouts.auth')
@section('title', 'Lupa Password')
@section('isi')
    <h2>Lupa password?</h2>
    <p class="sub">Masukkan email terdaftar dan password baru kamu.</p>

    {{-- Form untuk membuat password baru --}}
    <form action="{{ route('password.request') }}" method="POST">
        @csrf

        <div class="grup">
            <label>Email terdaftar</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com">
            @error('email')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="grup">
            <label>Password baru</label>
            @include('partials.input-password', ['name' => 'password', 'placeholder' => 'Minimal 6 karakter'])
            @error('password')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="grup">
            <label>Ulangi password baru</label>
            @include('partials.input-password', ['name' => 'password_confirmation', 'placeholder' => 'Ketik ulang password baru'])
        </div>

        <button type="submit">Ganti password</button>
    </form>

    <p class="bawah"><a href="{{ route('login') }}">Kembali ke login</a></p>
@endsection