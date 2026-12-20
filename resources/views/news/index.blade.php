<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Portal Berita — SMKS NU Tasikmalaya</title>
    <meta name="description" content="Berita, pengumuman, prestasi, dan kegiatan resmi SMKS NU Tasikmalaya.">
    <style>
        :root {
            --navy: #0a2238;
            --blue: #0a8ec0;
            --blue-bright: #1799cf;
            --green: #16923a;
            --gold: #f6dc2a;
            --ink: #12263a;
            --muted: #52677b;
            --surface: #ffffff;
            --surface-alt: #f3f7fa;
            --border: #dce6ee;
            --shadow: 0 14px 36px rgba(10, 34, 56, 0.08);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            background: var(--surface-alt);
            color: var(--ink);
            font: 15px/1.65 Inter, system-ui, -apple-system, "Segoe UI", sans-serif;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        a { color: inherit; text-decoration: none; }
        img { display: block; max-width: 100%; }
        .container { width: min(1160px, calc(100% - 40px)); margin: 0 auto; }
        .navbar {
            position: sticky; top: 0; z-index: 30;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(10, 34, 56, 0.08);
        }
        .nav-inner {
            height: 70px; display: flex; align-items: center; justify-content: space-between; gap: 16px;
        }
        .brand { display: flex; align-items: center; gap: 11px; }
        .brand-logo {
            width: 40px; height: 40px; border-radius: 50%;
            background: linear-gradient(145deg, #1b9f42, #0f6829);
            border: 2px solid var(--gold); color: var(--gold);
            font-weight: 900; font-size: 12px; display: grid; place-items: center; flex-shrink: 0;
        }
        .brand-title { font-size: 14.5px; font-weight: 800; color: var(--navy); white-space: nowrap; }
        .brand-sub { font-size: 11px; color: var(--muted); white-space: nowrap; }
        .nav-actions { display: flex; gap: 10px; align-items: center; }
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 7px;
            padding: 9px 16px; border-radius: 999px; font-size: 13px; font-weight: 700;
            border: 1px solid transparent; cursor: pointer; white-space: nowrap;
        }
        .btn-primary { background: linear-gradient(135deg, var(--blue-bright), var(--blue)); color: #fff; }
        .btn-outline { background: #fff; border-color: var(--border); color: var(--navy); }
        .btn-outline:hover { border-color: var(--blue); color: var(--blue); }
        .hero {
            background: linear-gradient(135deg, #071b2d 0%, #0d2f4b 60%, #0b3c39 100%);
            color: #fff; padding: 48px 0 54px;
            border-bottom: 4px solid var(--green);
        }
        .hero h1 { margin: 0 0 8px; font-size: clamp(26px, 3.6vw, 38px); line-height: 1.2; }
        .hero p { margin: 0; color: #d6e8f2; max-width: 620px; }
        .eyebrow {
            display: inline-block; font-size: 11.5px; font-weight: 800; text-transform: uppercase;
            letter-spacing: 0.06em; color: var(--gold); margin-bottom: 8px;
        }
        main { flex: 1; padding: 36px 0 60px; }
        .toolbar {
            display: flex; flex-wrap: wrap; gap: 14px; align-items: center; justify-content: space-between;
            margin-bottom: 26px;
        }
        .chips { display: flex; flex-wrap: wrap; gap: 8px; }
        .chip {
            padding: 7px 14px; border-radius: 999px; font-size: 12.5px; font-weight: 700;
            background: #fff; border: 1px solid var(--border); color: #2f465b;
        }
        .chip.active, .chip:hover { background: var(--navy); border-color: var(--navy); color: var(--gold); }
        .search-form { display: flex; gap: 8px; }
        .search-input {
            width: 240px; max-width: 100%;
            padding: 9px 14px; border-radius: 999px; border: 1px solid var(--border);
            background: #fff; font: inherit; font-size: 13px; color: var(--ink);
        }
        .grid {
            display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 20px;
        }
        .card {
            background: #fff; border: 1px solid var(--border); border-radius: 18px;
            overflow: hidden; display: flex; flex-direction: column;
            box-shadow: 0 8px 22px rgba(10, 34, 56, 0.05);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .card:hover { transform: translateY(-2px); box-shadow: var(--shadow); }
        .thumb {
            aspect-ratio: 16 / 10; background: linear-gradient(135deg, #0d2f4b, #145b2b);
            overflow: hidden; display: grid; place-items: center; color: var(--gold);
            font-size: 13px; font-weight: 800; letter-spacing: 0.04em;
        }
        .thumb img { width: 100%; height: 100%; object-fit: cover; }
        .card-body { padding: 18px 20px 20px; display: flex; flex-direction: column; gap: 8px; flex: 1; }
        .meta { display: flex; align-items: center; justify-content: space-between; gap: 8px; font-size: 11.5px; color: var(--muted); }
        .badge {
            display: inline-block; padding: 3px 10px; border-radius: 999px;
            font-size: 11px; font-weight: 800; background: rgba(10, 142, 192, 0.12); color: var(--blue);
        }
        .card h2 { margin: 0; font-size: 17px; line-height: 1.35; color: var(--navy); }
        .card p { margin: 0; font-size: 13.5px; color: var(--muted); flex: 1; }
        .read-more { font-size: 13px; font-weight: 800; color: var(--green); margin-top: 6px; }
        .empty {
            background: #fff; border: 1px dashed var(--border); border-radius: 18px;
            padding: 48px 24px; text-align: center; color: var(--muted);
        }
        .pagination-wrap { margin-top: 28px; display: flex; justify-content: center; gap: 8px; }
        .pagination-wrap nav { display: flex; gap: 6px; align-items: center; }
        .pagination-wrap a, .pagination-wrap span {
            padding: 7px 12px; border-radius: 8px; font-size: 13px; font-weight: 600;
            background: #fff; border: 1px solid var(--border);
        }
        footer {
            background: var(--navy); color: #9eb8c8; padding: 22px 0; font-size: 12.5px;
            border-top: 4px solid var(--green);
        }
        .footer-inner { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 10px; }
        @media (max-width: 960px) { .grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 640px) {
            .grid { grid-template-columns: 1fr; }
            .nav-actions .btn-outline { display: none; }
            .search-form { width: 100%; }
            .search-input { flex: 1; width: auto; }
        }
    </style>
</head>
<body>
    <header class="navbar">
        <div class="container nav-inner">
            <a href="{{ route('home') }}" class="brand">
                <div class="brand-logo">NU</div>
                <div>
                    <div class="brand-title">SMKS NU TASIKMALAYA</div>
                    <div class="brand-sub">Portal Berita Resmi Sekolah</div>
                </div>
            </a>
            <div class="nav-actions">
                <a href="{{ route('home') }}" class="btn btn-outline">← Beranda</a>
                @auth
                    @if (auth()->user()->is_admin)
                        <a href="{{ route('admin.articles.index') }}" class="btn btn-primary">Panel Admin</a>
                    @endif
                @else
                    <a href="{{ route('admin.login') }}" class="btn btn-primary">Login Admin</a>
                @endauth
            </div>
        </div>
    </header>

    <section class="hero">
        <div class="container">
            <span class="eyebrow">Informasi Terkini</span>
            <h1>Portal Berita &amp; Pengumuman</h1>
            <p>Kabar kegiatan, prestasi siswa, akademik, dan pengumuman resmi SMKS NU Tasikmalaya.</p>
        </div>
    </section>

    <main>
        <div class="container">
            <div class="toolbar">
                <div class="chips">
                    <a href="{{ route('news.index', array_filter(['q' => $search])) }}" class="chip {{ $activeCategory === '' ? 'active' : '' }}">Semua</a>
                    @foreach ($categories as $key => $label)
                        <a href="{{ route('news.index', array_filter(['kategori' => $key, 'q' => $search])) }}" class="chip {{ $activeCategory === $key ? 'active' : '' }}">{{ $label }}</a>
                    @endforeach
                </div>

                <form action="{{ route('news.index') }}" method="get" class="search-form">
                    @if ($activeCategory !== '')
                        <input type="hidden" name="kategori" value="{{ $activeCategory }}">
                    @endif
                    <input type="search" name="q" value="{{ $search }}" placeholder="Cari berita..." class="search-input" aria-label="Cari berita">
                    <button type="submit" class="btn btn-primary">Cari</button>
                </form>
            </div>

            @if ($articles->isEmpty())
                <div class="empty">
                    <strong style="display:block;color:var(--navy);font-size:16px;margin-bottom:6px;">Belum ada berita yang cocok</strong>
                    Coba kata kunci atau kategori lain, atau kembali ke <a href="{{ route('home') }}" style="color:var(--blue);font-weight:700;">halaman beranda</a>.
                </div>
            @else
                <div class="grid">
                    @foreach ($articles as $article)
                        <article class="card">
                            <a href="{{ route('news.show', $article) }}" class="thumb">
                                @if ($article->imageUrl())
                                    <img src="{{ $article->imageUrl() }}" alt="{{ $article->title }}" loading="lazy" decoding="async">
                                @else
                                    SMKS NU TASIKMALAYA
                                @endif
                            </a>
                            <div class="card-body">
                                <div class="meta">
                                    <span class="badge">{{ $article->categoryLabel() }}</span>
                                    <span>{{ optional($article->published_at)->translatedFormat('d M Y') }}</span>
                                </div>
                                <h2><a href="{{ route('news.show', $article) }}">{{ $article->title }}</a></h2>
                                <p>{{ $article->excerpt }}</p>
                                <a href="{{ route('news.show', $article) }}" class="read-more">Baca selengkapnya →</a>
                            </div>
                        </article>
                    @endforeach
                </div>

                @if ($articles->hasPages())
                    <div class="pagination-wrap">
                        {{ $articles->links() }}
                    </div>
                @endif
            @endif
        </div>
    </main>

    <footer>
        <div class="container footer-inner">
            <span>© {{ date('Y') }} SMKS NU Tasikmalaya • Portal Berita Resmi</span>
            <a href="{{ route('home') }}">Kembali ke Beranda</a>
        </div>
    </footer>
</body>
</html>
