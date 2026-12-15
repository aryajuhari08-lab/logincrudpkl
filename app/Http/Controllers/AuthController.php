<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    const MAKS_PERCOBAAN = 5;
    const DETIK_BLOKIR   = 60;

    // login

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak benar.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $kunci = Str::lower($request->email) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($kunci, self::MAKS_PERCOBAAN)) {
            $sisaDetik = RateLimiter::availableIn($kunci);

            return back()
                ->withErrors(['email' => "Terlalu banyak percobaan login. Coba lagi dalam {$sisaDetik} detik."])
                ->onlyInput('email');
        }

        if (Auth::attempt($data, $request->boolean('remember'))) {
            RateLimiter::clear($kunci);
            $request->session()->regenerate();
            return redirect()->route('dashboard');
        }

        RateLimiter::hit($kunci, self::DETIK_BLOKIR);

        $sisa = RateLimiter::remaining($kunci, self::MAKS_PERCOBAAN);

        return back()
            ->withErrors(['email' => "Email atau password salah. Sisa percobaan: {$sisa}."])
            ->onlyInput('email');
    }

    // register

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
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

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    // lupa pw

    public function showForgot()
    {
        return view('auth.forgot_password');
    }

    public function forgot(Request $request)
    {
        $request->validate([
            'email'    => 'required|email|exists:users,email',
            'password' => 'required|min:6|confirmed',
        ], [
            'email.required'     => 'Email wajib diisi.',
            'email.exists'       => 'Email tidak ditemukan.',
            'password.required'  => 'Password baru wajib diisi.',
            'password.min'       => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        if (strtolower($request->email) === User::EMAIL_UTAMA) {
            return back()
                ->withErrors(['email' => 'Password akun ini tidak bisa direset lewat halaman ini.'])
                ->onlyInput('email');
        }

        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->route('login')->with('success', 'Password berhasil diubah, silakan login.');
    }

    // dashboard logout

    public function dashboard()
    {
        return view('dashboard', ['jumlahUser' => User::count()]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}