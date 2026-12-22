<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f7fb">
    <title>{{ $isRegistration ? 'Buat Akun Siswa' : 'Login Siswa' }} — LexiQuest</title>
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
        .auth-card {
            width: min(440px, 100%);
            border: 1px solid #e8ebf3;
            border-radius: 24px;
            padding: 38px;
            background: #fff;
            box-shadow: 0 28px 80px rgba(35, 48, 82, .13);
        }
        .brand { margin: 0 0 28px; color: #625fe0; font-size: 14px; font-weight: 900; letter-spacing: .4px; }
        h1 { margin: 0 0 8px; font-size: 27px; letter-spacing: -.8px; }
        .intro { margin: 0 0 26px; color: #778198; font-size: 14px; line-height: 1.6; }
        .field { margin-bottom: 18px; }
        label { display: block; margin-bottom: 8px; color: #36435b; font-size: 13px; font-weight: 700; }
        input {
            width: 100%;
            min-height: 48px;
            border: 1px solid #dfe4ee;
            border-radius: 11px;
            outline: 0;
            padding: 0 14px;
            background: #fbfcfe;
            color: #17243b;
            font: inherit;
        }
        input:focus { border-color: #7771ed; box-shadow: 0 0 0 4px rgba(119,113,237,.13); }
        .hint { display: block; margin-top: 6px; color: #929aae; font-size: 11px; }
        .error {
            margin: 0 0 18px;
            border: 1px solid #ffd3d0;
            border-radius: 10px;
            padding: 11px 13px;
            background: #fff5f4;
            color: #b5413a;
            font-size: 13px;
        }
        .submit {
            width: 100%;
            min-height: 49px;
            border: 0;
            border-radius: 11px;
            background: #625fe0;
            color: #fff;
            font: inherit;
            font-size: 14px;
            font-weight: 800;
            cursor: pointer;
        }
        .submit:hover { background: #514ecb; }
        .switch-link, .back-link { display: block; text-align: center; text-decoration: none; font-size: 13px; font-weight: 700; }
        .switch-link { margin-top: 20px; color: #514ecb; }
        .back-link { margin-top: 14px; color: #727d92; }
        @media (max-width: 480px) { .auth-card { padding: 28px 23px; } }
    </style>
</head>
<body>
    <main class="auth-card">
        <p class="brand">LQ · LEXIQUEST SISWA</p>
        <h1>{{ $isRegistration ? 'Buat akun siswa' : 'Login siswa' }}</h1>
        <p class="intro">
            {{ $isRegistration ? 'Buat akun dengan nama pengguna dan kata sandi agar skor permainan tersimpan pada akunmu.' : 'Masuk untuk bermain dan menyimpan skor pada akunmu.' }}
        </p>

        @if ($errors->any())
            <div class="error" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ $isRegistration ? route('student.register.store') : route('student.login.store') }}">
            @csrf
            <div class="field">
                <label for="name">Nama pengguna</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="username" maxlength="100" required autofocus>
            </div>
            <div class="field">
                <label for="password">Kata sandi</label>
                <input id="password" name="password" type="password" autocomplete="{{ $isRegistration ? 'new-password' : 'current-password' }}" {{ $isRegistration ? 'minlength=12' : '' }} required>
                @if ($isRegistration)
                    <span class="hint">Minimal 12 karakter.</span>
                @endif
            </div>
            @if ($isRegistration)
                <div class="field">
                    <label for="password_confirmation">Ulangi kata sandi</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="12" required>
                </div>
            @endif
            <button class="submit" type="submit">{{ $isRegistration ? 'Buat akun dan lanjutkan' : 'Masuk dan mulai bermain' }}</button>
        </form>

        @if ($isRegistration)
            <a class="switch-link" href="{{ route('student.login') }}">Sudah punya akun? Login</a>
        @else
            <a class="switch-link" href="{{ route('student.register') }}">Belum punya akun? Daftar sebagai siswa</a>
        @endif
        <a class="back-link" href="{{ route('home') }}">← Kembali ke pilihan login</a>
    </main>
</body>
</html>
