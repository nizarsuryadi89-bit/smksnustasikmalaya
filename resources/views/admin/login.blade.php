<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Login Admin Portal Berita — SMKS NU Tasikmalaya</title>
    <style>
        :root {
            --navy: #0a2238; --blue: #0a8ec0; --blue-bright: #1799cf;
            --green: #16923a; --gold: #f6dc2a; --red: #c81e1e;
            --border: #dce6ee; --muted: #52677b;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 20px;
            background: radial-gradient(circle at 80% 15%, rgba(23,153,207,0.28), transparent 45%),
                linear-gradient(135deg, #071b2d 0%, #0d2f4b 58%, #0b3c39 100%);
            font: 15px/1.6 Inter, system-ui, -apple-system, "Segoe UI", sans-serif;
            color: var(--navy);
        }
        .card {
            width: min(430px, 100%); background: #fff; border-radius: 22px; padding: 34px 32px;
            box-shadow: 0 24px 60px rgba(0,0,0,0.32); border-top: 5px solid var(--gold);
        }
        .brand { display: flex; align-items: center; gap: 12px; margin-bottom: 22px; }
        .brand-logo {
            width: 44px; height: 44px; border-radius: 50%;
            background: linear-gradient(145deg, #1b9f42, #0f6829);
            border: 2px solid var(--gold); color: var(--gold);
            font-weight: 900; font-size: 13px; display: grid; place-items: center; flex-shrink: 0;
        }
        h1 { margin: 0; font-size: 19px; color: var(--navy); line-height: 1.25; }
        .sub { font-size: 12.5px; color: var(--muted); }
        .field { margin-bottom: 16px; }
        label { display: block; font-size: 13px; font-weight: 700; color: var(--navy); margin-bottom: 6px; }
        input[type="email"], input[type="password"] {
            width: 100%; padding: 11px 14px; border-radius: 11px; border: 1px solid var(--border);
            font: inherit; font-size: 14px; color: var(--navy); background: #f8fbfd;
        }
        input:focus { outline: none; border-color: var(--blue); background: #fff; box-shadow: 0 0 0 3px rgba(10,142,192,0.14); }
        .remember { display: flex; align-items: center; gap: 8px; font-size: 13px; color: var(--muted); margin-bottom: 18px; }
        .error-box {
            background: #fdecec; border: 1px solid #f5bcbc; color: var(--red);
            border-radius: 11px; padding: 10px 13px; font-size: 13px; margin-bottom: 16px;
        }
        .btn {
            width: 100%; padding: 12px 18px; border-radius: 999px; border: 0; cursor: pointer;
            font: inherit; font-size: 14px; font-weight: 800; color: #fff;
            background: linear-gradient(135deg, var(--blue-bright), var(--blue));
            box-shadow: 0 10px 22px rgba(10,142,192,0.28);
        }
        .btn:hover { filter: brightness(1.06); }
        .links {
            margin-top: 18px; padding-top: 16px; border-top: 1px solid var(--border);
            display: flex; justify-content: space-between; font-size: 12.5px; font-weight: 600; color: var(--muted);
        }
        .links a:hover { color: var(--blue); }
    </style>
</head>
<body>
    <main class="card">
        <div class="brand">
            <div class="brand-logo">NU</div>
            <div>
                <h1>Login Admin Portal Berita</h1>
                <div class="sub">SMKS NU Tasikmalaya</div>
            </div>
        </div>

        @if ($errors->any())
            <div class="error-box" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="post" action="{{ route('admin.login.store') }}">
            @csrf
            <div class="field">
                <label for="email">Email Administrator</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email" placeholder="admin@smknutasikmalaya.sch.id">
            </div>

            <div class="field">
                <label for="password">Kata Sandi</label>
                <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="Masukkan kata sandi">
            </div>

            <label class="remember">
                <input type="checkbox" name="remember" value="1">
                <span>Ingat sesi login di perangkat ini</span>
            </label>

            <button type="submit" class="btn">Masuk ke Panel Admin</button>
        </form>

        <div class="links">
            <a href="{{ route('home') }}">← Kembali ke Beranda</a>
            <a href="{{ route('news.index') }}">Lihat Berita Publik</a>
        </div>
    </main>
</body>
</html>
