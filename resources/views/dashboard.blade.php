{{-- Memakai layout yang ada menu di atas --}}
@extends('layouts.app')

@section('title', 'Dashboard')

@section('isi')
    <div class="kartu">
        <h2>Dashboard</h2>
        <p class="sub">Kamu berhasil masuk.</p>

        <div class="profil">
            <div class="avatar">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</div>
            <div>
                <b>{{ Auth::user()->name }}</b>
                <span>{{ Auth::user()->email }}</span>
            </div>
        </div>

        @if (Auth::user()->isAdmin())
            <p style="margin-bottom: 20px;">Total user terdaftar: <b>{{ $jumlahUser }}</b></p>
            <a href="{{ route('users.index') }}" class="btn btn-biru">Kelola Data User</a>
        @endif
    </div>
@endsection22
,,,,,,,,,,,,,,,,,,,,wdwadassdaw