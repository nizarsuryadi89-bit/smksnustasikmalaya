<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Kelola Pendaftar SPMB — Admin SMKS NU Tasikmalaya</title>
    <style>
        :root { --navy:#0a2238; --blue:#0a8ec0; --blue-bright:#1799cf; --green:#16923a; --gold:#f6dc2a; --red:#c81e1e; --ink:#12263a; --muted:#52677b; --bg:#f3f7fa; --border:#dce6ee; }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--bg); color: var(--ink); font: 14.5px/1.6 Inter, system-ui, -apple-system, "Segoe UI", sans-serif; }
        a { color: inherit; text-decoration: none; }
        .topbar { background: var(--navy); color: #fff; border-bottom: 4px solid var(--green); }
        .container { width: min(1180px, calc(100% - 36px)); margin: 0 auto; }
        .topbar-inner { height: 68px; display: flex; align-items: center; justify-content: space-between; gap: 14px; }
        .top-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 6px;
            padding: 8px 14px; border-radius: 999px; font: inherit; font-size: 12.5px; font-weight: 700;
            border: 1px solid transparent; cursor: pointer; white-space: nowrap;
        }
        .btn-primary { background: linear-gradient(135deg, var(--blue-bright), var(--blue)); color: #fff; }
        .btn-green { background: var(--green); color: #fff; }
        .btn-gold { background: var(--gold); color: var(--navy); }
        .btn-ghost { background: rgba(255,255,255,0.12); border-color: rgba(255,255,255,0.22); color: #fff; }
        .btn-outline { background: #fff; border-color: var(--border); color: var(--navy); }
        .btn-danger { background: #fdecec; border-color: #f5bcbc; color: var(--red); }
        main { padding: 28px 0 56px; }
        .alert { background: #e9f7ed; border: 1px solid #a9deb7; color: #125c2b; border-radius: 12px; padding: 11px 16px; margin-bottom: 18px; font-weight: 600; font-size: 13.5px; }
        .stats { display: grid; grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 12px; margin-bottom: 20px; }
        .stat { background: #fff; border: 1px solid var(--border); border-radius: 14px; padding: 14px 16px; }
        .stat strong { display: block; font-size: 24px; color: var(--navy); line-height: 1.1; }
        .stat span { font-size: 11.5px; font-weight: 700; color: var(--muted); }
        .panel { background: #fff; border: 1px solid var(--border); border-radius: 18px; overflow: hidden; }
        .panel-head { padding: 18px 20px; border-bottom: 1px solid var(--border); display: flex; flex-wrap: wrap; gap: 12px; align-items: center; justify-content: space-between; }
        .panel-head h1 { margin: 0; font-size: 18px; color: var(--navy); }
        .filters { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
        .input, select { padding: 8px 12px; border-radius: 999px; border: 1px solid var(--border); font: inherit; font-size: 13px; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; min-width: 820px; border-collapse: collapse; font-size: 13.5px; }
        th, td { padding: 12px 15px; border-bottom: 1px solid var(--border); text-align: left; vertical-align: middle; }
        th { background: #f8fbfd; font-size: 11.5px; text-transform: uppercase; letter-spacing: 0.04em; color: var(--muted); }
        .pill { display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 800; background: #eef4f9; color: var(--navy); }
        .pill.menunggu { background: #fff4d6; color: #8c6200; }
        .pill.diverifikasi { background: rgba(10,142,192,0.14); color: var(--blue); }
        .pill.diterima { background: rgba(22,146,58,0.14); color: var(--green); }
        .pill.ditolak { background: #fdecec; color: var(--red); }
        .empty { padding: 40px 20px; text-align: center; color: var(--muted); }
        @media (max-width: 960px) { .stats { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
        @media (max-width: 600px) { .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="container topbar-inner">
            <strong style="font-size:15px;">Admin SPMB — SMKS NU Tasikmalaya</strong>
            <div class="top-actions">
                <a href="{{ route('admin.articles.index') }}" class="btn btn-ghost">Berita</a>
                <a href="{{ route('admin.hero.edit') }}" class="btn btn-ghost">Header Hero</a>
                <a href="{{ route('spmb.index') }}" target="_blank" class="btn btn-ghost">Form Publik ↗</a>
                <form method="post" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-gold">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <main>
        <div class="container">
            @if (session('status'))
                <div class="alert">{{ session('status') }}</div>
            @endif

            <div class="stats">
                <div class="stat"><strong>{{ $summary['total'] }}</strong><span>Total Pendaftar</span></div>
                <div class="stat"><strong>{{ $summary['menunggu'] }}</strong><span>Menunggu</span></div>
                <div class="stat"><strong>{{ $summary['diverifikasi'] }}</strong><span>Diverifikasi</span></div>
                <div class="stat"><strong>{{ $summary['diterima'] }}</strong><span>Diterima</span></div>
                <div class="stat"><strong>{{ $summary['pplg'] }}</strong><span>PPLG / RPL</span></div>
                <div class="stat"><strong>{{ $summary['tbsm'] }}</strong><span>TO / TBSM</span></div>
            </div>

            <div class="panel">
                <div class="panel-head">
                    <h1>Daftar Calon Murid Baru</h1>
                    <div class="filters">
                        <form method="get" action="{{ route('admin.admissions.index') }}" style="display:flex;gap:8px;flex-wrap:wrap;">
                            <input type="search" name="q" value="{{ $search }}" placeholder="Nama / no. daftar / asal..." class="input">
                            <select name="major" onchange="this.form.submit()">
                                <option value="">Semua Jurusan</option>
                                @foreach ($majors as $key => $label)
                                    <option value="{{ $key }}" @selected($major === $key)>{{ strtoupper($key) }}</option>
                                @endforeach
                            </select>
                            <select name="status" onchange="this.form.submit()">
                                <option value="">Semua Status</option>
                                @foreach ($statuses as $key => $label)
                                    <option value="{{ $key }}" @selected($status === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-outline">Filter</button>
                        </form>
                        <a href="{{ route('admin.admissions.export', array_filter(['status' => $status, 'major' => $major, 'q' => $search])) }}" class="btn btn-green">Export CSV</a>
                    </div>
                </div>

                @if ($admissions->isEmpty())
                    <div class="empty">Belum ada pendaftar yang sesuai filter.</div>
                @else
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>No. Daftar</th>
                                    <th>Nama Lengkap</th>
                                    <th>Asal Sekolah</th>
                                    <th>Jurusan</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($admissions as $item)
                                    <tr>
                                        <td style="font-weight:800;white-space:nowrap;">{{ $item->registration_number }}</td>
                                        <td>
                                            <strong style="color:var(--navy);">{{ $item->full_name }}</strong>
                                            <div style="font-size:12px;color:var(--muted);">{{ $item->genderLabel() }} • Orang tua: {{ $item->parent_name }}</div>
                                        </td>
                                        <td>{{ $item->origin_school }}</td>
                                        <td>{{ strtoupper($item->major) }}</td>
                                        <td><span class="pill {{ $item->status }}">{{ $item->statusLabel() }}</span></td>
                                        <td style="white-space:nowrap;">{{ $item->created_at?->format('d/m/Y') }}</td>
                                        <td>
                                            <div style="display:flex;gap:6px;">
                                                <a href="{{ route('admin.admissions.show', $item) }}" class="btn btn-primary">Detail</a>
                                                <form method="post" action="{{ route('admin.admissions.destroy', $item) }}" onsubmit="return confirm('Hapus data pendaftar ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger">Hapus</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if ($admissions->hasPages())
                        <div style="padding:14px 20px;">{{ $admissions->links() }}</div>
                    @endif
                @endif
            </div>
        </div>
    </main>
</body>
</html>
