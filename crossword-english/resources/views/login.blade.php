<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f7fb">
    <title>Login — LexiQuest</title>
    <style>
        :root {
            color-scheme: light;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #17243b;
            background: #f5f7fb;
        }
        * { box-sizing: border-box; }
        body {
            min-height: 100vh;
            margin: 0;
            display: grid;
            place-items: center;
            padding: 24px;
            background:
                radial-gradient(circle at 12% 15%, rgba(119, 111, 240, .13), transparent 25rem),
                radial-gradient(circle at 90% 85%, rgba(45, 193, 159, .12), transparent 24rem),
                #f5f7fb;
        }
        .login-card {
            width: min(520px, 100%);
            border: 1px solid #e8ebf3;
            border-radius: 26px;
            padding: 42px;
            background: #fff;
            box-shadow: 0 28px 80px rgba(35, 48, 82, .13);
        }
        .brand { margin: 0 0 28px; color: #625fe0; font-size: 15px; font-weight: 900; letter-spacing: .4px; }
        h1 { margin: 0 0 9px; font-size: 30px; letter-spacing: -.9px; }
        .intro { margin: 0 0 28px; color: #778198; font-size: 14px; line-height: 1.6; }
        .role-list { display: grid; gap: 14px; }
        .role-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            border: 1px solid #e2e6f0;
            border-radius: 15px;
            padding: 19px 20px;
            color: #17243b;
            text-decoration: none;
            transition: border-color .15s, box-shadow .15s, transform .15s;
        }
        .role-card:hover { transform: translateY(-2px); border-color: #aaa7f3; box-shadow: 0 9px 22px rgba(60,63,137,.09); }
        .role-title { display: block; margin-bottom: 5px; font-size: 15px; font-weight: 800; }
        .role-description { color: #778198; font-size: 12px; line-height: 1.5; }
        .arrow { flex: 0 0 auto; color: #625fe0; font-size: 22px; font-weight: 700; }
        .register { margin: 24px 0 0; color: #778198; text-align: center; font-size: 13px; line-height: 1.8; }
        .register a { color: #514ecb; font-weight: 800; text-decoration: none; }
        .register a:hover { text-decoration: underline; }
        @media (max-width: 480px) { .login-card { padding: 30px 23px; } }
    </style>
</head>
<body>
    <main class="login-card">
        <p class="brand">LQ · LEXIQUEST</p>
        <h1>Selamat datang</h1>
        <p class="intro">Pilih jenis akun untuk masuk sebelum melanjutkan ke LexiQuest.</p>

        <nav class="role-list" aria-label="Pilih jenis akun">
            <a class="role-card" href="{{ route('login') }}">
                <span>
                    <span class="role-title">Login sebagai guru</span>
                    <span class="role-description">Kelola soal dan materi pembelajaran.</span>
                </span>
                <span class="arrow" aria-hidden="true">→</span>
            </a>
            <a class="role-card" href="{{ route('student.login') }}">
                <span>
                    <span class="role-title">Login sebagai siswa</span>
                    <span class="role-description">Mulai bermain dan simpan skor akunmu.</span>
                </span>
                <span class="arrow" aria-hidden="true">→</span>
            </a>
        </nav>

        <p class="register">
            Belum punya akun siswa?
            <a href="{{ route('student.register') }}">Daftar sebagai siswa</a>.
            Untuk akun guru, hubungi pihak sekolah.
        </p>
    </main>
</body>
</html>
