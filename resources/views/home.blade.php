<x-layouts.sso title="Dashboard SSO STELLA">
    <div class="topbar">
        <div>
            <div class="kicker">SSO Aktif</div>
            <h2>Halo, {{ auth()->user()?->name ?? 'Pengguna' }}</h2>
        </div>
        @auth
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn secondary" type="submit" style="width:auto;min-height:42px;padding:0 18px">Keluar</button>
            </form>
        @endauth
    </div>

    @auth
        <p class="lead">Akun pusat Anda siap digunakan untuk login ke aplikasi yang sudah terintegrasi dengan SSO STELLA.</p>
        <div class="field">
            <label>Email</label>
            <div class="user-pill">{{ auth()->user()->email }}</div>
        </div>
        <div class="identity-grid">
            <div class="field">
                <label>Tipe Akun</label>
                <div class="user-pill">{{ auth()->user()->account_type === 'student' ? 'Siswa' : 'Pegawai' }}</div>
            </div>
            <div class="field">
                <label>Identitas</label>
                <div class="user-pill">{{ auth()->user()->identifier }}</div>
            </div>
        </div>
    @else
        <p class="lead">Silakan masuk atau daftar akun SSO untuk melanjutkan.</p>
        <a class="btn" href="{{ route('login') }}">Masuk SSO</a>
        <div class="link-row"><a href="{{ route('register') }}">Daftar akun baru</a></div>
    @endauth
</x-layouts.sso>
