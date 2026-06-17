<x-layouts.sso title="Masuk SSO STELLA">
    <div class="kicker">Autentikasi Terpusat</div>
    <h2>Masuk ke SSO STELLA</h2>
    <p class="lead">Gunakan email dan kata sandi akun SSO yang sudah Anda daftarkan.</p>

    @if (session('status'))
        <div class="alert">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <div class="field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
            @error('email')<div class="error">{{ $message }}</div>@enderror
        </div>

        <div class="field">
            <label for="password">Kata Sandi</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
            @error('password')<div class="error">{{ $message }}</div>@enderror
        </div>

        <div class="row">
            <label class="check">
                <input type="checkbox" name="remember" value="1">
                Ingat perangkat ini
            </label>
        </div>

        <button class="btn" type="submit">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <path d="M15 7h3a2 2 0 0 1 2 2v6a2 2 0 0 1-2 2h-3M10 8l4 4-4 4M14 12H4" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            Masuk
        </button>
    </form>

    <div class="link-row">
        Belum punya akun SSO? <a href="{{ route('register') }}">Daftar akun</a>
    </div>
</x-layouts.sso>
