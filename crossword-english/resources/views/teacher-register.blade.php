<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#f5f7fb">
    <title>Buat Akun Guru — LexiQuest</title>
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
        .layout {
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(360px, 430px);
            width: min(940px, 100%);
            min-height: 580px;
            overflow: hidden;
            border: 1px solid #e8ebf3;
            border-radius: 28px;
            background: #fff;
            box-shadow: 0 28px 80px rgba(35, 48, 82, .13);
        }
        .welcome {
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 42px;
            color: #fff;
            background: linear-gradient(145deg, #5558cf, #7771ed 60%, #9084f5);
        }
        .welcome::after, .welcome::before {
            position: absolute;
            content: "";
            border: 1px solid rgba(255,255,255,.18);
            border-radius: 50%;
            pointer-events: none;
        }
        .welcome::before { width: 360px; height: 360px; right: -125px; top: 100px; }
        .welcome::after { width: 260px; height: 260px; right: -76px; top: 150px; }
        .brand { display: flex; align-items: center; gap: 12px; position: relative; z-index: 1; }
        .brand-mark {
            display: grid;
            width: 46px;
            height: 46px;
            place-items: center;
            border: 1px solid rgba(255,255,255,.25);
            border-radius: 15px;
            background: rgba(255,255,255,.16);
            font-size: 15px;
            font-weight: 900;
            letter-spacing: -1px;
        }
        .brand-name { font-size: 18px; font-weight: 800; letter-spacing: -.4px; }
        .copy { position: relative; z-index: 1; max-width: 360px; margin: 60px 0; }
        .eyebrow { color: #dcd9ff; font-size: 12px; font-weight: 800; letter-spacing: 1.8px; text-transform: uppercase; }
        .copy h1 { margin: 12px 0; font-size: clamp(36px, 5vw, 52px); line-height: 1.06; letter-spacing: -2px; }
        .copy p, .footer { color: rgba(255,255,255,.78); line-height: 1.7; }
        .footer { position: relative; z-index: 1; margin: 0; font-size: 13px; }
        .form-panel { display: flex; flex-direction: column; justify-content: center; padding: 48px; }
        .form-panel h2 { margin: 0 0 8px; font-size: 28px; letter-spacing: -.8px; }
        .intro { margin: 0 0 25px; color: #778198; font-size: 14px; line-height: 1.6; }
        .field { margin-bottom: 17px; }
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
            margin: 0 0 16px;
            border: 1px solid #ffd3d0;
            border-radius: 10px;
            padding: 11px 13px;
            background: #fff5f4;
            color: #b5413a;
            font-size: 13px;
        }
        .warning {
            margin: 0 0 18px;
            border: 1px solid #f2dfad;
            border-radius: 10px;
            padding: 11px 13px;
            background: #fff9e9;
            color: #735b1e;
            font-size: 12px;
            line-height: 1.55;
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
            box-shadow: 0 8px 18px rgba(98,95,224,.22);
            transition: transform .15s, background .15s;
        }
        .submit:hover { transform: translateY(-1px); background: #514ecb; }
        .back-link { display: block; margin-top: 20px; color: #727d92; text-align: center; text-decoration: none; font-size: 13px; font-weight: 700; }
        .back-link:hover { color: #514ecb; }
        @media (max-width: 700px) {
            .layout { grid-template-columns: 1fr; max-width: 440px; min-height: auto; }
            .welcome { min-height: 210px; padding: 24px; }
            .copy { margin: 28px 0 0; }
            .copy h1 { font-size: 34px; }
            .copy p, .footer { display: none; }
            .form-panel { padding: 30px 24px; }
        }
    </style>
</head>
<body>
    <main class="layout">
        <section class="welcome">
            <div class="brand">
                <span class="brand-mark">LQ</span>
                <span class="brand-name">LexiQuest</span>
            </div>
            <div class="copy">
                <span class="eyebrow">Teacher workspace</span>
                <h1>Mulai mengajar dengan seru.</h1>
                <p>Buat akun untuk menyusun dan mengelola latihan bahasa Inggris.</p>
            </div>
            <p class="footer">Satu akun · Nama pengguna dan kata sandi</p>
        </section>

        <section class="form-panel">
            <h2>Buat akun guru</h2>
            <p class="intro">Daftar tanpa email. Gunakan nama pengguna unik untuk masuk nanti.</p>

            <div class="warning">
                Pendaftaran terbuka. Siapa pun yang membuat akun akan mendapatkan akses untuk mengelola bank soal.
            </div>

            @if ($errors->any())
                <div class="error" role="alert">{{ $errors->first() }}</div>
            @endif

            <form method="POST" action="{{ route('teacher.register.store') }}">
                @csrf
                <div class="field">
                    <label for="name">Nama pengguna</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" autocomplete="username" maxlength="255" required autofocus>
                </div>
                <div class="field">
                    <label for="password">Kata sandi</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" minlength="12" required>
                    <span class="hint">Minimal 12 karakter.</span>
                </div>
                <div class="field">
                    <label for="password_confirmation">Ulangi kata sandi</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="12" required>
                </div>
                <button class="submit" type="submit">Buat akun dan lanjutkan <span aria-hidden="true">→</span></button>
            </form>

            <a class="back-link" href="{{ route('login') }}">Sudah punya akun? Login</a>
        </section>
    </main>
</body>
</html>
