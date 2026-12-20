<?php

namespace App\Support;

class SchoolCurriculumData
{
    /**
     * Summary highlights for Kurikulum Merdeka SMKS NU Tasikmalaya (KSP 2026/2027).
     *
     * @return array{
     *     regulation: string,
     *     total_jp: string,
     *     intra_jp: string,
     *     p5_jp: string,
     *     practice_ratio: string,
     *     pkl_summary: string,
     *     weekly_totals: array{x: string, xi: string, xii: string},
     *     calendar_url: string
     * }
     */
    public static function overview(): array
    {
        return [
            'regulation' => 'Kurikulum Merdeka • Permendikbudristek No. 12 Tahun 2024 (SMK 3 Tahun)',
            'total_jp' => '5.202 JP',
            'intra_jp' => '4.770 JP',
            'p5_jp' => '432 JP',
            'practice_ratio' => '70% Praktik / 30% Umum',
            'pkl_summary' => '18 Minggu (792 JP) • Blok Tuntas Kelas XII',
            'weekly_totals' => [
                'x' => '52 JP',
                'xi' => '50 JP',
                'xii' => '44 JP / 47 JP',
            ],
            'calendar_url' => 'https://shorturl.at/0WXI9',
        ];
    }

    /**
     * Weekly hour structure by subject group (KSP Tabel 4.2, pages 79–81).
     *
     * @return list<array{
     *     group: string,
     *     rows: list<array{subject: string, x: string, xi: string, xii: string, total_jp: string}>
     * }>
     */
    public static function structure(): array
    {
        return [
            [
                'group' => 'A. Kelompok Mata Pelajaran Umum & Muatan Lokal',
                'rows' => [
                    ['subject' => 'Pendidikan Agama Islam & Budi Pekerti', 'x' => '3', 'xi' => '3', 'xii' => '- / 2', 'total_jp' => '270'],
                    ['subject' => 'Pendidikan Pancasila', 'x' => '2', 'xi' => '2', 'xii' => '- / 2', 'total_jp' => '180'],
                    ['subject' => 'Bahasa Indonesia', 'x' => '4', 'xi' => '3', 'xii' => '- / 2', 'total_jp' => '306'],
                    ['subject' => 'PJOK', 'x' => '3', 'xi' => '2', 'xii' => '- / -', 'total_jp' => '180'],
                    ['subject' => 'Sejarah', 'x' => '2', 'xi' => '2', 'xii' => '- / -', 'total_jp' => '144'],
                    ['subject' => 'Seni Budaya', 'x' => '2', 'xi' => '-', 'xii' => '- / -', 'total_jp' => '72'],
                    ['subject' => 'Matematika', 'x' => '4', 'xi' => '3', 'xii' => '- / 2', 'total_jp' => '306'],
                    ['subject' => 'Bahasa Inggris', 'x' => '4', 'xi' => '4', 'xii' => '- / 2', 'total_jp' => '360'],
                    ['subject' => 'Mulok: Aswaja An-Nahdliyah', 'x' => '2', 'xi' => '2', 'xii' => '- / 2', 'total_jp' => '108'],
                    ['subject' => 'Mulok: Bahasa Sunda', 'x' => '2', 'xi' => '2', 'xii' => '- / -', 'total_jp' => '72'],
                ],
            ],
            [
                'group' => 'B. Kelompok Mata Pelajaran Kejuruan',
                'rows' => [
                    ['subject' => 'Informatika', 'x' => '4', 'xi' => '-', 'xii' => '- / -', 'total_jp' => '144'],
                    ['subject' => 'Proyek IPAS', 'x' => '6', 'xi' => '-', 'xii' => '- / -', 'total_jp' => '216'],
                    ['subject' => 'Dasar-Dasar Program Keahlian', 'x' => '12', 'xi' => '-', 'xii' => '- / -', 'total_jp' => '432'],
                    ['subject' => 'Konsentrasi Keahlian (PPLG / Otomotif)', 'x' => '-', 'xi' => '18', 'xii' => '- / 22', 'total_jp' => '1.044'],
                    ['subject' => 'Projek Kreatif & Kewirausahaan (PKK)', 'x' => '-', 'xi' => '5', 'xii' => '- / 5', 'total_jp' => '360'],
                    ['subject' => 'Mata Pelajaran Pilihan', 'x' => '-', 'xi' => '4', 'xii' => '- / 6', 'total_jp' => '216'],
                    ['subject' => 'Praktik Kerja Lapangan (PKL)', 'x' => '-', 'xi' => '-', 'xii' => '44 (Blok) / -', 'total_jp' => '792'],
                ],
            ],
            [
                'group' => 'C. Kokurikuler (P5 & Rahmatan Lil \'Alamin)',
                'rows' => [
                    ['subject' => 'Kokurikuler (P5 & RA)', 'x' => '4', 'xi' => '4', 'xii' => '- / -', 'total_jp' => '432'],
                ],
            ],
        ];
    }

