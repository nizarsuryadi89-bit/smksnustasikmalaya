<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Edit Header Hero — Admin SMKS NU Tasikmalaya</title>
    <style>
        :root {
            --navy: #0a2238; --blue: #0a8ec0; --blue-bright: #1799cf;
            --green: #16923a; --gold: #f6dc2a; --red: #c81e1e;
            --ink: #12263a; --muted: #52677b; --bg: #f3f7fa; --border: #dce6ee;
        }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--bg); color: var(--ink); font: 14.5px/1.6 Inter, system-ui, -apple-system, "Segoe UI", sans-serif; }
        a { color: inherit; text-decoration: none; }
        .topbar { background: var(--navy); color: #fff; border-bottom: 4px solid var(--green); }
        .container { width: min(1040px, calc(100% - 36px)); margin: 0 auto; }
        .topbar-inner { height: 66px; display: flex; align-items: center; justify-content: space-between; gap: 14px; }
        .top-actions { display: flex; gap: 8px; flex-wrap: wrap; align-items: center; }
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 6px;
            padding: 8px 16px; border-radius: 999px; font: inherit; font-size: 13px; font-weight: 700;
            border: 1px solid transparent; cursor: pointer; white-space: nowrap;
        }
        .btn-primary { background: linear-gradient(135deg, var(--blue-bright), var(--blue)); color: #fff; }
        .btn-gold { background: var(--gold); color: var(--navy); }
        .btn-ghost { background: rgba(255,255,255,0.12); border-color: rgba(255,255,255,0.22); color: #fff; }
        .btn-outline { background: #fff; border-color: var(--border); color: var(--navy); }
        .btn-danger { background: #fdecec; border-color: #f5bcbc; color: var(--red); }
        main { padding: 28px 0 56px; }
        .alert {
            background: #e9f7ed; border: 1px solid #a9deb7; color: #125c2b;
            border-radius: 12px; padding: 11px 16px; margin-bottom: 18px; font-weight: 600; font-size: 13.5px;
        }
        .error-box {
            background: #fdecec; border: 1px solid #f5bcbc; color: var(--red);
            border-radius: 12px; padding: 11px 14px; font-size: 13px; margin-bottom: 18px;
        }
        .error-box ul { margin: 0; padding-left: 18px; }
        .preview-card {
            background: radial-gradient(circle at 80% 15%, rgba(23,153,207,0.28), transparent 45%),
                linear-gradient(135deg, #071b2d 0%, #0d2f4b 58%, #0b3c39 100%);
            color: #fff; border-radius: 20px; padding: 24px 26px; margin-bottom: 22px;
            display: grid; grid-template-columns: 1.1fr 0.9fr; gap: 22px; align-items: center;
            border-bottom: 4px solid var(--gold);
        }
        .preview-eyebrow {
            display: inline-block; padding: 4px 10px; border-radius: 999px;
            background: rgba(22,146,58,0.28); border: 1px solid rgba(246,220,42,0.45);
            color: var(--gold); font-size: 10.5px; font-weight: 800; text-transform: uppercase;
            margin-bottom: 10px;
        }
        .preview-card h2 { margin: 0 0 8px; font-size: 23px; line-height: 1.2; }
        .preview-card h2 span { color: var(--gold); }
        .preview-card p { margin: 0; font-size: 13px; color: #d6e8f2; }
        .preview-img-wrap { border-radius: 14px; overflow: hidden; border: 2px solid rgba(255,255,255,0.22); }
        .preview-img-wrap img { width: 100%; aspect-ratio: 16 / 9; object-fit: cover; display: block; }
        .preview-badge {
            margin-top: 8px; display: inline-block; background: #fff; color: var(--navy);
            border-radius: 10px; padding: 6px 12px; font-size: 11px; line-height: 1.3;
        }
        .preview-badge strong { display: block; color: var(--green); }
        .card { background: #fff; border: 1px solid var(--border); border-radius: 20px; padding: 26px 28px; box-shadow: 0 12px 30px rgba(10,34,56,0.06); }
        h1 { margin: 0 0 18px; font-size: 20px; color: var(--navy); }
        .field { margin-bottom: 16px; }
        .row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        label { display: block; font-size: 13px; font-weight: 700; color: var(--navy); margin-bottom: 5px; }
        input[type="text"], textarea, input[type="file"] {
            width: 100%; padding: 10px 13px; border-radius: 11px; border: 1px solid var(--border);
            font: inherit; font-size: 14px; background: #f8fbfd; color: var(--ink);
        }
        input:focus, textarea:focus { outline: none; border-color: var(--blue); background: #fff; }
        .hint { font-size: 12px; color: var(--muted); margin-top: 4px; }
        .check-row { display: flex; align-items: center; gap: 8px; font-size: 13px; color: var(--muted); margin-top: 8px; }
        .actions { display: flex; justify-content: space-between; gap: 12px; flex-wrap: wrap; padding-top: 14px; border-top: 1px solid var(--border); }
        @media (max-width: 780px) {
            .preview-card, .row-2 { grid-template-columns: 1fr; }
            .card { padding: 20px; }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="container topbar-inner">
            <strong style="font-size:15px;">Pengaturan Header Hero Beranda</strong>
            <div class="top-actions">
                <a href="{{ route('admin.admissions.index') }}" class="btn btn-ghost">SPMB</a>
                <a href="{{ route('admin.articles.index') }}" class="btn btn-ghost">← Kelola Berita</a>
                <a href="{{ route('home') }}" target="_blank" class="btn btn-gold">Lihat Beranda ↗</a>
            </div>
        </div>
    </header>

    <main>
        <div class="container">
            @if (session('status'))
                <div class="alert">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="error-box" role="alert">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="preview-card" aria-label="Pratinjau header hero">
                <div>
                    <span id="pvEyebrow" class="preview-eyebrow">{{ $hero['eyebrow'] }}</span>
                    <h2 id="pvTitle">{!! $hero['title_html'] !!}</h2>
                    <p id="pvDesc">{{ $hero['description'] }}</p>
                    <div class="preview-badge">
                        <strong id="pvBadgeTitle">{{ $hero['badge_title'] }}</strong>
                        <span id="pvBadgeSub">{{ $hero['badge_subtitle'] }}</span>
                    </div>
                </div>
                <div class="preview-img-wrap">
                    <img id="pvImg" src="{{ $hero['image_url'] }}" alt="Pratinjau gambar hero">
                </div>
            </section>

            <div class="card">
                <h1>Ubah Tampilan Header Hero</h1>
                <form method="post" action="{{ route('admin.hero.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="field">
                        <label for="hero_eyebrow">Label Atas (Eyebrow)</label>
                        <input id="hero_eyebrow" type="text" name="hero_eyebrow" value="{{ old('hero_eyebrow', $hero['eyebrow']) }}" required maxlength="160">
                    </div>

                    <div class="row-2">
                        <div class="field">
                            <label for="hero_title">Judul Utama Hero</label>
                            <input id="hero_title" type="text" name="hero_title" value="{{ old('hero_title', $hero['title']) }}" required maxlength="160">
                        </div>
                        <div class="field">
                            <label for="hero_highlight">Kata Sorotan Emas (Opsional)</label>
                            <input id="hero_highlight" type="text" name="hero_highlight" value="{{ old('hero_highlight', $hero['highlight']) }}" maxlength="80" placeholder="Contoh: BAIK">
                            <div class="hint">Kata yang cocok di dalam judul akan diberi warna kuning emas.</div>
                        </div>
                    </div>

                    <div class="field">
                        <label for="hero_description">Deskripsi Singkat Hero</label>
                        <textarea id="hero_description" name="hero_description" rows="3" required maxlength="600">{{ old('hero_description', $hero['description']) }}</textarea>
                    </div>

                    <div class="row-2">
                        <div class="field">
                            <label for="hero_badge_title">Judul Badge Lokasi</label>
                            <input id="hero_badge_title" type="text" name="hero_badge_title" value="{{ old('hero_badge_title', $hero['badge_title']) }}" required maxlength="120">
                        </div>
                        <div class="field">
                            <label for="hero_badge_subtitle">Subjudul Badge Lokasi</label>
                            <input id="hero_badge_subtitle" type="text" name="hero_badge_subtitle" value="{{ old('hero_badge_subtitle', $hero['badge_subtitle']) }}" required maxlength="200">
                        </div>
                    </div>

                    <div class="field">
                        <label for="hero_image">Gambar Utama Hero (Opsional)</label>
                        <input id="hero_image" type="file" name="hero_image" accept=".jpg,.jpeg,.png,.webp">
                        <div class="hint">Disarankan rasio 16:9 (contoh 1280×720 px), format JPG/PNG/WebP, maks. 3 MB.</div>
                        @if ($hero['is_custom_image'])
                            <label class="check-row">
                                <input type="checkbox" name="reset_image" value="1">
                                <span>Kembalikan gambar ke foto default kampus</span>
                            </label>
                        @endif
                    </div>

                    <div class="actions">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan Hero</button>
                        <a href="{{ route('admin.articles.index') }}" class="btn btn-outline">Kembali</a>
                    </div>
                </form>

                <form method="post" action="{{ route('admin.hero.reset') }}" style="margin-top:14px;" onsubmit="return confirm('Kembalikan seluruh teks dan gambar hero ke bawaan resmi KSP 2026/2027?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Reset ke Bawaan Resmi</button>
                </form>
            </div>
        </div>
    </main>

    <script>
        (function () {
            const escapeHtml = (str) => str.replace(/[&<>"']/g, (ch) => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
            })[ch]);

            const syncText = () => {
                document.getElementById('pvEyebrow').textContent = document.getElementById('hero_eyebrow').value;
                document.getElementById('pvDesc').textContent = document.getElementById('hero_description').value;
                document.getElementById('pvBadgeTitle').textContent = document.getElementById('hero_badge_title').value;
                document.getElementById('pvBadgeSub').textContent = document.getElementById('hero_badge_subtitle').value;

                const title = escapeHtml(document.getElementById('hero_title').value);
                const hl = document.getElementById('hero_highlight').value.trim();
                let html = title;
                if (hl) {
                    const safeHl = escapeHtml(hl).replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
                    html = title.replace(new RegExp(safeHl, 'i'), '<span>$&</span>');
                }
                document.getElementById('pvTitle').innerHTML = html;
            };

            ['hero_eyebrow', 'hero_title', 'hero_highlight', 'hero_description', 'hero_badge_title', 'hero_badge_subtitle']
                .forEach((id) => document.getElementById(id)?.addEventListener('input', syncText));

            document.getElementById('hero_image')?.addEventListener('change', (event) => {
                const file = event.target.files?.[0];
                if (!file) {
                    return;
                }
                document.getElementById('pvImg').src = URL.createObjectURL(file);
            });
        })();
    </script>
</body>
</html>
