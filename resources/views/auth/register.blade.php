<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar</title>
@extends('layouts.auth')

@section('title', 'Daftar')

@section('isi')
    <h2>Buat akun baru</h2>
    <p class="sub">Isi data di bawah untuk mulai memakai aplikasi.</p>

    {{-- Form daftar, datanya dikirim ke route 'register' --}}
    <form action="{{ route('register') }}" method="POST">
        @csrf

        <div class="grup">
            <label>Nama</label>
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama lengkap">
            @error('name')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="grup">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="nama@email.com">
            @error('email')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="grup">
            <label>Password</label>
            @include('partials.input-password', ['name' => 'password', 'placeholder' => 'Minimal 6 karakter'])
            @error('password')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <div class="grup">
            <label>Ulangi password</label>
            @include('partials.input-password', ['name' => 'password_confirmation', 'placeholder' => 'Ketik ulang password'])
            @error('password_confirmation')
                <p class="error">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit">Daftar</button>
    </form>

    <p class="bawah">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
@endsection