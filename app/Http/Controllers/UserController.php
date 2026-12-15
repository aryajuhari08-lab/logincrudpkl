<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    private function jagaAkunUtama(User $user)
    {
        if ($user->isSuperAdmin() && !Auth::user()->isSuperAdmin()) {
            abort(403, 'Akun utama tidak bisa diubah oleh admin lain.');
        }
    }

    public function index()
    {
        $users = User::orderBy('id', 'desc')->paginate(10);

        return view('users.index', ['users' => $users]);
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ], [
            'name.required'      => 'Nama wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak benar.',
            'email.unique'       => 'Email ini sudah terdaftar.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'is_admin' => Auth::user()->isSuperAdmin() ? $request->boolean('is_admin') : false,
        ]);

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan.');
    }

    // edit
    public function edit(User $user)
    {
        $this->jagaAkunUtama($user);

        return view('users.edit', ['user' => $user]);
    }

    // edit/ubah
    public function update(Request $request, User $user)
    {
        $this->jagaAkunUtama($user);

        $data = $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => 'nullable|min:6|confirmed',
        ], [
            'name.required'      => 'Nama wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email tidak benar.',
            'email.unique'       => 'Email ini sudah dipakai user lain.',
            'password.min'       => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        $user->name = $data['name'];

        if (!$user->isSuperAdmin()) {
            $user->email = $data['email'];
        }

        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        if (Auth::user()->isSuperAdmin() && !$user->isSuperAdmin()) {
            $user->is_admin = $request->boolean('is_admin');
        }

        $user->save();

        return redirect()->route('users.index')->with('success', 'Data user berhasil diubah.');
    }

    // delete
    public function destroy(User $user)
    {
        $this->jagaAkunUtama($user);

        if ($user->id === Auth::id()) {
            return back()->with('error', 'Kamu tidak bisa menghapus akun yang sedang dipakai.');
        }

        $user->delete();

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus.');
    }
}