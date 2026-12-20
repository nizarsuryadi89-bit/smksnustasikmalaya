<?php

namespace Database\Seeders;

use App\Models\Building;
use Illuminate\Database\Seeder;

class BuildingSeeder extends Seeder
{
    /**
     * Seed campus buildings and site assets for SMKS NU Tasikmalaya.
     */
    public function run(): void
    {
        $buildings = [
            [
                'code' => 'BLD-NORTH',
                'name' => 'Gedung Utama (Sayap Utara)',
                'category' => 'bangunan',
                'wing' => 'north',
                'floors_count' => 2,
                'description' => 'Sayap belakang 2 lantai dengan atap genteng merah pada elevasi lantai 3. Memuat kelas TSM & praktik TBSM di Lt. 1, serta Server, Rapat, Labkom, dan kelas RPL di Lt. 2.',
                'position_x' => 0,
                'position_y' => 0,
                'position_z' => -16.5,
                'size_w' => 52,
                'size_h' => 6.8,
                'size_d' => 10,
                'status' => 'aktif',
                'meta' => [
                    'roof' => 'hipped',
                    'camera' => ['pos' => [0, 15, 22], 'target' => [0, 4, -16.5]],
                ],
            ],
            [
                'code' => 'BLD-WEST',
                'name' => 'Sayap Barat (Manajemen, RPL & Perpustakaan)',
                'category' => 'bangunan',
                'wing' => 'west',
                'floors_count' => 3,
                'description' => 'Gedung 3 lantai sisi kiri dengan atap dak cor penutup tangga sudut & instalasi 2 unit toren air di atasnya. Lt. 1 Manajemen & TU, Lt. 2 Kelas XII RPL 1–2, Lt. 3 Perpustakaan, Lab IPA & XII RPPL 3.',
                'position_x' => -22,
                'position_y' => 0,
                'position_z' => 4.5,
                'size_w' => 9.2,
                'size_h' => 10.2,
                'size_d' => 25,
                'status' => 'aktif',
                'meta' => [
                    'roof' => 'hipped',
                    'camera' => ['pos' => [-2, 16, 26], 'target' => [-22, 5, 4.5]],
                ],
            ],
            [
                'code' => 'BLD-EAST',
                'name' => 'Sayap Timur (Guru, Aula & Workshop RPL)',
                'category' => 'bangunan',
                'wing' => 'east',
                'floors_count' => 3,
                'description' => 'Gedung 3 lantai sisi kanan dengan atap dak cor penutup tangga sudut & instalasi 2 unit toren air di atasnya. Lt. 1 Guru & RPS TSM, Lt. 2 Aula & XI RPL 1–2, Lt. 3 Instruktur, Workshop & RPS RPL.',
                'position_x' => 22,
                'position_y' => 0,
                'position_z' => 4.5,
                'size_w' => 9.2,
                'size_h' => 10.2,
                'size_d' => 25,
                'status' => 'aktif',
                'meta' => [
                    'roof' => 'hipped',
                    'signage' => 'SMKS NU TASIKMALAYA',
                    'camera' => ['pos' => [2, 16, 26], 'target' => [22, 5, 4.5]],
                ],
            ],
            [
                'code' => 'BLD-FRONT-W',
                'name' => 'Gedung Depan Barat (Ruang UKS)',
                'category' => 'layanan',
                'wing' => 'south',
                'floors_count' => 1,
                'description' => 'Bangunan 1 lantai di sisi depan kiri dekat gerbang utama yang berfungsi sebagai Ruang UKS (R.03).',
                'position_x' => -10.5,
                'position_y' => 0,
                'position_z' => 14.2,
                'size_w' => 9.8,
                'size_h' => 3.5,
                'size_d' => 5.6,
                'status' => 'aktif',
                'meta' => [
                    'roof' => 'flat',
                    'camera' => ['pos' => [-10.5, 9, 27], 'target' => [-10.5, 2, 14.2]],
                ],
            ],
            [
                'code' => 'BLD-FRONT-E',
                'name' => 'Gedung Depan Timur (Pos Satpam, Piket, OSIS & BP/BK)',
                'category' => 'layanan',
                'wing' => 'south',
                'floors_count' => 2,
                'description' => 'Bangunan 2 lantai di sisi depan kanan dekat gerbang utama. Lt. 1 Pos Satpam & Ruang Piket (R.04) serta Ruang OSIS (R.05) tepat di bawah gedung BK, Lt. 2 Ruang BP/BK (R.20).',
                'position_x' => 10.2,
                'position_y' => 0,
                'position_z' => 14.2,
                'size_w' => 10.4,
                'size_h' => 6.8,
                'size_d' => 5.6,
                'status' => 'aktif',
                'meta' => [
                    'roof' => 'flat',
                    'camera' => ['pos' => [10.2, 11, 29], 'target' => [10.2, 3.5, 14.2]],
                ],
            ],
            [
                'code' => 'GRT-001',
                'name' => 'Gerbang Utama (Jl. Argasari)',
                'category' => 'akses',
                'wing' => 'site',
                'floors_count' => 1,
                'description' => 'Gerbang utama kuning-biru berlogo SMKS NU Tasikmalaya di sisi selatan yang terhubung langsung dengan Jalan Argasari.',
                'position_x' => 0,
                'position_y' => 0,
                'position_z' => 17.7,
                'size_w' => 7.6,
                'size_h' => 4.2,
                'size_d' => 1.0,
                'status' => 'aktif',
                'meta' => [
                    'camera' => ['pos' => [0, 7.5, 32], 'target' => [0, 2.5, 12]],
                ],
            ],
            [
                'code' => 'PGR-001',
                'name' => 'Pagar Depan & Taman',
                'category' => 'infrastruktur',
                'wing' => 'site',
                'floors_count' => 1,
                'description' => 'Pagar besi bermotif diagonal dengan rangka biru, pondasi batu alam, dan jalur taman rendah berjarak 0,5 m dari bangunan sepanjang Jalan Argasari.',
                'position_x' => 0,
                'position_y' => 0,
                'position_z' => 17.7,
                'size_w' => 54.2,
                'size_h' => 2.55,
                'size_d' => 1.2,
                'status' => 'aktif',
                'meta' => null,
            ],
            [
                'code' => 'INF-PRK-001',
                'name' => 'Lapangan Tengah & Parkir',
                'category' => 'area_terbuka',
                'wing' => 'site',
                'floors_count' => 1,
                'description' => 'Area terbuka hijau dan lapangan upacara/olahraga yang dikelilingi oleh sayap utara, barat, timur, dan selatan.',
                'position_x' => 0,
                'position_y' => 0,
                'position_z' => -0.5,
                'size_w' => 28,
                'size_h' => 0.15,
                'size_d' => 18,
                'status' => 'aktif',
                'meta' => [
                    'camera' => ['pos' => [18, 22, 22], 'target' => [0, 1, -1]],
                ],
            ],
            [
                'code' => 'INF-JLN-001',
                'name' => 'Jalan Argasari',
                'category' => 'infrastruktur',
                'wing' => 'site',
                'floors_count' => 1,
                'description' => 'Akses jalan raya utama di sisi depan (selatan) kompleks SMKS NU Tasikmalaya.',
                'position_x' => 0,
                'position_y' => 0,
                'position_z' => 26.2,
                'size_w' => 100,
                'size_h' => 0.2,
                'size_d' => 8.0,
                'status' => 'aktif',
                'meta' => null,
            ],
        ];

        foreach ($buildings as $data) {
            Building::query()->updateOrCreate(
                ['code' => $data['code']],
                $data,
            );
        }
    }
}
