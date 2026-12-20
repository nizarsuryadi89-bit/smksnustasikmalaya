<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ $article->title }} — SMKS NU Tasikmalaya</title>
    <meta name="description" content="{{ $article->excerpt }}">
    <style>
        :root {
            --navy: #0a2238; --blue: #0a8ec0; --blue-bright: #1799cf; --green: #16923a;
            --gold: #f6dc2a; --ink: #12263a; --muted: #52677b;
            --surface: #fff; --surface-alt: #f3f7fa; --border: #dce6ee;
            --shadow: 0 14px 36px rgba(10, 34, 56, 0.08);
        }
        * { box-sizing: border-box; }
        body {
            margin: 0; background: var(--surface-alt); color: var(--ink);
            font: 15.5px/1.75 Inter, system-ui, -apple-system, "Segoe UI", sans-serif;
        }
        a { color: inherit; text-decoration: none; }
        img { display: block; max-width: 100%; }
        .container { width: min(860px, calc(100% - 40px)); margin: 0 auto; }
        .container-wide { width: min(1120px, calc(100% - 40px)); margin: 0 auto; }
        .navbar {
            position: sticky; top: 0; z-index: 30;
            background: rgba(255,255,255,0.95); backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(10,34,56,0.08);
        }
        .nav-inner { height: 70px; display: flex; align-items: center; justify-content: space-between; gap: 14px; }
        .brand { display: flex; align-items: center; gap: 11px; }
        .brand-logo {
            width: 38px; height: 38px; border-radius: 50%;
            background: linear-gradient(145deg, #1b9f42, #0f6829);
            border: 2px solid var(--gold); color: var(--gold);
            font-weight: 900; font-size: 12px; display: grid; place-items: center;
        }
        .brand-title { font-size: 14.5px; font-weight: 800; color: var(--navy); }
        .btn {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 8px 15px; border-radius: 999px; font-size: 13px; font-weight: 700;
            border: 1px solid var(--border); background: #fff; color: var(--navy);
        }
        .btn:hover { border-color: var(--blue); color: var(--blue); }
        .preview-bar {
            background: #fff6d6; border-bottom: 1px solid #f0d77d; color: #5b4300;
            padding: 10px 0; font-size: 13px; font-weight: 700; text-align: center;
        }
        .article-wrap {
            margin: 34px auto 48px; background: #fff; border: 1px solid var(--border);
            border-radius: 22px; overflow: hidden; box-shadow: var(--shadow);
        }
        .cover { width: 100%; max-height: 460px; object-fit: cover; }
        .article-body { padding: 32px 38px 40px; }
        .meta { display: flex; flex-wrap: wrap; gap: 10px 16px; align-items: center; font-size: 13px; color: var(--muted); margin-bottom: 14px; }
        .badge {
            padding: 4px 12px; border-radius: 999px; font-size: 11.5px; font-weight: 800;
            background: rgba(10,142,192,0.12); color: var(--blue);
        }
        h1 { margin: 0 0 14px; font-size: clamp(24px, 3.4vw, 34px); line-height: 1.25; color: var(--navy); }
        .excerpt { font-size: 16.5px; color: #31495e; font-weight: 500; margin: 0 0 22px; padding-left: 14px; border-left: 3px solid var(--green); }
        .content { color: #20374c; }
        .content p { margin: 0 0 16px; }
        .related { margin: 0 auto 60px; }
        .related h2 { font-size: 20px; color: var(--navy); margin: 0 0 16px; }
        .related-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
        .rel-card {
            background: #fff; border: 1px solid var(--border); border-radius: 14px; padding: 16px;
            display: flex; flex-direction: column; gap: 6px;
        }
        .rel-card strong { font-size: 14.5px; color: var(--navy); line-height: 1.35; }
        .rel-card small { font-size: 12px; color: var(--muted); }
        footer { background: var(--navy); color: #9eb8c8; padding: 22px 0; font-size: 12.5px; border-top: 4px solid var(--green); }
        @media (max-width: 720px) {
            .article-body { padding: 22px 20px 28px; }
            .related-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <header class="navbar">
        <div class="container-wide nav-inner">
            <a href="{{ route('home') }}" class="brand">
                <div class="brand-logo">NU</div>
                <span class="brand-title">SMKS NU TASIKMALAYA</span>
            </a>
            <div style="display:flex;gap:8px;">
                <a href="{{ route('news.index') }}" class="btn">← Semua Berita</a>
                @if ($isPreview)
                    <a href="{{ route('admin.articles.edit', $article) }}" class="btn">Edit Draft</a>
                @endif
            </div>
        </div>
    </header>

    @if ($isPreview)
        <div class="preview-bar">Mode Pratinjau Admin — Berita ini masih berstatus DRAFT dan belum terlihat oleh publik.</div>
    @endif

    <main>
        <div class="container">
            <article class="article-wrap">
                @if ($article->imageUrl())
                    <img src="{{ $article->imageUrl() }}" alt="{{ $article->title }}" class="cover">
                @endif
                <div class="article-body">
                    <div class="meta">
                        <span class="badge">{{ $article->categoryLabel() }}</span>
                        <span>{{ optional($article->published_at ?? $article->created_at)->translatedFormat('d F Y') }}</span>
                        @if ($article->author)
                            <span>Oleh {{ $article->author->name }}</span>
                        @endif
                        <span>{{ number_format($article->views, 0, ',', '.') }} dibaca</span>
                    </div>
                    <h1>{{ $article->title }}</h1>
                    @if (filled($article->excerpt))
                        <p class="excerpt">{{ $article->excerpt }}</p>
                    @endif
                    <div class="content">
                        @foreach (preg_split("/\r\n\r\n|\n\n|\r\r/", trim($article->content)) as $paragraph)
                            @if (trim($paragraph) !== '')
                                <p>{!! nl2br(e(trim($paragraph))) !!}</p>
                            @endif
                        @endforeach
                    </div>
                </div>
            </article>
        </div>

        @if ($related->isNotEmpty())
            <div class="container-wide related">
                <h2>Berita Lainnya</h2>
                <div class="related-grid">
                    @foreach ($related as $item)
                        <a href="{{ route('news.show', $item) }}" class="rel-card">
                            <span class="badge" style="align-self:flex-start;">{{ $item->categoryLabel() }}</span>
                            <strong>{{ $item->title }}</strong>
                            <small>{{ optional($item->published_at)->translatedFormat('d M Y') }}</small>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
    </main>

    <footer>
        <div class="container-wide" style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:8px;">
            <span>© {{ date('Y') }} SMKS NU Tasikmalaya</span>
            <a href="{{ route('news.index') }}">Portal Berita</a>
        </div>
    </footer>
</body>
</html>
