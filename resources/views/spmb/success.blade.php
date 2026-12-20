<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Bukti Pendaftaran SPMB — {{ $admission->registration_number }}</title>
    <style>
        :root { --navy:#0a2238; --blue:#0a8ec0; --green:#16923a; --gold:#f6dc2a; --muted:#52677b; --border:#dce6ee; }
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px;
            background: #f3f7fa; font: 15px/1.6 Inter, system-ui, -apple-system, "Segoe UI", sans-serif; color: var(--navy);
        }
        a { color: inherit; text-decoration: none; }
        .card {
            width: min(620px, 100%); background: #fff; border: 1px solid var(--border);
            border-radius: 22px; padding: 34px 32px; box-shadow: 0 18px 44px rgba(10,34,56,0.1);
            border-top: 6px solid var(--green);
        }
        .check-badge {
            width: 56px; height: 56px; border-radius: 50%; background: rgba(22,146,58,0.14);
            color: var(--green); display: grid; place-items: center; font-size: 26px; font-weight: 900; margin-bottom: 14px;
        }
        h1 { margin: 0 0 6px; font-size: 24px; }
        .sub { margin: 0 0 22px; font-size: 14px; color: var(--muted); }
        .reg-box {
            background: linear-gradient(135deg, #0a2238, #0d3d35); color: #fff;
            border-radius: 16px; padding: 18px 20px; text-align: center; margin-bottom: 20px;
        }
        .reg-box small { display: block; font-size: 11.5px; letter-spacing: 0.08em; text-transform: uppercase; color: var(--gold); font-weight: 700; }
        .reg-box strong { font-size: 28px; letter-spacing: 0.05em; }
        .detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 22px; }
        .detail { background: #f8fbfd; border: 1px solid var(--border); border-radius: 12px; padding: 11px 13px; }
        .detail small { display: block; font-size: 11px; text-transform: uppercase; color: var(--muted); font-weight: 700; }
        .detail strong { font-size: 13.5px; color: var(--navy); }
        .actions { display: flex; flex-wrap: wrap; gap: 10px; }
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 7px;
            padding: 10px 18px; border-radius: 999px; font: inherit; font-size: 13.5px; font-weight: 700;
            border: 1px solid transparent; cursor: pointer;
        }
        .btn-green { background: var(--green); color: #fff; }
        .btn-primary { background: var(--blue); color: #fff; }
        .btn-outline { background: #fff; border-color: var(--border); color: var(--navy); }
        @media print {
            body { background: #fff; padding: 0; }
            .card { box-shadow: none; border: 1px solid #ccc; }
            .no-print { display: none !important; }
        }
        @media (max-width: 560px) { .detail-grid { grid-template-columns: 1fr; } .card { padding: 22px; } }
    </style>
</head>
<body>
    <main class="card">
        <div class="check-badge">✓</div>
        <h1>Pendaftaran Berhasil Dikirim</h1>
        <p class="sub">Simpan atau cetak bukti ini. Gunakan <strong>Nomor Pendaftaran</strong> dan <strong>Tanggal Lahir</strong> untuk memantau status verifikasi.</p>

        <div class="reg-box">
            <small>Nomor Pendaftaran Anda</small>
            <strong>{{ $admission->registration_number }}</strong>
        </div>

        <div class="detail-grid">
            <div class="detail"><small>Nama Lengkap</small><strong>{{ $admission->full_name }}</strong></div>
            <div class="detail"><small>Program Keahlian</small><strong>{{ $admission->majorLabel() }}</strong></div>
            <div class="detail"><small>Asal Sekolah</small><strong>{{ $admission->origin_school }}</strong></div>
            <div class="detail"><small>Status Saat Ini</small><strong>{{ $admission->statusLabel() }}</strong></div>
            <div class="detail"><small>Tahun Ajaran</small><strong>{{ $admission->academic_year }}</strong></div>
            <div class="detail"><small>Tanggal Daftar</small><strong>{{ $admission->created_at?->translatedFormat('d F Y, H:i') }}</strong></div>
        </div>

        <div class="actions no-print">
            <button type="button" onclick="window.print()" class="btn btn-primary">Cetak Bukti</button>
            <a href="{{ $admission->whatsappConfirmationUrl() }}" target="_blank" rel="noopener noreferrer" class="btn btn-green">Konfirmasi WhatsApp Panitia</a>
            <a href="{{ route('spmb.check') }}" class="btn btn-outline">Cek Status</a>
            <a href="{{ route('home') }}" class="btn btn-outline">← Beranda</a>
        </div>
    </main>
</body>
</html>
