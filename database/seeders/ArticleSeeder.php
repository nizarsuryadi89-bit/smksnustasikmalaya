<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    /**
     * Seed initial published news items grounded in official KSP 2026/2027 facts.
     */
    public function run(): void
    {
        $articles = [
            [
                'slug' => 'penerapan-ksp-2026-2027-dan-pkl-sistem-blok-18-minggu',
                'title' => 'SMKS NU Tasikmalaya Terapkan KSP 2026/2027 & PKL Sistem Blok 18 Minggu',
                'category' => 'akademik',
                'excerpt' => 'Tahun ajaran 2026/2027 menguatkan Kurikulum Merdeka berbasis Permendikbudristek No. 12/2024 dengan PKL tuntas 792 JP di mitra industri.',
                'content' => "SMKS NU Tasikmalaya resmi menerapkan Kurikulum Satuan Pendidikan (KSP) Tahun Ajaran 2026/2027 dengan total beban belajar 5.202 JP yang terdiri atas 4.770 JP intrakurikuler dan 432 JP kokurikuler P5 & Rahmatan Lil 'Alamin.\n\nProgram keahlian PPLG (Rekayasa Perangkat Lunak) dan Teknik Otomotif (Teknik Sepeda Motor) menjalankan proporsi 70% praktik kejuruan dan 30% mata pelajaran umum dengan dukungan sistem blok.\n\nPada Kelas XII Semester 5, seluruh peserta didik mengikuti Praktik Kerja Lapangan (PKL) secara blok tuntas selama 18 minggu (792 JP) di mitra DUDI bereputasi, didampingi instruktur industri serta guru pendamping sekolah dengan rasio ideal 4:1.",
                'image_path' => 'images/hero-smks-nu.webp',
                'is_published' => true,
                'published_at' => now()->subDays(5),
                'views' => 48,
            ],
            [
                'slug' => 'prestasi-nurscope-2026-dan-lks-web-technology',
                'title' => 'Capaian Prestasi Siswa di NURSCOPE 2026 & LKS Kota Tasikmalaya',
                'category' => 'prestasi',
                'excerpt' => 'Siswa SMKS NU Tasikmalaya kembali menorehkan prestasi di bidang desain poster, cerdas cermat, dan teknologi web tingkat kota hingga provinsi.',
                'content' => "Peserta didik SMKS NU Tasikmalaya kembali menunjukkan daya saing vokasi pada berbagai ajang kompetisi tahun 2025 hingga 2026.\n\nPada ajang NURSCOPE 2026 Universitas BTH, siswa SMKS NU berhasil meraih Peringkat 1 Lomba Poster serta Peringkat 3 Lomba Cerdas Cermat. Sebelumnya pada LKS Kota Tasikmalaya 2025, jurusan RPL juga meraih Peringkat 1 Web Technology dan mewakili Kota Tasikmalaya ke tingkat Provinsi Jawa Barat.\n\nPrestasi ini menjadi buah dari kolaborasi pembinaan guru, ekstrakurikuler, serta budaya praktik di laboratorium dan bengkel sekolah.",
                'image_path' => 'images/campus-yard.webp',
                'is_published' => true,
                'published_at' => now()->subDays(12),
                'views' => 72,
            ],
            [
                'slug' => 'layanan-servis-motor-umum-rps-tbsm-dibuka',
                'title' => 'Teaching Factory RPS TBSM Buka Layanan Servis Motor untuk Masyarakat',
                'category' => 'kegiatan',
                'excerpt' => 'Melalui pintu khusus servis di sisi Jalan Argasari, bengkel RPS TBSM melayani masyarakat dengan standar budaya kerja 5S/5R dan K3.',
                'content' => "Sebagai bagian dari pengembangan Teaching Factory (TeFA) bersama jaringan bengkel mitra AHASS Honda, Ruang Praktik Siswa (RPS) Teknik & Bisnis Sepeda Motor (R.06) membuka akses layanan servis kendaraan roda dua bagi masyarakat sekitar.\n\nAkses penerimaan unit servis tersedia melalui gerbang khusus RPS TBSM di sisi Jalan Argasari tanpa mengganggu aktivitas pembelajaran di lapangan utama sekolah.\n\nSeluruh proses praktik mengacu pada standar budaya kerja 5S/5R, keselamatan kerja (K3), serta pendampingan guru produktif otomotif berpengalaman.",
                'image_path' => 'images/campus-uks.webp',
                'is_published' => true,
                'published_at' => now()->subDays(20),
                'views' => 39,
            ],
        ];

        foreach ($articles as $data) {
            Article::query()->updateOrCreate(
                ['slug' => $data['slug']],
                $data,
            );
        }
    }
}
