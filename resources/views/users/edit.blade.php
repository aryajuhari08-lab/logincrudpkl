@extends('layouts.app')

@section('title', 'Edit User')

@section('isi')
    <div class="kartu kartu-form">
        <h2>Edit User</h2>
        <p class="sub">Ubah data user di bawah ini.</p>

        <form action="{{ route('users.update', $user) }}" method="POST">
            @method('PUT')
            @include('users._form')
        </form>
    </div>
@endsection