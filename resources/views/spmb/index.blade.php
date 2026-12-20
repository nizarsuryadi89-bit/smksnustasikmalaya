<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>SPMB {{ $academicYear }} — SMKS NU Tasikmalaya</title>
    <meta name="description" content="Pendaftaran online Sistem Penerimaan Murid Baru (SPMB) SMKS NU Tasikmalaya Tahun Ajaran {{ $academicYear }} untuk jurusan PPLG (RPL) dan TO (TBSM).">
    <style>
        :root {
            --navy: #0a2238; --blue: #0a8ec0; --blue-bright: #1799cf;
            --green: #16923a; --gold: #f6dc2a; --red: #c81e1e;
            --ink: #12263a; --muted: #52677b; --bg: #f3f7fa; --border: #dce6ee;
            --shadow: 0 14px 36px rgba(10, 34, 56, 0.08);
        }
        * { box-sizing: border-box; }
        body { margin: 0; background: var(--bg); color: var(--ink); font: 15px/1.65 Inter, system-ui, -apple-system, "Segoe UI", sans-serif; }
        a { color: inherit; text-decoration: none; }
        .container { width: min(1140px, calc(100% - 36px)); margin: 0 auto; }
        .navbar {
            position: sticky; top: 0; z-index: 30;
            background: rgba(255,255,255,0.94); backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(10,34,56,0.08);
        }
        .nav-inner { height: 70px; display: flex; align-items: center; justify-content: space-between; gap: 14px; }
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
            padding: 10px 18px; border-radius: 999px; font: inherit; font-size: 13.5px; font-weight: 700;
            border: 1px solid transparent; cursor: pointer; white-space: nowrap;
        }
        .btn-primary { background: linear-gradient(135deg, var(--blue-bright), var(--blue)); color: #fff; box-shadow: 0 8px 20px rgba(10,142,192,0.26); }
        .btn-green { background: linear-gradient(135deg, #1ea849, var(--green)); color: #fff; }
        .btn-gold { background: var(--gold); color: var(--navy); }
        .btn-outline { background: #fff; border-color: var(--border); color: var(--navy); }
        .btn-outline:hover { border-color: var(--blue); color: var(--blue); }
        .hero {
            background: radial-gradient(circle at 85% 20%, rgba(23,153,207,0.28), transparent 45%),
                linear-gradient(135deg, #071b2d 0%, #0d2f4b 58%, #0b3c39 100%);
            color: #fff; padding: 48px 0 56px; border-bottom: 4px solid var(--green);
        }
        .eyebrow {
            display: inline-block; padding: 5px 12px; border-radius: 999px;
            background: rgba(22,146,58,0.25); border: 1px solid rgba(246,220,42,0.45);
            color: var(--gold); font-size: 11.5px; font-weight: 800; text-transform: uppercase; margin-bottom: 12px;
        }
        .hero h1 { margin: 0 0 10px; font-size: clamp(26px, 3.6vw, 40px); line-height: 1.18; }
        .hero h1 span { color: var(--gold); }
        .hero p { margin: 0 0 20px; color: #d6e8f2; max-width: 680px; }
        main { padding: 36px 0 64px; }
        .steps {
            display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 14px; margin-bottom: 28px;
        }
        .step {
            background: #fff; border: 1px solid var(--border); border-radius: 16px; padding: 18px;
            box-shadow: 0 6px 18px rgba(10,34,56,0.04);
        }
        .step-num {
            width: 30px; height: 30px; border-radius: 9px; background: var(--navy); color: var(--gold);
            font-size: 13px; font-weight: 800; display: grid; place-items: center; margin-bottom: 8px;
        }
        .step strong { display: block; font-size: 14px; color: var(--navy); margin-bottom: 3px; }
        .step small { font-size: 12.5px; color: var(--muted); }
        .layout { display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 24px; align-items: start; }
        .card {
            background: #fff; border: 1px solid var(--border); border-radius: 20px; padding: 28px;
            box-shadow: var(--shadow);
        }
        .card h2 { margin: 0 0 6px; font-size: 21px; color: var(--navy); }
        .card .sub { margin: 0 0 20px; font-size: 13.5px; color: var(--muted); }
        .error-box {
            background: #fdecec; border: 1px solid #f5bcbc; color: var(--red);
            border-radius: 12px; padding: 11px 14px; font-size: 13px; margin-bottom: 18px;
        }
        .error-box ul { margin: 0; padding-left: 18px; }
        .field { margin-bottom: 15px; }
        .row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        label { display: block; font-size: 13px; font-weight: 700; color: var(--navy); margin-bottom: 5px; }
        .req { color: var(--red); }
        input[type="text"], input[type="date"], input[type="tel"], select, textarea {
            width: 100%; padding: 10px 13px; border-radius: 11px; border: 1px solid var(--border);
            font: inherit; font-size: 14px; background: #f8fbfd; color: var(--ink);
        }
        input:focus, select:focus, textarea:focus { outline: none; border-color: var(--blue); background: #fff; box-shadow: 0 0 0 3px rgba(10,142,192,0.12); }
        .section-divider {
            margin: 20px 0 14px; padding-top: 14px; border-top: 1px solid var(--border);
            font-size: 12px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.06em; color: var(--blue);
        }
        .side-stack { display: flex; flex-direction: column; gap: 18px; }
        .major-box {
            border: 1px solid var(--border); border-radius: 14px; padding: 14px 16px;
            background: var(--bg); margin-bottom: 10px; border-left: 4px solid var(--blue-bright);
        }
        .major-box.red { border-left-color: var(--red); }
        .major-box strong { display: block; font-size: 14px; color: var(--navy); }
        .major-box small { font-size: 12.5px; color: var(--muted); }
        .req-list { margin: 0; padding-left: 18px; font-size: 13.5px; color: #2f465b; }
        .req-list li { margin-bottom: 6px; }
        footer { background: var(--navy); color: #9eb8c8; padding: 22px 0; font-size: 12.5px; border-top: 4px solid var(--green); }
        @media (max-width: 960px) {
            .layout { grid-template-columns: 1fr; }
            .steps { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 640px) {
            .steps, .row-2 { grid-template-columns: 1fr; }
            .nav-actions .btn-outline { display: none; }
            .card { padding: 20px; }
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
                    <div class="brand-sub">SPMB • Tahun Ajaran {{ $academicYear }}</div>
                </div>
            </a>
            <div class="nav-actions">
                <a href="{{ route('home') }}" class="btn btn-outline">← Beranda</a>
                <a href="{{ route('spmb.check') }}" class="btn btn-primary">Cek Status</a>
            </div>
        </div>
    </header>

    <section class="hero">
        <div class="container">
            <span class="eyebrow">Sistem Penerimaan Murid Baru • TA {{ $academicYear }}</span>
            <h1>Daftar Menjadi Bagian dari <span>SMKS NU Tasikmalaya</span></h1>
            <p>Isi formulir pendaftaran online berikut dengan data yang benar. Setelah selesai, simpan nomor pendaftaran untuk proses verifikasi panitia dan daftar ulang.</p>
            <div style="display:flex;flex-wrap:wrap;gap:10px;">
                <a href="#formulir" class="btn btn-gold">Isi Formulir Online ↓</a>
                <a href="{{ route('spmb.check') }}" class="btn btn-outline" style="background:rgba(255,255,255,0.12);border-color:rgba(255,255,255,0.28);color:#fff;">Cek Status Pendaftaran</a>
            </div>
        </div>
    </section>

    <main>
        <div class="container">
            <div class="steps">
                <div class="step">
                    <div class="step-num">1</div>
                    <strong>Isi Formulir Online</strong>
                    <small>Pilih program keahlian (PPLG atau TBSM) dan lengkapi biodata calon murid.</small>
                </div>
                <div class="step">
                    <div class="step-num">2</div>
                    <strong>Simpan Bukti Daftar</strong>
                    <small>Catat atau cetak nomor pendaftaran unik yang langsung muncul setelah submit.</small>
                </div>
                <div class="step">
                    <div class="step-num">3</div>
                    <strong>Verifikasi Berkas</strong>
                    <small>Panitia memverifikasi berkas persyaratan secara langsung atau melalui WhatsApp resmi.</small>
                </div>
                <div class="step">
                    <div class="step-num">4</div>
                    <strong>Pengumuman &amp; Daftar Ulang</strong>
                    <small>Pantau status kelulusan melalui menu Cek Status menggunakan nomor daftar &amp; tanggal lahir.</small>
                </div>
            </div>

            <div class="layout">
                <section id="formulir" class="card">
                    <h2>Formulir Pendaftaran Online</h2>
                    <p class="sub">Kolom bertanda <span class="req">*</span> wajib diisi. Data pribadi pendaftar dijaga kerahasiaannya dan hanya dapat diakses oleh panitia/admin.</p>

                    @if ($errors->any())
                        <div class="error-box" role="alert">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="post" action="{{ route('spmb.store') }}">
                        @csrf

                        <div class="field">
                            <label for="major">Program Keahlian Pilihan <span class="req">*</span></label>
                            <select id="major" name="major" required>
                                <option value="">-- Pilih Program Keahlian --</option>
                                @foreach ($majors as $key => $label)
                                    <option value="{{ $key }}" @selected(old('major') === $key)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="section-divider">Data Calon Murid</div>

                        <div class="field">
                            <label for="full_name">Nama Lengkap <span class="req">*</span></label>
                            <input id="full_name" type="text" name="full_name" value="{{ old('full_name') }}" required maxlength="150" placeholder="Sesuai ijazah / akta kelahiran">
                        </div>

                        <div class="row-2">
                            <div class="field">
                                <label for="nisn">NISN (Opsional)</label>
                                <input id="nisn" type="text" name="nisn" value="{{ old('nisn') }}" maxlength="20" inputmode="numeric" placeholder="10 digit angka">
                            </div>
                            <div class="field">
                                <label for="gender">Jenis Kelamin <span class="req">*</span></label>
                                <select id="gender" name="gender" required>
                                    <option value="">-- Pilih --</option>
                                    <option value="L" @selected(old('gender') === 'L')>Laki-laki</option>
                                    <option value="P" @selected(old('gender') === 'P')>Perempuan</option>
                                </select>
                            </div>
                        </div>

                        <div class="row-2">
                            <div class="field">
                                <label for="birth_place">Tempat Lahir <span class="req">*</span></label>
                                <input id="birth_place" type="text" name="birth_place" value="{{ old('birth_place') }}" required maxlength="100" placeholder="Kota Tasikmalaya">
                            </div>
                            <div class="field">
                                <label for="birth_date">Tanggal Lahir <span class="req">*</span></label>
                                <input id="birth_date" type="date" name="birth_date" value="{{ old('birth_date') }}" required>
                            </div>
                        </div>

                        <div class="field">
                            <label for="origin_school">Asal Sekolah (SMP / MTs) <span class="req">*</span></label>
                            <input id="origin_school" type="text" name="origin_school" value="{{ old('origin_school') }}" required maxlength="150" placeholder="Contoh: SMPN 1 Tasikmalaya">
                        </div>

                        <div class="section-divider">Data Orang Tua / Wali &amp; Kontak</div>

                        <div class="row-2">
                            <div class="field">
                                <label for="parent_name">Nama Orang Tua / Wali <span class="req">*</span></label>
                                <input id="parent_name" type="text" name="parent_name" value="{{ old('parent_name') }}" required maxlength="150">
                            </div>
                            <div class="field">
                                <label for="phone">No. HP / WhatsApp Aktif <span class="req">*</span></label>
                                <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" required maxlength="30" placeholder="08xxxxxxxxxx">
                            </div>
                        </div>

                        <div class="field">
                            <label for="address">Alamat Lengkap <span class="req">*</span></label>
                            <textarea id="address" name="address" rows="3" required maxlength="500" placeholder="Nama jalan / kampung, RT/RW, kelurahan, kecamatan, kota/kabupaten">{{ old('address') }}</textarea>
                        </div>

                        <div class="field">
                            <label for="notes">Catatan Tambahan (Opsional)</label>
                            <textarea id="notes" name="notes" rows="2" maxlength="400" placeholder="Prestasi akademik/non-akademik atau pertanyaan singkat">{{ old('notes') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-green" style="width:100%;padding:13px 20px;font-size:15px;">
                            Kirim Pendaftaran SPMB →
                        </button>
                    </form>
                </section>

                <aside class="side-stack">
                    <div class="card">
                        <h2>Pilihan Jurusan</h2>
                        <p class="sub" style="margin-bottom:14px;">Dua program keahlian terakreditasi B:</p>
                        <div class="major-box">
                            <strong>PPLG / Rekayasa Perangkat Lunak</strong>
                            <small>Pemrograman web &amp; mobile, UI/UX, IoT, dan jaringan. Mitra utama PT. Kianos Multi Solusindo.</small>
                        </div>
                        <div class="major-box red" style="margin-bottom:0;">
                            <strong>TO / Teknik Sepeda Motor (TBSM)</strong>
                            <small>Perawatan, perbaikan, manajemen bengkel, dan standar K3/5R. Mitra PT. AHM, DAM &amp; AHASS Honda.</small>
                        </div>
                    </div>

                    <div class="card">
                        <h2>Persyaratan Umum</h2>
                        <p class="sub" style="margin-bottom:12px;">Disiapkan saat verifikasi ke panitia sekolah:</p>
                        <ul class="req-list">
                            <li>Fotokopi Ijazah / SKL SMP atau MTs</li>
                            <li>Fotokopi Kartu Keluarga (KK)</li>
                            <li>Fotokopi Akta Kelahiran</li>
                            <li>Nomor Induk Siswa Nasional (NISN)</li>
                            <li>Pasfoto berwarna terbaru</li>
                        </ul>
                    </div>

                    <div class="card" style="background:linear-gradient(135deg,#0a2238,#0d3d35);color:#fff;border:0;">
                        <h2 style="color:#fff;">Butuh Bantuan Panitia?</h2>
                        <p style="margin:0 0 14px;font-size:13.5px;color:#d6ece4;">Hubungi WhatsApp resmi sekolah untuk informasi jadwal verifikasi dan daftar ulang.</p>
                        <a href="{{ $officialWhatsappUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-gold" style="width:100%;">
                            WhatsApp {{ $officialWhatsappLabel }}
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </main>

    <footer>
        <div class="container" style="display:flex;justify-content:space-between;flex-wrap:wrap;gap:10px;">
            <span>© {{ date('Y') }} SMKS NU Tasikmalaya • Jl. Argasari No. 31, Kota Tasikmalaya</span>
            <a href="{{ route('home') }}">Kembali ke Beranda</a>
        </div>
    </footer>
</body>
</html>
