<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Building;
use App\Models\FacilityItem;
use App\Models\Room;
use App\Models\SiteSetting;
use App\Support\SchoolCurriculumData;
use App\Support\SchoolStaffData;
use Illuminate\View\View;

class LandingController extends Controller
{
    /**
     * Render the public landing page for SMKS NU Tasikmalaya using official KSP 2026/2027 data.
     */
    public function __invoke(): View
    {
        $buildings = Building::query()
            ->whereIn('category', ['bangunan', 'layanan'])
            ->withCount(['rooms', 'facilityItems'])
            ->orderBy('id')
            ->get();

        $summary = [
            'buildings_count' => $buildings->count(),
            'rooms_count' => Room::query()->count(),
            'total_capacity' => (int) Room::query()->sum('capacity'),
            'facility_units_total' => (int) FacilityItem::query()->sum('quantity'),
            'students_total' => 242,
            'rombel_total' => 10,
            'teachers_total' => 27,
            'staff_total' => 6,
            'partners_total' => 47,
            'land_area' => '1.260 m²',
        ];

        $school = [
            'name' => 'SMKS NU Tasikmalaya',
            'npsn' => '20253319',
            'status' => 'Swasta (SMK Pusat Keunggulan)',
            'accreditation' => 'B (BAN-SM 2024)',
            'founded' => '28 Juli 2008',
            'sk' => '421.5/1628/Dikmen',
            'academic_year' => '2026/2027',
            'address' => 'Jl. Argasari No. 31, Kel. Argasari, Kec. Cihideung, Kota Tasikmalaya',
            'phone' => '0265 313275',
            'whatsapp' => '+62 822-1445-0808',
            'whatsapp_url' => 'https://wa.me/6282214450808',
            'email' => 'smknu.tasikmalayakota@gmail.com',
            'website' => 'smknutasikmalaya.sch.id',
            'nurasi_url' => 'https://nurasi.com',
            'principal' => 'Drs. H. Aceng Mubarok, M.Pd.',
            'committee_chair' => 'H. Asep Susanto, S.Ag., M.Pd.I.',
            'socials' => [
                ['label' => 'Instagram', 'handle' => '@smknutasikmalaya'],
                ['label' => 'TikTok', 'handle' => '@smksnutasikmalaya'],
                ['label' => 'Facebook', 'handle' => '@officialsmknutasikmalaya'],
                ['label' => 'YouTube', 'handle' => 'Smksnutasikmalaya'],
            ],
        ];

        $baikPillars = [
            [
                'letter' => 'B',
                'title' => 'Berkarakter Aswaja',
                'desc' => 'Memiliki keteguhan aqidah, mengamalkan tradisi NU, serta menjiwai sikap Tawassuth, Tawazun, I\'tidal, dan Tasamuh.',
            ],
            [
                'letter' => 'A',
                'title' => 'Akhlak yang Mulia',
                'desc' => 'Menjunjung nilai moral, sopan santun (silih asih, silih asuh), hormat kepada orang tua dan guru, serta jujur.',
            ],
            [
                'letter' => 'I',
                'title' => 'Integritas',
                'desc' => 'Memiliki komitmen, kedisiplinan, etos kerja tinggi, serta memegang teguh amanah profesional di dunia kerja.',
            ],
            [
                'letter' => 'K',
                'title' => 'Kompeten',
                'desc' => 'Menguasai keahlian standar industri (PPLG & Teknik Otomotif) dan mampu menghadirkan solusi berbasis teknologi.',
            ],
        ];

        $missions = [
            ['title' => 'Penguatan Literasi & IT', 'desc' => 'Meningkatkan literasi digital dan kompetensi IT guru maupun siswa sesuai era Industri 4.0.'],
            ['title' => 'Kemitraan Industri', 'desc' => 'Memperkuat sinergi link and match bersama PT. Kianos Multi Solusindo & PT. AHASS Motor Honda.'],
            ['title' => 'Kemitraan Vokasi Tinggi', 'desc' => 'Menjalin kerja sama perguruan tinggi vokasi untuk kelanjutan studi lulusan.'],
            ['title' => 'Wawasan Global & Bahasa', 'desc' => 'Mengintegrasikan Bahasa Inggris dalam pembelajaran produktif terpilih.'],
            ['title' => 'Sertifikasi Industri (LSP)', 'desc' => 'Menguatkan uji kompetensi terstandar industri melalui LSP & penguji eksternal DUDI.'],
            ['title' => 'Pembelajaran Hybrid', 'desc' => 'Menerapkan Hybrid Model Learning System melalui platform NUrasi & SASTI Patas.'],
            ['title' => 'Nilai & Entrepreneurship', 'desc' => 'Menanamkan sikap religius, kerja keras, pantang menyerah, dan jiwa wirausaha.'],
            ['title' => 'Keteladanan & Pancasila', 'desc' => 'Menguatkan pembinaan karakter dan keteladanan pendidik (NU Teacher Value).'],
            ['title' => 'STEAM & HOTS', 'desc' => 'Melatih penalaran kritis abad 21 melalui pembelajaran berbasis proyek dan STEAM.'],
            ['title' => 'Sekolah Pencetak Wirausaha', 'desc' => 'Mengembangkan Teaching Factory (TeFA) yang menghasilkan produk dan jasa nyata.'],
        ];

        $departments = [
            [
                'code' => 'PPLG • RPL',
                'accreditation' => 'Akreditasi B',
                'students' => '154 Siswa (75 L • 79 P)',
                'name' => 'Rekayasa Perangkat Lunak',
                'tagline' => 'Pengembangan Perangkat Lunak dan Gim • Mitra PT. Kianos Multi Solusindo',
                'head' => 'Adang Ardiansyah, S.T., Gr.',
                'vision' => 'Menjadi program keahlian yang unggul dan berdaya saing global di bidang Pengembangan Perangkat Lunak dan Gim yang mendukung ekonomi kreatif digital berlandaskan nilai-nilai Aswaja pada tahun 2028.',
                'accent' => 'blue',
                'careers' => [
                    'Junior Web / Mobile Developer',
                    'Software Tester & QA',
                    'Database Administrator',
                    'UI/UX Designer & Technopreneur',
                ],
                'facilities' => [
                    'Labkom (R.14) & Server (R.12)',
                    'Workshop & RPS RPL (R.27–R.28)',
                    'Mapel Pilihan IoT & Jaringan',
                    'TeFA Software House / IT Studio',
                ],
            ],
            [
                'code' => 'TO • TBSM / TSM',
                'accreditation' => 'Akreditasi B',
                'students' => '88 Siswa',
                'name' => 'Teknik Sepeda Motor',
                'tagline' => 'Teknik Otomotif • Mitra PT. AHM, DAM & Jaringan AHASS Honda',
                'head' => 'Yusup Permana, S.T., Gr.',
                'vision' => 'Menciptakan pelaksana lapangan (Mekanik Muda) yang terampil, berakhlak mulia, profesional, dan berjiwa wirausaha di bidang Teknik Otomotif pada tahun 2028.',
                'accent' => 'red',
                'careers' => [
                    'Junior Mechanic Bengkel Resmi',
                    'Service Advisor & Sparepart',
                    'Wirausaha Bengkel Mandiri',
                    'Operator Manufaktur Otomotif',
                ],
                'facilities' => [
                    'Ruang Praktik TBSM (R.11)',
                    'RPS TBSM (R.06) + Servis Umum',
                    'Standar Budaya 5S/5R & K3',
                    'TeFA Bengkel Mitra AHASS',
                ],
            ],
        ];

        $partners = [
            ['group' => 'Kurikulum & Industri Utama', 'items' => [
                'PT. Astra Honda Motor (AHM)',
                'PT. Daya Adicipta Motora (DAM)',
                'PT. Kianos Multi Solusindo',
                'PT. Satu Visi Indocreative',
                'Neosantara',
                'PT. Digital Media Techindo',
            ]],
            ['group' => 'Teaching Factory & Riset Kampus', 'items' => [
                'Universitas Telkom',
                'INU Tasikmalaya',
                'STT YBSI Tasikmalaya',
                'STMIK DCI Tasikmalaya',
                'PT. Satu Visi Indosinergi',
                'PT. Trigemilang Mandiri',
            ]],
        ];

        $achievements = [
            ['year' => '2026', 'award' => 'Peringkat 1', 'event' => 'Lomba Poster — NURSCOPE 2026 Univ. BTH', 'winner' => 'Sendi Saputra'],
            ['year' => '2026', 'award' => 'Peringkat 3', 'event' => 'Lomba Cerdas Cermat — NURSCOPE 2026 Univ. BTH', 'winner' => 'Alfarezal, M. Fardan, Reva'],
            ['year' => '2025', 'award' => 'Peringkat 1', 'event' => 'LKS Web Technology Kota Tasikmalaya (Wakil Jabar)', 'winner' => 'Silma Sintia'],
            ['year' => '2025', 'award' => 'Peringkat 5', 'event' => 'LKS Teknik Otomotif Kota Tasikmalaya', 'winner' => 'Haikal Rahman'],
            ['year' => '2024', 'award' => 'Juara 1', 'event' => 'UMB Smart City Hackathon 2024', 'winner' => 'Tim Nurasi'],
            ['year' => '2022', 'award' => 'Juara 1 Prov. / 6 Nas.', 'event' => 'LKS IT Software Kota, Jabar & Nasional', 'winner' => 'Muhammad Haikal'],
            ['year' => '2022', 'award' => 'Juara 2 Nasional', 'event' => 'MHQ Putri NUCLEARS 2022', 'winner' => 'Nasysya Wasilatul Hidayah'],
            ['year' => '2021', 'award' => 'Juara 1', 'event' => 'LKS Web Technology Kota Tasikmalaya', 'winner' => 'Pepi'],
        ];

        $extracurriculars = [
            ['group' => 'Organisasi & Keagamaan', 'items' => ['OSIS & MPK', 'Ikatan Remaja Masjid (IRMA)']],
            ['group' => 'Kebangsaan & Bela Negara', 'items' => ['Gerakan Pramuka', 'Paskibra', 'PMR']],
            ['group' => 'Olahraga & Kesehatan', 'items' => ['Futsal', 'Perisai Diri', 'Bola Voli', 'Badminton']],
            ['group' => 'Seni, Budaya & Bahasa', 'items' => ['English Club', 'Seni Budaya']],
        ];

        $habits = [
            'MAKESTA (IPNU / IPPNU)',
            'Jumat Berkah, Yasinan & Istighosah',
            'Literasi Pagi & Gerakan 7 KAIH',
            'Senam Anak Indonesia Hebat (SAIH)',
            'Budaya Kerja 5S / 5R & K3',
            'Sekolah Ramah Anak (Anti-Bullying)',
        ];

        $principal = SchoolStaffData::principal();
        $ptkSummary = SchoolStaffData::summary();
        $teachers = SchoolStaffData::teachers();
        $educationStaff = SchoolStaffData::educationStaff();
        $staffDirectory = array_merge($teachers, $educationStaff);

        $curriculum = [
            'overview' => SchoolCurriculumData::overview(),
            'structure' => SchoolCurriculumData::structure(),
            'electives' => SchoolCurriculumData::electives(),
            'pklSteps' => SchoolCurriculumData::pklSteps(),
            'assessment' => SchoolCurriculumData::assessmentAndCocurricular(),
        ];

        $latestArticles = Article::query()
            ->published()
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->limit(3)
            ->get();

        $hero = SiteSetting::hero();

        return view('landing', [
            'school' => $school,
            'hero' => $hero,
            'buildings' => $buildings,
            'summary' => $summary,
            'baikPillars' => $baikPillars,
            'missions' => $missions,
            'departments' => $departments,
            'partners' => $partners,
            'achievements' => $achievements,
            'extracurriculars' => $extracurriculars,
            'habits' => $habits,
            'principal' => $principal,
            'ptkSummary' => $ptkSummary,
            'teachers' => $teachers,
            'educationStaff' => $educationStaff,
            'staffDirectory' => $staffDirectory,
            'curriculum' => $curriculum,
            'latestArticles' => $latestArticles,
        ]);
    }
}
