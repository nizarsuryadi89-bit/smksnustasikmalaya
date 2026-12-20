<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Cek Status Pendaftaran SPMB — SMKS NU Tasikmalaya</title>
    <style>
        :root { --navy:#0a2238; --blue:#0a8ec0; --green:#16923a; --gold:#f6dc2a; --red:#c81e1e; --muted:#52677b; --border:#dce6ee; }
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px;
            background: radial-gradient(circle at 80% 15%, rgba(23,153,207,0.22), transparent 45%),
                linear-gradient(135deg, #071b2d 0%, #0d2f4b 58%, #0b3c39 100%);
            font: 15px/1.6 Inter, system-ui, -apple-system, "Segoe UI", sans-serif; color: var(--navy);
        }
        a { color: inherit; text-decoration: none; }
        .card {
            width: min(560px, 100%); background: #fff; border-radius: 22px; padding: 32px;
            box-shadow: 0 24px 56px rgba(0,0,0,0.3); border-top: 5px solid var(--gold);
        }
        h1 { margin: 0 0 6px; font-size: 22px; color: var(--navy); }
        .sub { margin: 0 0 20px; font-size: 13.5px; color: var(--muted); }
        .field { margin-bottom: 14px; }
        label { display: block; font-size: 13px; font-weight: 700; margin-bottom: 5px; }
        input {
            width: 100%; padding: 10px 13px; border-radius: 11px; border: 1px solid var(--border);
            font: inherit; font-size: 14px; background: #f8fbfd;
        }
        input:focus { outline: none; border-color: var(--blue); background: #fff; }
        .btn {
            display: inline-flex; align-items: center; justify-content: center; width: 100%;
            padding: 12px 18px; border-radius: 999px; border: 0; cursor: pointer;
            font: inherit; font-size: 14px; font-weight: 800; color: #fff; background: var(--blue);
        }
        .result {
            margin-top: 22px; padding: 18px; border-radius: 16px; border: 1px solid var(--border); background: #f8fbfd;
        }
        .result.empty { background: #fdecec; border-color: #f5bcbc; color: var(--red); font-weight: 600; font-size: 13.5px; }
        .status-pill {
            display: inline-block; padding: 4px 12px; border-radius: 999px; font-size: 12px; font-weight: 800;
            background: rgba(10,142,192,0.14); color: var(--blue); margin-bottom: 10px;
        }
        .status-pill.diterima { background: rgba(22,146,58,0.15); color: var(--green); }
        .status-pill.ditolak { background: #fdecec; color: var(--red); }
        .row { display: flex; justify-content: space-between; gap: 12px; padding: 6px 0; border-bottom: 1px solid var(--border); font-size: 13.5px; }
        .row:last-child { border-bottom: 0; }
        .row span { color: var(--muted); }
        .links {
            margin-top: 20px; padding-top: 16px; border-top: 1px solid var(--border);
            display: flex; justify-content: space-between; font-size: 13px; font-weight: 600; color: var(--muted);
        }
        .links a:hover { color: var(--blue); }
    </style>
</head>
<body>
    <main class="card">
        <h1>Cek Status Pendaftaran SPMB</h1>
        <p class="sub">Masukkan Nomor Pendaftaran dan Tanggal Lahir calon murid untuk melihat status verifikasi terbaru.</p>

        @if ($errors->any())
            <div class="result empty" style="margin:0 0 16px;">{{ $errors->first() }}</div>
        @endif

        <form method="post" action="{{ route('spmb.status') }}">
            @csrf
            <div class="field">
                <label for="registration_number">Nomor Pendaftaran</label>
                <input id="registration_number" type="text" name="registration_number" value="{{ old('registration_number', $registrationNumber) }}" required placeholder="Contoh: SPMB-2026-0001">
            </div>
            <div class="field">
                <label for="birth_date">Tanggal Lahir Calon Murid</label>
                <input id="birth_date" type="date" name="birth_date" value="{{ old('birth_date', $birthDate) }}" required>
            </div>
            <button type="submit" class="btn">Cek Status Sekarang</button>
        </form>

        @if ($searched)
            @if ($admission)
                <div class="result">
                    <span class="status-pill {{ $admission->status }}">{{ $admission->statusLabel() }}</span>
                    <div class="row"><span>No. Pendaftaran</span><strong>{{ $admission->registration_number }}</strong></div>
                    <div class="row"><span>Nama Lengkap</span><strong>{{ $admission->full_name }}</strong></div>
                    <div class="row"><span>Program Keahlian</span><strong>{{ $admission->majorLabel() }}</strong></div>
                    <div class="row"><span>Asal Sekolah</span><strong>{{ $admission->origin_school }}</strong></div>
                    @if ($admission->admin_notes)
                        <div class="row"><span>Catatan Panitia</span><strong>{{ $admission->admin_notes }}</strong></div>
                    @endif
                </div>
            @else
                <div class="result empty">
                    Data pendaftaran tidak ditemukan. Pastikan Nomor Pendaftaran dan Tanggal Lahir sudah sesuai.
                </div>
            @endif
        @endif

        <div class="links">
            <a href="{{ route('spmb.index') }}">← Formulir SPMB</a>
            <a href="{{ route('home') }}">Beranda Sekolah</a>
        </div>
    </main>
</body>
</html>
