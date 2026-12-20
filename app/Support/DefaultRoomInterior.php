<?php

namespace App\Support;

use App\Models\FacilityItem;
use App\Models\Room;
use Illuminate\Database\Eloquent\Collection;

class DefaultRoomInterior
{
    /**
     * Build realistic starter facility items tailored to a room's category and function.
     *
     * @return list<array<string, mixed>>
     */
    public static function itemsForRoom(Room $room): array
    {
        $name = strtolower($room->name);
        $category = $room->category;

        if ($category === 'fasilitas') {
            $stallCount = str_contains($name, 'guru') ? 3 : 4;

            return [
                self::item('Bilik Toilet & Wastafel', 'toilet_stall', 'penunjang', $stallCount, 'unit', 'center'),
            ];
        }

        if ($category === 'aula') {
            return [
                self::item('Panggung & Podium Aula', 'stage_podium', 'meubelair', 1, 'set', 'front'),
                self::item('Kursi Peserta Aula', 'audience_chair', 'meubelair', 40, 'unit', 'center'),
                self::item('Layar Proyektor Besar', 'projector_screen', 'elektronik', 1, 'unit', 'front'),
                self::item('AC Split Aula', 'ac_unit', 'elektronik', 2, 'unit', 'left'),
            ];
        }

        if (str_contains($name, 'server')) {
            return [
                self::item('Rak Server & Jaringan', 'server_rack', 'elektronik', 5, 'unit', 'front'),
                self::item('Lemari Arsip & Sparepart', 'filing_cabinet', 'meubelair', 2, 'unit', 'back'),
                self::item('AC Split Server', 'ac_unit', 'elektronik', 2, 'unit', 'right'),
                self::item('APAR CO2 Server', 'apar', 'penunjang', 1, 'tabung', 'back'),
            ];
        }

        if (str_contains($name, 'ipa')) {
            return [
                self::item('Meja Praktikum Lab IPA', 'lab_bench', 'alat_praktik', 6, 'set', 'center'),
                self::item('Lemari Kaca Alat & Bahan', 'glass_cabinet', 'meubelair', 4, 'unit', 'back'),
                self::item('Papan Tulis Whiteboard', 'whiteboard', 'penunjang', 1, 'unit', 'front'),
                self::item('APAR Laboratorium', 'apar', 'penunjang', 1, 'tabung', 'back'),
            ];
        }

        if (str_contains($name, 'labkom') || str_contains($name, 'workshop') || (str_contains($name, 'rps') && str_contains($name, 'rpl'))) {
            return [
                self::item('Unit PC Workstation RPL', 'pc_workstation', 'elektronik', 24, 'set', 'center'),
                self::item('Meja Instruktur', 'teacher_desk', 'meubelair', 1, 'set', 'front'),
                self::item('Papan Tulis Whiteboard', 'whiteboard', 'penunjang', 1, 'unit', 'front'),
                self::item('Layar Proyektor', 'projector_screen', 'elektronik', 1, 'unit', 'front'),
                self::item('AC Split Lab', 'ac_unit', 'elektronik', 2, 'unit', 'right'),
            ];
        }

        if ($category === 'praktik') {
            return [
                self::item('Bike Lift & Unit Motor Praktik', 'moto_lift', 'alat_praktik', 6, 'unit', 'center'),
                self::item('Meja Kerja Bengkel', 'workbench', 'alat_praktik', 2, 'unit', 'front'),
                self::item('Tool Cabinet & Kunci', 'tool_cabinet', 'alat_praktik', 2, 'unit', 'back'),
                self::item('APAR Bengkel', 'apar', 'penunjang', 2, 'tabung', 'back'),
            ];
        }

        if (str_contains($name, 'perpustakaan')) {
            return [
                self::item('Rak Buku Perpustakaan', 'bookshelf', 'meubelair', 4, 'unit', 'center'),
                self::item('Meja Baca Siswa', 'reading_table', 'meubelair', 2, 'set', 'back'),
                self::item('Meja Layanan Pustakawan', 'office_desk', 'meubelair', 1, 'set', 'front'),
                self::item('AC Split Perpustakaan', 'ac_unit', 'elektronik', 1, 'unit', 'right'),
            ];
        }

        if (str_contains($name, 'rapat') || str_contains($name, 'osis')) {
            return [
                self::item('Meja Rapat & Kursi', 'meeting_table', 'meubelair', 1, 'set', 'center'),
                self::item('Layar Presentasi / Proyektor', 'projector_screen', 'elektronik', 1, 'unit', 'front'),
                self::item('Lemari Arsip', 'filing_cabinet', 'meubelair', 1, 'unit', 'back'),
                self::item('AC Split', 'ac_unit', 'elektronik', 1, 'unit', 'right'),
            ];
        }

        if (str_contains($name, 'management')) {
            return [
                self::item('Meja Kerja Kepala Sekolah / Manajemen', 'executive_desk', 'meubelair', 1, 'set', 'front'),
                self::item('Sofa Tamu Manajemen', 'sofa_set', 'meubelair', 1, 'set', 'left'),
                self::item('Rak Buku & Penghargaan', 'bookshelf', 'meubelair', 1, 'unit', 'back'),
                self::item('AC Split', 'ac_unit', 'elektronik', 1, 'unit', 'right'),
            ];
        }

        if (str_contains($name, 'satpam') || str_contains($name, 'piket')) {
            return [
                self::item('Meja Loket Pos Satpam & CCTV', 'security_desk', 'meubelair', 1, 'set', 'right'),
                self::item('Sofa / Kursi Tamu', 'sofa_set', 'meubelair', 1, 'set', 'left'),
                self::item('Lemari Kunci & Logbook', 'filing_cabinet', 'meubelair', 1, 'unit', 'front'),
                self::item('APAR Pos Jaga', 'apar', 'penunjang', 1, 'tabung', 'back'),
            ];
        }

        if (str_contains($name, 'uks')) {
            return [
                self::item('Tempat Tidur Pasien UKS', 'medical_bed', 'penunjang', 3, 'unit', 'front'),
                self::item('Lemari Obat Kaca', 'glass_cabinet', 'penunjang', 1, 'unit', 'back'),
                self::item('Meja Petugas UKS', 'office_desk', 'meubelair', 1, 'set', 'right'),
            ];
        }

        if (str_contains($name, 'bp') || str_contains($name, 'konseling')) {
            return [
                self::item('Meja Konseling BP/BK', 'office_desk', 'meubelair', 1, 'set', 'front'),
                self::item('Sofa Konseling', 'sofa_set', 'meubelair', 1, 'set', 'left'),
                self::item('Rak Arsip & Referensi', 'bookshelf', 'meubelair', 1, 'unit', 'back'),
                self::item('AC Split', 'ac_unit', 'elektronik', 1, 'unit', 'right'),
            ];
        }

        if ($category === 'kelas') {
            return [
                self::item('Meja & Kursi Siswa', 'student_desk', 'meubelair', 30, 'set', 'center'),
                self::item('Meja & Kursi Guru', 'teacher_desk', 'meubelair', 1, 'set', 'front'),
                self::item('Papan Tulis Whiteboard', 'whiteboard', 'penunjang', 1, 'unit', 'front'),
                self::item('Lemari Kelas', 'filing_cabinet', 'meubelair', 1, 'unit', 'back'),
            ];
        }

        return [
            self::item('Meja Kerja Staf & Guru', 'office_desk', 'meubelair', 6, 'set', 'center'),
            self::item('Lemari Arsip Besi', 'filing_cabinet', 'meubelair', 3, 'unit', 'back'),
            self::item('AC Split Kantor', 'ac_unit', 'elektronik', 2, 'unit', 'right'),
        ];
    }

