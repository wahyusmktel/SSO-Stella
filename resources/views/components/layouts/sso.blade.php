<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'SSO STELLA' }}</title>
    <style>
        :root {
            color-scheme: light;
            --red: #d71920;
            --red-dark: #981b1e;
            --ink: #111827;
            --muted: #64748b;
            --line: #e5e7eb;
            --panel: #ffffff;
            --soft: #f8fafc;
            --accent: #0f766e;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            min-height: 100vh;
            background: #f3f4f6;
            color: var(--ink);
        }
        a { color: inherit; text-decoration: none; }
        .shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: minmax(0, 1.05fr) minmax(420px, .95fr);
        }
        .brand-panel {
            position: relative;
            overflow: hidden;
            background:
                linear-gradient(135deg, rgba(17, 24, 39, .2), rgba(17, 24, 39, .55)),
                linear-gradient(135deg, var(--red), var(--red-dark));
            color: white;
            padding: 56px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .brand-panel:before {
            content: "";
            position: absolute;
            inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,.09) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,.09) 1px, transparent 1px);
            background-size: 40px 40px;
            mask-image: linear-gradient(135deg, black, transparent 75%);
        }
        .brand-content, .brand-footer { position: relative; z-index: 1; }
        .brand-mark {
            display: inline-flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 72px;
        }
        .mark {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            background: rgba(255,255,255,.14);
            border: 1px solid rgba(255,255,255,.22);
            backdrop-filter: blur(12px);
        }
        .brand-title {
            font-size: clamp(42px, 5vw, 72px);
            line-height: .95;
            letter-spacing: 0;
            margin: 0;
            font-weight: 900;
        }
        .brand-subtitle {
            max-width: 620px;
            margin: 24px 0 0;
            color: rgba(255,255,255,.82);
            font-size: 18px;
            line-height: 1.7;
        }
        .brand-footer {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }
        .metric {
            border-top: 1px solid rgba(255,255,255,.24);
            padding-top: 16px;
        }
        .metric strong { display: block; font-size: 18px; }
        .metric span { color: rgba(255,255,255,.7); font-size: 13px; }
        .form-panel {
            background: var(--panel);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }
        .form-card { width: 100%; max-width: 430px; }
        .kicker {
            color: var(--red);
            font-weight: 900;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: .16em;
            margin-bottom: 12px;
        }
        h2 {
            margin: 0;
            font-size: 32px;
            line-height: 1.05;
            letter-spacing: 0;
        }
        .lead {
            margin: 12px 0 28px;
            color: var(--muted);
            line-height: 1.6;
        }
        .alert {
            border: 1px solid #bbf7d0;
            background: #f0fdf4;
            color: #166534;
            border-radius: 8px;
            padding: 12px 14px;
            font-size: 14px;
            margin-bottom: 18px;
            font-weight: 700;
        }
        .field { margin-bottom: 18px; }
        label {
            display: block;
            font-size: 12px;
            font-weight: 900;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: .08em;
            margin: 0 0 8px;
        }
        input, select {
            width: 100%;
            min-height: 48px;
            border: 1px solid var(--line);
            border-radius: 8px;
            padding: 0 14px;
            color: var(--ink);
            background: var(--soft);
            font-size: 15px;
            outline: none;
            transition: border .18s ease, background .18s ease, box-shadow .18s ease;
        }
        input:focus, select:focus {
            border-color: var(--red);
            background: white;
            box-shadow: 0 0 0 4px rgba(215,25,32,.1);
        }
        .error {
            color: #b91c1c;
            font-size: 13px;
            font-weight: 700;
            margin-top: 7px;
        }
        .row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin: 4px 0 22px;
        }
        .check {
            display: inline-flex;
            align-items: center;
            gap: 9px;
            color: var(--muted);
            font-weight: 700;
            font-size: 14px;
            text-transform: none;
            letter-spacing: 0;
            margin: 0;
        }
        .check input { width: 16px; min-height: 16px; }
        .btn {
            width: 100%;
            border: 0;
            border-radius: 8px;
            min-height: 52px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            cursor: pointer;
            background: linear-gradient(135deg, var(--red), var(--red-dark));
            color: white;
            font-weight: 900;
            letter-spacing: .02em;
            box-shadow: 0 18px 34px rgba(215,25,32,.22);
        }
        .btn.secondary {
            background: #111827;
            box-shadow: none;
        }
        .link-row {
            text-align: center;
            margin-top: 24px;
            color: var(--muted);
            font-size: 14px;
            font-weight: 700;
        }
        .link-row a { color: var(--red); font-weight: 900; }
        .identity-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }
        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            margin-bottom: 32px;
        }
        .user-pill {
            color: var(--muted);
            font-size: 14px;
            font-weight: 800;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        @media (max-width: 980px) {
            .shell { grid-template-columns: 1fr; }
            .brand-panel { min-height: 34vh; padding: 32px; }
            .brand-mark { margin-bottom: 42px; }
            .brand-footer { display: none; }
            .form-panel { padding: 32px 22px; }
        }
        @media (max-width: 540px) {
            .identity-grid { grid-template-columns: 1fr; }
            .brand-title { font-size: 40px; }
            h2 { font-size: 28px; }
        }
    </style>
</head>
<body>
    <main class="shell">
        <section class="brand-panel">
            <div class="brand-content">
                <div class="brand-mark">
                    <div class="mark" aria-hidden="true">
                        <svg width="28" height="28" viewBox="0 0 24 24" fill="none">
                            <path d="M12 3 4 7v6c0 4.2 2.8 6.8 8 8 5.2-1.2 8-3.8 8-8V7l-8-4Z" stroke="white" stroke-width="2" stroke-linejoin="round"/>
                            <path d="m8.5 12 2.2 2.2 4.8-5" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </div>
                    <div>
                        <strong>SSO STELLA</strong><br>
                        <span style="color:rgba(255,255,255,.72);font-size:13px;font-weight:700">SMK Telkom Lampung</span>
                    </div>
                </div>
                <h1 class="brand-title">Satu akun untuk seluruh ekosistem sekolah.</h1>
                <p class="brand-subtitle">Akses SISFO dan Manajemen Aset melalui autentikasi terpusat dengan validasi NIS/NIP dan tanggal lahir dari data induk sekolah.</p>
            </div>
            <div class="brand-footer">
                <div class="metric"><strong>SSO</strong><span>Login satu pintu</span></div>
                <div class="metric"><strong>NIS/NIP</strong><span>Verifikasi identitas</span></div>
                <div class="metric"><strong>MariaDB</strong><span>Siap deploy Ubuntu</span></div>
            </div>
        </section>
        <section class="form-panel">
            <div class="form-card">
                {{ $slot }}
            </div>
        </section>
    </main>
</body>
</html>
