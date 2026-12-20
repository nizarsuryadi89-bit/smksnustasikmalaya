<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ $isEdit ? 'Edit Berita' : 'Tambah Berita' }} — Admin SMKS NU Tasikmalaya</title>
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
        .container { width: min(860px, calc(100% - 36px)); margin: 0 auto; }
        .topbar-inner { height: 66px; display: flex; align-items: center; justify-content: space-between; gap: 14px; }
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 6px;
            padding: 9px 18px; border-radius: 999px; font: inherit; font-size: 13px; font-weight: 700;
            border: 1px solid transparent; cursor: pointer;
        }
        .btn-primary { background: linear-gradient(135deg, var(--blue-bright), var(--blue)); color: #fff; }
        .btn-ghost { background: rgba(255,255,255,0.12); border-color: rgba(255,255,255,0.22); color: #fff; }
        .btn-outline { background: #fff; border-color: var(--border); color: var(--navy); }
        main { padding: 28px 0 56px; }
        .card { background: #fff; border: 1px solid var(--border); border-radius: 20px; padding: 28px 30px; box-shadow: 0 12px 30px rgba(10,34,56,0.06); }
        h1 { margin: 0 0 18px; font-size: 21px; color: var(--navy); }
        .error-box { background: #fdecec; border: 1px solid #f5bcbc; color: var(--red); border-radius: 12px; padding: 11px 14px; font-size: 13px; margin-bottom: 18px; }
        .error-box ul { margin: 0; padding-left: 18px; }
        .field { margin-bottom: 18px; }
        .row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        label { display: block; font-size: 13px; font-weight: 700; color: var(--navy); margin-bottom: 6px; }
        input[type="text"], select, textarea, input[type="file"] {
            width: 100%; padding: 10px 13px; border-radius: 11px; border: 1px solid var(--border);
            font: inherit; font-size: 14px; background: #f8fbfd; color: var(--ink);
        }
        textarea { resize: vertical; }
        input:focus, select:focus, textarea:focus { outline: none; border-color: var(--blue); background: #fff; }
        .hint { font-size: 12px; color: var(--muted); margin-top: 4px; }
        .check-row { display: flex; align-items: center; gap: 9px; font-size: 13.5px; font-weight: 600; color: var(--navy); }
        .preview { margin-top: 10px; max-width: 300px; border-radius: 12px; border: 1px solid var(--border); display: block; }
        .actions { display: flex; gap: 10px; flex-wrap: wrap; padding-top: 10px; border-top: 1px solid var(--border); }
        @media (max-width: 640px) { .row-2 { grid-template-columns: 1fr; } .card { padding: 20px; } }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="container topbar-inner">
            <strong style="font-size:15px;">{{ $isEdit ? 'Edit Berita' : 'Tambah Berita Baru' }}</strong>
            <a href="{{ route('admin.articles.index') }}" class="btn btn-ghost">← Kembali ke Daftar</a>
        </div>
    </header>

    <main>
        <div class="container">
            <div class="card">
                <h1>{{ $isEdit ? 'Perbarui Berita Sekolah' : 'Tulis Berita / Pengumuman Baru' }}</h1>

                @if ($errors->any())
                    <div class="error-box" role="alert">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="post" action="{{ $isEdit ? route('admin.articles.update', $article) : route('admin.articles.store') }}" enctype="multipart/form-data">
                    @csrf
                    @if ($isEdit)
                        @method('PUT')
                    @endif

                    <div class="field">
                        <label for="title">Judul Berita</label>
                        <input id="title" type="text" name="title" value="{{ old('title', $article->title) }}" required maxlength="200" placeholder="Contoh: Penerimaan Peserta Didik Baru 2027/2028 Dibuka">
                    </div>

                    <div class="row-2">
                        <div class="field">
                            <label for="category">Kategori</label>
                            <select id="category" name="category" required>
                                @foreach ($categories as $key => $label)
                                    <option value="{{ $key }}" @selected(old('category', $article->category) === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="field">
                            <label for="image">Gambar Sampul (Opsional)</label>
                            <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp">
                            <div class="hint">Format JPG/PNG/WebP, maks. 2 MB.</div>
                            @if ($isEdit && $article->imageUrl())
                                <img src="{{ $article->imageUrl() }}" alt="Sampul saat ini" class="preview">
                                <label class="check-row" style="margin-top:8px;font-weight:500;">
                                    <input type="checkbox" name="remove_image" value="1">
                                    <span>Hapus gambar sampul saat ini</span>
                                </label>
                            @endif
                        </div>
                    </div>

                    <div class="field">
                        <label for="excerpt">Ringkasan Singkat (Opsional)</label>
                        <textarea id="excerpt" name="excerpt" rows="2" maxlength="500" placeholder="Otomatis diambil dari paragraf awal jika dikosongkan.">{{ old('excerpt', $article->excerpt) }}</textarea>
                    </div>

                    <div class="field">
                        <label for="content">Isi Berita</label>
                        <textarea id="content" name="content" rows="10" required placeholder="Tulis isi lengkap berita. Pisahkan paragraf dengan satu baris kosong.">{{ old('content', $article->content) }}</textarea>
                    </div>

                    <div class="field">
                        <label class="check-row">
                            <input type="checkbox" name="is_published" value="1" @checked(old('is_published', $article->is_published))>
                            <span>Publikasikan berita sekarang (tampil di beranda dan /berita)</span>
                        </label>
                    </div>

                    <div class="actions">
                        <button type="submit" class="btn btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Berita' }}</button>
                        <a href="{{ route('admin.articles.index') }}" class="btn btn-outline">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
