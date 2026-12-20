<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Kelola Berita — Panel Admin SMKS NU Tasikmalaya</title>
    <style>
        :root {
            --navy: #0a2238; --blue: #0a8ec0; --blue-bright: #1799cf;
            --green: #16923a; --gold: #f6dc2a; --red: #c81e1e;
            --ink: #12263a; --muted: #52677b; --bg: #f3f7fa; --border: #dce6ee;
        }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--bg); color: var(--ink); font: 14.5px/1.6 Inter, system-ui, -apple-system, "Segoe UI", sans-serif; }
        a { color: inherit; text-decoration: none; }
        .topbar {
            background: var(--navy); color: #fff; border-bottom: 4px solid var(--green);
        }
        .container { width: min(1160px, calc(100% - 36px)); margin: 0 auto; }
        .topbar-inner { height: 68px; display: flex; align-items: center; justify-content: space-between; gap: 14px; }
        .brand { display: flex; align-items: center; gap: 10px; }
        .logo {
            width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(145deg, #1b9f42, #0f6829);
            border: 2px solid var(--gold); color: var(--gold); font-weight: 900; font-size: 11px; display: grid; place-items: center;
        }
        .brand strong { display: block; font-size: 14px; }
        .brand small { display: block; font-size: 11px; color: #b5ccdc; }
        .top-actions { display: flex; align-items: center; gap: 10px; }
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 6px;
            padding: 8px 15px; border-radius: 999px; font: inherit; font-size: 12.5px; font-weight: 700;
            border: 1px solid transparent; cursor: pointer; white-space: nowrap;
        }
        .btn-primary { background: linear-gradient(135deg, var(--blue-bright), var(--blue)); color: #fff; }
        .btn-green { background: var(--green); color: #fff; }
        .btn-gold { background: var(--gold); color: var(--navy); }
        .btn-ghost { background: rgba(255,255,255,0.12); border-color: rgba(255,255,255,0.22); color: #fff; }
        .btn-outline { background: #fff; border-color: var(--border); color: var(--navy); }
        .btn-danger { background: #fdecec; border-color: #f5bcbc; color: var(--red); }
        main { padding: 28px 0 56px; }
        .alert {
            background: #e9f7ed; border: 1px solid #a9deb7; color: #125c2b;
            border-radius: 12px; padding: 11px 16px; margin-bottom: 18px; font-weight: 600; font-size: 13.5px;
        }
        .stats { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; margin-bottom: 22px; }
        .stat { background: #fff; border: 1px solid var(--border); border-radius: 14px; padding: 16px 18px; }
        .stat strong { display: block; font-size: 26px; color: var(--navy); line-height: 1.1; }
        .stat span { font-size: 12px; font-weight: 700; color: var(--muted); }
        .panel { background: #fff; border: 1px solid var(--border); border-radius: 18px; overflow: hidden; }
        .panel-head {
            padding: 18px 20px; border-bottom: 1px solid var(--border);
            display: flex; flex-wrap: wrap; gap: 12px; align-items: center; justify-content: space-between;
        }
        .panel-head h1 { margin: 0; font-size: 18px; color: var(--navy); }
        .filters { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
        .input, select {
            padding: 8px 12px; border-radius: 999px; border: 1px solid var(--border); font: inherit; font-size: 13px;
        }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; min-width: 760px; border-collapse: collapse; font-size: 13.5px; }
        th, td { padding: 12px 16px; border-bottom: 1px solid var(--border); text-align: left; vertical-align: middle; }
        th { background: #f8fbfd; font-size: 11.5px; text-transform: uppercase; letter-spacing: 0.04em; color: var(--muted); }
        .status-pill {
            display: inline-block; padding: 3px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 800;
        }
        .status-pub { background: rgba(22,146,58,0.12); color: var(--green); }
        .status-draft { background: #fff4d6; color: #8c6200; }
        .row-actions { display: flex; gap: 6px; flex-wrap: wrap; }
        .row-actions form { display: inline; }
        .empty { padding: 40px 20px; text-align: center; color: var(--muted); }
        @media (max-width: 820px) {
            .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .top-actions .btn-ghost.hide-sm { display: none; }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="container topbar-inner">
            <a href="{{ route('admin.articles.index') }}" class="brand">
                <div class="logo">NU</div>
                <div>
                    <strong>Admin Portal Berita</strong>
                    <small>{{ auth()->user()->name }} ({{ auth()->user()->email }})</small>
                </div>
            </a>
            <div class="top-actions">
                <a href="{{ route('admin.admissions.index') }}" class="btn btn-ghost">SPMB</a>
                <a href="{{ route('admin.hero.edit') }}" class="btn btn-ghost">Header Hero</a>
                <a href="{{ route('news.index') }}" target="_blank" class="btn btn-ghost hide-sm">Portal Publik ↗</a>
                <a href="{{ route('home') }}" class="btn btn-ghost hide-sm">Beranda</a>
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
                <div class="stat"><strong>{{ $summary['total'] }}</strong><span>Total Berita</span></div>
                <div class="stat"><strong>{{ $summary['published'] }}</strong><span>Dipublikasikan</span></div>
                <div class="stat"><strong>{{ $summary['draft'] }}</strong><span>Draft</span></div>
                <div class="stat"><strong>{{ number_format($summary['views'], 0, ',', '.') }}</strong><span>Total Dibaca</span></div>
            </div>

            <div class="panel">
                <div class="panel-head">
                    <h1>Daftar Berita &amp; Pengumuman</h1>
                    <div class="filters">
                        <form method="get" action="{{ route('admin.articles.index') }}" style="display:flex;gap:8px;flex-wrap:wrap;">
                            <input type="search" name="q" value="{{ $search }}" placeholder="Cari judul..." class="input">
                            <select name="status" onchange="this.form.submit()">
                                <option value="">Semua Status</option>
                                <option value="published" @selected($status === 'published')>Dipublikasikan</option>
                                <option value="draft" @selected($status === 'draft')>Draft</option>
                            </select>
                            <button type="submit" class="btn btn-outline">Filter</button>
                        </form>
                        <a href="{{ route('admin.articles.create') }}" class="btn btn-green">+ Tambah Berita</a>
                    </div>
                </div>

                @if ($articles->isEmpty())
                    <div class="empty">Belum ada berita. Klik <strong>+ Tambah Berita</strong> untuk mulai menulis pengumuman sekolah.</div>
                @else
                    <div class="table-wrap">
                        <table>
                            <thead>
                                <tr>
                                    <th>Judul Berita</th>
                                    <th>Kategori</th>
                                    <th>Status</th>
                                    <th>Tanggal</th>
                                    <th>Dibaca</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($articles as $article)
                                    <tr>
                                        <td>
                                            <strong style="color:var(--navy);">{{ $article->title }}</strong>
                                            @if ($article->excerpt)
                                                <div style="font-size:12px;color:var(--muted);">{{ \Illuminate\Support\Str::limit($article->excerpt, 85) }}</div>
                                            @endif
                                        </td>
                                        <td>{{ $article->categoryLabel() }}</td>
                                        <td>
                                            @if ($article->is_published)
                                                <span class="status-pill status-pub">Publik</span>
                                            @else
                                                <span class="status-pill status-draft">Draft</span>
                                            @endif
                                        </td>
                                        <td style="white-space:nowrap;">{{ optional($article->published_at ?? $article->created_at)->format('d/m/Y') }}</td>
                                        <td>{{ number_format($article->views, 0, ',', '.') }}</td>
                                        <td>
                                            <div class="row-actions">
                                                <a href="{{ route('news.show', $article) }}" target="_blank" class="btn btn-outline">Lihat</a>
                                                <a href="{{ route('admin.articles.edit', $article) }}" class="btn btn-primary">Edit</a>
                                                <form method="post" action="{{ route('admin.articles.toggle-publish', $article) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="btn btn-outline">{{ $article->is_published ? 'Draft' : 'Terbitkan' }}</button>
                                                </form>
                                                <form method="post" action="{{ route('admin.articles.destroy', $article) }}" onsubmit="return confirm('Hapus berita ini?')">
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

                    @if ($articles->hasPages())
                        <div style="padding:14px 20px;">{{ $articles->links() }}</div>
                    @endif
                @endif
            </div>
        </div>
    </main>
</body>
</html>
