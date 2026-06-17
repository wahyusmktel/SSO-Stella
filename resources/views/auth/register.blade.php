<x-layouts.sso title="Daftar SSO STELLA">
    <div class="kicker">Pendaftaran Akun SSO</div>
    <h2>Verifikasi data sekolah</h2>
    <p class="lead">Pegawai mendaftar memakai NIP, siswa memakai NIS. Tanggal lahir harus sama dengan data induk sekolah.</p>

    <form method="POST" action="{{ route('register.store') }}">
        @csrf
        <div class="field">
            <label for="account_type">Jenis Pengguna</label>
            <select id="account_type" name="account_type" required>
                <option value="employee" @selected(old('account_type') === 'employee')>Pegawai / Guru</option>
                <option value="student" @selected(old('account_type') === 'student')>Siswa</option>
            </select>
            @error('account_type')<div class="error">{{ $message }}</div>@enderror
        </div>

        <div class="identity-grid">
            <div class="field">
                <label for="identifier">NIP / NIS</label>
                <input id="identifier" name="identifier" value="{{ old('identifier') }}" required>
                @error('identifier')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label for="date_of_birth">Tanggal Lahir</label>
                <input id="date_of_birth" name="date_of_birth" type="date" value="{{ old('date_of_birth') }}" required>
                @error('date_of_birth')<div class="error">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="field">
            <label for="password">Kata Sandi SSO</label>
            <input id="password" name="password" type="password" autocomplete="new-password" required>
            @error('password')<div class="error">{{ $message }}</div>@enderror
        </div>

        <div class="field">
            <label for="password_confirmation">Konfirmasi Kata Sandi</label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required>
        </div>

        <button class="btn" type="submit">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM19 8v6M22 11h-6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Daftar Akun SSO
        </button>
    </form>

    <div class="link-row">
        Sudah punya akun? <a href="{{ route('login') }}">Masuk sekarang</a>
    </div>
</x-layouts.sso>
