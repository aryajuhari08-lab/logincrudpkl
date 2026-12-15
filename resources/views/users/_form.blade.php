@csrf

<div class="grup">
    <label>Nama</label>
    {{-- old('name', ...) = pakai isian terakhir kalau gagal; kalau tidak ada, pakai data user (saat edit) --}}
    <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" placeholder="Nama lengkap">
    @error('name')
        <p class="error">{{ $message }}</p>
    @enderror
</div>

<div class="grup">
    <label>Email</label>
    {{-- Email akun utama tidak boleh diganti, jadi dikunci (readonly) --}}
    <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" placeholder="nama@email.com"
           {{ (isset($user) && $user->isSuperAdmin()) ? 'readonly' : '' }}>
    @error('email')
        <p class="error">{{ $message }}</p>
    @enderror
</div>

<div class="grup">
    <label>
        Password
        {{-- isset($user) = true kalau sedang EDIT --}}
        @if (isset($user))
            <span class="teks-abu">(kosongkan kalau tidak ingin diganti)</span>
        @endif
    </label>
    @include('partials.input-password', ['name' => 'password', 'placeholder' => 'Minimal 6 karakter'])
    @error('password')
        <p class="error">{{ $message }}</p>
    @enderror
</div>

<div class="grup">
    <label>Ulangi password</label>
    @include('partials.input-password', ['name' => 'password_confirmation', 'placeholder' => 'Ketik ulang password'])
</div>

@if (Auth::user()->isSuperAdmin() && !(isset($user) && $user->isSuperAdmin()))
    <div class="grup">
        <label class="centang">
            <input type="checkbox" name="is_admin" value="1"
                   {{ old('is_admin', $user->is_admin ?? false) ? 'checked' : '' }}>
            Jadikan admin (boleh mengelola data user)
        </label>
    </div>
@endif

<div class="aksi-form">
    <a href="{{ route('users.index') }}" class="btn btn-abu">Batal</a>
    <button type="submit" class="btn btn-biru">Simpan</button>
</div>