    /**
     * Elective subjects (Mata Pelajaran Pilihan, 216 JP total in Kelas XI–XII).
     *
     * @return list<array{
     *     department: string,
     *     accent: string,
     *     subjects: list<array{name: string, desc: string}>
     * }>
     */
    public static function electives(): array
    {
        return [
            [
                'department' => 'PPLG / Rekayasa Perangkat Lunak',
                'accent' => 'blue',
                'subjects' => [
                    [
                        'name' => 'Internet of Things (IoT)',
                        'desc' => 'Integrasi perangkat lunak dengan perangkat keras/sensor berbasis jaringan untuk otomasi, smart home, smart farming, dan Industri 4.0.',
                    ],
                    [
                        'name' => 'Komputer dan Jaringan Dasar',
                        'desc' => 'Arsitektur komputer, sistem operasi, infrastruktur jaringan lokal/cloud, dan dasar cyber security bagi pengembang aplikasi.',
                    ],
                ],
            ],
            [
                'department' => 'Teknik Otomotif / Teknik Sepeda Motor',
                'accent' => 'red',
                'subjects' => [
                    [
                        'name' => 'Pengelolaan Manajemen Bengkel',
                        'desc' => 'Tata kelola bisnis otomotif, pelayanan service advisor, kontrol suku cadang, serta standar K3 dan budaya 5S/5R sesuai standar AHASS.',
                    ],
                    [
                        'name' => 'Sistem Kerja Bangku Bengkel Sepeda Motor',
                        'desc' => 'Keterampilan dasar hand tools & bench work, presisi pengerjaan komponen mesin, serta perawatan mekanis kendaraan.',
                    ],
                    [
                        'name' => 'Gambar Teknik Otomotif',
                        'desc' => 'Membaca, menginterpretasikan, dan membuat diagram teknis kelistrikan, chasis, serta komponen mesin sesuai simbol internasional.',
                    ],
                ],
            ],
        ];
    }

    /**
     * Five-step PKL implementation mechanism (KSP pages 85–87).
     *
     * @return list<array{title: string, desc: string}>
     */
    public static function pklSteps(): array
    {
        return [
            [
                'title' => 'Pemetaan Industri & MoU',
                'desc' => 'BKK dan Pokja PKL memverifikasi kelayakan DUDI (PT. Kianos Multi Solusindo, Diskominfo, jaringan AHASS Honda, dll.) sesuai capaian pembelajaran.',
            ],
            [
                'title' => 'Pembekalan 2 Minggu',
                'desc' => 'Job orientation & shadowing meliputi etos kerja, budaya 5S/5R, K3, komunikasi profesional, jurnal harian, dan laporan portofolio.',
            ],
            [
                'title' => 'Sistem Blok Tuntas Kelas XII',
                'desc' => 'Dilaksanakan penuh pada Semester 5 selama 18 minggu / 6 bulan dengan beban belajar 792 JP (44 JP/minggu).',
            ],
            [
                'title' => 'Pendampingan Ganda (Rasio 4:1)',
                'desc' => 'Setiap siswa didampingi instruktur industri (DUDI) dan guru pendamping sekolah dengan rasio ideal 1 guru maksimal 4 siswa.',
            ],
            [
                'title' => 'Evaluasi, Sertifikat & UKK',
                'desc' => 'Penilaian menyeluruh berbasis portofolio PKL dan uji kompetensi bersama asesor resmi dunia industri.',
            ],
        ];
    }

    /**
     * Report card weighting and cocurricular allocations (KSP pages 100–101, 128).
     *
     * @return array{
     *     grading: list<array{label: string, percent: string, note: string}>,
     *     cocurricular: list<array{level: string, hours: string}>
     * }
     */
    public static function assessmentAndCocurricular(): array
    {
        return [
            'grading' => [
                ['label' => 'Asesmen Formatif / Harian', 'percent' => '53%', 'note' => 'Pemantauan proses belajar & capaian TP'],
                ['label' => 'Penilaian Sumatif Tengah Semester (PSTS)', 'percent' => '20%', 'note' => 'Evaluasi capaian tengah semester'],
                ['label' => 'Penilaian Sumatif Akhir (PSAS / PSAT)', 'percent' => '27%', 'note' => 'Evaluasi capaian akhir semester'],
            ],
            'cocurricular' => [
                ['level' => 'Kelas X (Fase E)', 'hours' => '180 JP / tahun'],
                ['level' => 'Kelas XI (Fase F)', 'hours' => '144 JP / tahun'],
                ['level' => 'Kelas XII (Fase F)', 'hours' => '32 JP / tahun'],
            ],
        ];
    }
}
