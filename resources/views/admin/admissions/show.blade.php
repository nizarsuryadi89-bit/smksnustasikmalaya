<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Detail {{ $admission->registration_number }} — Admin SPMB</title>
    <style>
        :root { --navy:#0a2238; --blue:#0a8ec0; --green:#16923a; --gold:#f6dc2a; --red:#c81e1e; --ink:#12263a; --muted:#52677b; --bg:#f3f7fa; --border:#dce6ee; }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--bg); color: var(--ink); font: 14.5px/1.6 Inter, system-ui, -apple-system, "Segoe UI", sans-serif; }
        a { color: inherit; text-decoration: none; }
        .topbar { background: var(--navy); color: #fff; border-bottom: 4px solid var(--green); }
        .container { width: min(920px, calc(100% - 36px)); margin: 0 auto; }
        .topbar-inner { height: 66px; display: flex; align-items: center; justify-content: space-between; gap: 14px; }
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 6px;
            padding: 9px 16px; border-radius: 999px; font: inherit; font-size: 13px; font-weight: 700;
            border: 1px solid transparent; cursor: pointer;
        }
        .btn-primary { background: var(--blue); color: #fff; }
        .btn-ghost { background: rgba(255,255,255,0.12); border-color: rgba(255,255,255,0.22); color: #fff; }
        .btn-danger { background: #fdecec; border-color: #f5bcbc; color: var(--red); }
        main { padding: 28px 0 56px; }
        .alert { background: #e9f7ed; border: 1px solid #a9deb7; color: #125c2b; border-radius: 12px; padding: 11px 16px; margin-bottom: 18px; font-weight: 600; font-size: 13.5px; }
        .card { background: #fff; border: 1px solid var(--border); border-radius: 20px; padding: 26px 28px; margin-bottom: 20px; }
        h1 { margin: 0 0 6px; font-size: 22px; color: var(--navy); }
        .grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-top: 16px; }
        .item { background: #f8fbfd; border: 1px solid var(--border); border-radius: 12px; padding: 11px 14px; }
        .item.full { grid-column: 1 / -1; }
        .item small { display: block; font-size: 11px; text-transform: uppercase; color: var(--muted); font-weight: 700; }
        .item strong { font-size: 14px; color: var(--navy); }
        label { display: block; font-size: 13px; font-weight: 700; margin-bottom: 6px; }
        select, textarea { width: 100%; padding: 10px 13px; border-radius: 11px; border: 1px solid var(--border); font: inherit; font-size: 14px; background: #f8fbfd; }
        .field { margin-bottom: 14px; }
        @media (max-width: 640px) { .grid { grid-template-columns: 1fr; } .card { padding: 20px; } }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="container topbar-inner">
            <strong style="font-size:15px;">Detail Pendaftar {{ $admission->registration_number }}</strong>
            <a href="{{ route('admin.admissions.index') }}" class="btn btn-ghost">← Kembali ke Daftar</a>
        </div>
    </header>

    <main>
        <div class="container">
            @if (session('status'))
                <div class="alert">{{ session('status') }}</div>
            @endif

            <section class="card">
                <h1>{{ $admission->full_name }}</h1>
                <div style="font-size:13.5px;color:var(--muted);">
                    Nomor Pendaftaran: <strong>{{ $admission->registration_number }}</strong> • Tahun Ajaran {{ $admission->academic_year }}
                </div>

                <div class="grid">
                    <div class="item"><small>Program Keahlian</small><strong>{{ $admission->majorLabel() }}</strong></div>
                    <div class="item"><small>Status Saat Ini</small><strong>{{ $admission->statusLabel() }}</strong></div>
                    <div class="item"><small>NISN</small><strong>{{ $admission->nisn ?: '-' }}</strong></div>
                    <div class="item"><small>Jenis Kelamin</small><strong>{{ $admission->genderLabel() }}</strong></div>
                    <div class="item"><small>Tempat, Tanggal Lahir</small><strong>{{ $admission->birth_place }}, {{ $admission->birth_date->translatedFormat('d F Y') }}</strong></div>
                    <div class="item"><small>Asal Sekolah</small><strong>{{ $admission->origin_school }}</strong></div>
                    <div class="item"><small>Nama Orang Tua / Wali</small><strong>{{ $admission->parent_name }}</strong></div>
                    <div class="item"><small>No. HP / WhatsApp</small><strong>{{ $admission->phone }}</strong></div>
                    <div class="item full"><small>Alamat Lengkap</small><strong>{{ $admission->address }}</strong></div>
                    @if ($admission->notes)
                        <div class="item full"><small>Catatan Pendaftar</small><strong>{{ $admission->notes }}</strong></div>
                    @endif
                </div>
            </section>

            <section class="card">
                <h2 style="margin:0 0 14px;font-size:18px;color:var(--navy);">Verifikasi &amp; Pembaruan Status</h2>
                <form method="post" action="{{ route('admin.admissions.update-status', $admission) }}">
                    @csrf
                    @method('PATCH')
                    <div class="field">
                        <label for="status">Status Pendaftaran</label>
                        <select id="status" name="status" required>
                            @foreach ($statuses as $key => $label)
                                <option value="{{ $key }}" @selected(old('status', $admission->status) === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="admin_notes">Catatan Panitia (terlihat saat pendaftar cek status)</label>
                        <textarea id="admin_notes" name="admin_notes" rows="3" maxlength="500" placeholder="Contoh: Silakan bawa berkas asli ke ruang panitia hari Senin pukul 08.00 WIB.">{{ old('admin_notes', $admission->admin_notes) }}</textarea>
                    </div>
                    <div style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:10px;">
                        <button type="submit" class="btn btn-primary">Simpan Status</button>
                    </div>
                </form>

                <form method="post" action="{{ route('admin.admissions.destroy', $admission) }}" style="margin-top:14px;" onsubmit="return confirm('Hapus permanen data pendaftar ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus Data Pendaftar</button>
                </form>
            </section>
        </div>
    </main>
</body>
</html>