    /**
     * Seed starter facility items for a single room.
     *
     * @return Collection<int, FacilityItem>
     */
    public static function seedRoom(Room $room, bool $replace = false): Collection
    {
        if ($replace) {
            $room->facilityItems()->delete();
        }

        $cleanCode = strtoupper((string) preg_replace('/[^A-Za-z0-9]/', '', $room->code));

        if ($cleanCode === '') {
            $cleanCode = 'RM'.$room->id;
        }

        $items = self::itemsForRoom($room);

        foreach ($items as $index => $attributes) {
            $code = sprintf('SRP-%s-%02d', $cleanCode, $index + 1);

            FacilityItem::query()->updateOrCreate(
                ['code' => $code],
                array_merge($attributes, [
                    'building_id' => $room->building_id,
                    'room_id' => $room->id,
                    'acquisition_year' => 2024,
                    'condition' => 'baik',
                    'render_in_3d' => true,
                ]),
            );
        }

        return $room->facilityItems()->orderBy('id')->get();
    }

    /**
     * @return array<string, mixed>
     */
    private static function item(
        string $name,
        string $itemType,
        string $category,
        int $quantity,
        string $unit,
        string $zone,
    ): array {
        return [
            'name' => $name,
            'item_type' => $itemType,
            'category' => $category,
            'quantity' => $quantity,
            'unit' => $unit,
            'placement' => [
                'zone' => $zone,
                'offset_x' => 0,
                'offset_z' => 0,
                'rotation_y' => 0,
            ],
        ];
    }
}
