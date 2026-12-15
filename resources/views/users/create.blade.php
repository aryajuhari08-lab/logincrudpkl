@extends('layouts.app')

@section('title', 'Tambah User')

@section('isi')
    <div class="kartu kartu-form">
        <h2>Tambah User</h2>
        <p class="sub">Isi data user baru di bawah ini.</p>

        <form action="{{ route('users.store') }}" method="POST">
            @include('users._form')
        </form>
    </div>
@endsection