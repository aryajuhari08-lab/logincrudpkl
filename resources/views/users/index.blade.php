@extends('layouts.app')

@section('title', 'Data User')

@section('isi')
    <div class="kartu">

        <div class="judul-halaman">
            <h2>Data User</h2>
            <a href="{{ route('users.create') }}" class="btn btn-biru">Tambah User</a>
        </div>

        @if (session('success'))
            <div class="sukses">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="gagal">{{ session('error') }}</div>
        @endif

        <div class="tabel-bungkus">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama</th>
                        <th>Email</th>
                        <th>Peran</th>
                        <th>Terdaftar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>{{ $users->firstItem() + $loop->index }}</td>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>

                            <td>
                                @if ($user->isSuperAdmin())
                                    <span class="badge badge-utama">Admin Utama</span>
                                @elseif ($user->isAdmin())
                                    <span class="badge badge-admin">Admin</span>
                                @else
                                    <span class="badge">User</span>
                                @endif
                            </td>

                            <td>{{ $user->created_at->format('d M Y') }}</td>
                            <td>
                                <div class="kolom-aksi">
                                    @if ($user->isSuperAdmin() && !Auth::user()->isSuperAdmin())
                                        <span class="teks-abu" style="align-self:center;">-</span>
                                    @else
                                        <a href="{{ route('users.edit', $user) }}" class="btn btn-abu btn-kecil">Edit</a>

                                        @if ($user->id !== Auth::id())
                                            <form action="{{ route('users.destroy', $user) }}" method="POST"
                                                  onsubmit="return confirm('Yakin mau menghapus user ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-merah btn-kecil">Hapus</button>
                                            </form>
                                        @else
                                            <span class="teks-abu" style="align-self:center;">(akun kamu)</span>
                                        @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center;" class="teks-abu">Belum ada data user.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- pindah halaman --}}
        @if ($users->hasPages())
            <div class="nav-halaman">
                @if ($users->onFirstPage())
                    <span class="nonaktif">&laquo; Sebelumnya</span>
                @else
                    <a href="{{ $users->previousPageUrl() }}">&laquo; Sebelumnya</a>
                @endif

                <span>Halaman {{ $users->currentPage() }} dari {{ $users->lastPage() }}</span>

                @if ($users->hasMorePages())
                    <a href="{{ $users->nextPageUrl() }}">Berikutnya &raquo;</a>
                @else
                    <span class="nonaktif">Berikutnya &raquo;</span>
                @endif
            </div>
        @endif
    </div>
@endsection