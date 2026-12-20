/**
 * Campus3D interior: perabot & sarana prasarana dinamis dari database Laravel (facility_items).
 * Frame lokal ruang: +z = sisi pintu (koridor), -z = dinding papan tulis, y=0 lantai.
 */
(function () {
    'use strict';

    const C = window.Campus3D;
    const FH = C.FH;
    const PI = Math.PI;
    const DEG = PI / 180;

    /* ---------------------------------------------------------- Item Catalog */
    C.ITEM_CATALOG = [
        { type: 'student_desk', label: 'Meja & Kursi Siswa', category: 'meubelair', unit: 'set', group: 'Meja & Kursi', icon: '🪑' },
        { type: 'teacher_desk', label: 'Meja & Kursi Guru / Instruktur', category: 'meubelair', unit: 'set', group: 'Meja & Kursi', icon: '🧑‍🏫' },
        { type: 'office_desk', label: 'Meja Kerja Staf / PC Kantor', category: 'meubelair', unit: 'set', group: 'Meja & Kursi', icon: '💼' },
        { type: 'executive_desk', label: 'Meja Eksekutif / Manajemen', category: 'meubelair', unit: 'set', group: 'Meja & Kursi', icon: '🛋' },
        { type: 'meeting_table', label: 'Meja Rapat & Kursi', category: 'meubelair', unit: 'set', group: 'Meja & Kursi', icon: '📋' },
        { type: 'reading_table', label: 'Meja Baca Perpustakaan', category: 'meubelair', unit: 'set', group: 'Meja & Kursi', icon: '📖' },
        { type: 'audience_chair', label: 'Kursi Peserta / Aula', category: 'meubelair', unit: 'unit', group: 'Meja & Kursi', icon: '💺' },
        { type: 'sofa_set', label: 'Sofa Tamu / Konseling', category: 'meubelair', unit: 'set', group: 'Meja & Kursi', icon: '🛋' },
        { type: 'security_desk', label: 'Meja Loket Pos Satpam & CCTV', category: 'meubelair', unit: 'set', group: 'Meja & Kursi', icon: '🛡' },
        { type: 'stage_podium', label: 'Panggung & Podium Aula', category: 'meubelair', unit: 'set', group: 'Meja & Kursi', icon: '🎤' },
        { type: 'pc_workstation', label: 'PC Workstation / Komputer Lab', category: 'elektronik', unit: 'set', group: 'Elektronik & TI', icon: '🖥' },
        { type: 'server_rack', label: 'Rak Server & Jaringan', category: 'elektronik', unit: 'unit', group: 'Elektronik & TI', icon: '🗄' },
        { type: 'projector_screen', label: 'Layar Proyektor / Presentasi', category: 'elektronik', unit: 'unit', group: 'Elektronik & TI', icon: '📽' },
        { type: 'ac_unit', label: 'AC Split Pendingin', category: 'elektronik', unit: 'unit', group: 'Elektronik & TI', icon: '❄' },
        { type: 'whiteboard', label: 'Papan Tulis Whiteboard', category: 'penunjang', unit: 'unit', group: 'Presentasi & Dinding', icon: '🧾' },
        { type: 'bookshelf', label: 'Rak Buku / Referensi', category: 'meubelair', unit: 'unit', group: 'Penyimpanan', icon: '📚' },
        { type: 'filing_cabinet', label: 'Lemari Arsip Besi / Kelas', category: 'meubelair', unit: 'unit', group: 'Penyimpanan', icon: '🗄' },
        { type: 'glass_cabinet', label: 'Lemari Kaca Obat / Alat Lab', category: 'penunjang', unit: 'unit', group: 'Penyimpanan', icon: '🧪' },
        { type: 'tool_cabinet', label: 'Tool Cabinet & Kunci Bengkel', category: 'alat_praktik', unit: 'unit', group: 'Praktik & Bengkel', icon: '🧰' },
        { type: 'lab_bench', label: 'Meja Praktikum Lab IPA', category: 'alat_praktik', unit: 'set', group: 'Praktik & Bengkel', icon: '🔬' },
        { type: 'moto_lift', label: 'Bike Lift & Motor Praktik', category: 'alat_praktik', unit: 'unit', group: 'Praktik & Bengkel', icon: '🏍' },
        { type: 'workbench', label: 'Meja Kerja Bengkel', category: 'alat_praktik', unit: 'unit', group: 'Praktik & Bengkel', icon: '🔧' },
        { type: 'medical_bed', label: 'Tempat Tidur Pasien UKS', category: 'penunjang', unit: 'unit', group: 'Layanan & Fasilitas', icon: '🛏' },
        { type: 'toilet_stall', label: 'Bilik Toilet & Wastafel', category: 'penunjang', unit: 'unit', group: 'Layanan & Fasilitas', icon: '🚻' },
        { type: 'apar', label: 'APAR Pemadam Kebakaran', category: 'penunjang', unit: 'tabung', group: 'Layanan & Fasilitas', icon: '🧯' },
        { type: 'water_tank', label: 'Toren Air / Tangki Penampungan', category: 'penunjang', unit: 'unit', group: 'Layanan & Fasilitas', icon: '🛢' },
        { type: 'custom_box', label: 'Peralatan / Sarana Lainnya', category: 'penunjang', unit: 'unit', group: 'Layanan & Fasilitas', icon: '📦' },
    ];

    /* ----------------------------------------------------------- Primitives */
    function clamp(v, min, max) {
        if (min > max) {
            return (min + max) / 2;
        }
        return Math.max(min, Math.min(max, v));
    }

    function blocksDoor(x, z, D, doorX) {
        return Math.abs(x - (doorX || 0)) < 0.78 && z > D / 2 - 0.88;
    }

    function conditionMarker(b, condition, x, y, z) {
        if (condition === 'rusak_ringan') {
            b.sph(0.11, 'yellow', x, y, z, 1, 1, 1, 6);
        } else if (condition === 'rusak_berat') {
            b.sph(0.12, 'red', x, y, z, 1, 1, 1, 6);
        }
    }

    function chair(b, x, z, key) {
        const k = key || 'seatBlue';
        b.blk(0.42, 0.05, 0.42, k, x, 0.45, z);
        b.blk(0.42, 0.42, 0.05, k, x, 0.5, z + 0.2);
        [-0.17, 0.17].forEach((dx) => [-0.16, 0.16].forEach((dz) => b.blk(0.04, 0.45, 0.04, 'metal', x + dx, 0, z + dz)));
    }

    function chairFacing(b, x, z, ry, key) {
        b.at(x, 0, z, ry);
        chair(b, 0, 0, key);
        b.pop();
    }

    function desk(b, x, z, w) {
        b.blk(w, 0.04, 0.5, 'wood', x, 0.72, z);
        b.blk(0.04, 0.72, 0.44, 'metal', x - w / 2 + 0.05, 0, z);
        b.blk(0.04, 0.72, 0.44, 'metal', x + w / 2 - 0.05, 0, z);
    }

    function pcTable(b, x, z, w, lit) {
        b.blk(w, 0.04, 0.6, 'wood', x, 0.74, z);
        b.blk(0.04, 0.74, 0.55, 'metal', x - w / 2 + 0.05, 0, z);
        b.blk(0.04, 0.74, 0.55, 'metal', x + w / 2 - 0.05, 0, z);
        b.blk(0.52, 0.32, 0.03, lit ? 'screenOn' : 'screen', x, 0.98, z - 0.1);
        b.blk(0.06, 0.24, 0.06, 'black', x, 0.78, z - 0.1);
        b.blk(0.4, 0.015, 0.14, 'white', x, 0.78, z + 0.12);
        b.blk(0.2, 0.38, 0.4, 'black', x + w / 2 - 0.2, 0, z + 0.05);
    }

    function officeDesk(b, x, z) {
        b.blk(1.4, 0.04, 0.7, 'wood', x, 0.74, z);
        b.blk(0.04, 0.74, 0.64, 'metal', x - 0.65, 0, z);
        b.blk(0.4, 0.7, 0.6, 'woodDark', x + 0.45, 0.04, z);
        b.blk(0.5, 0.32, 0.03, 'screenOn', x - 0.1, 0.99, z - 0.15);
        b.blk(0.06, 0.24, 0.06, 'black', x - 0.1, 0.78, z - 0.15);
        b.blk(0.4, 0.015, 0.14, 'white', x - 0.1, 0.78, z + 0.1);
        chair(b, x - 0.1, z + 0.75, 'seatBlack');
    }

    function drawBookshelf(b, x, z, w, books, rng) {
        b.blk(w, 2.0, 0.4, 'woodDark', x, 0, z);
        if (!books) {
            return;
        }
        const keys = ['bookRed', 'bookBlue', 'bookGreen', 'bookYellow', 'white'];
        const rand = rng || C.rnd;
        for (let lv = 0; lv < 4; lv++) {
            const n = Math.floor((w - 0.1) / 0.14);
            for (let k = 0; k < n; k++) {
                const h = 0.26 + rand() * 0.12;
                b.blk(0.1, h, 0.28, keys[(rand() * 5) | 0], x - w / 2 + 0.1 + k * 0.14, 0.18 + lv * 0.46, z + 0.04);
            }
        }
    }

    function drawWhiteboard(b, L, x, z) {
        const w = Math.max(1.4, Math.min(3.4, L - 1.2));
        b.blk(w + 0.12, 1.22, 0.04, 'metal', x, 0.94, z);
        b.blk(w, 1.1, 0.06, 'board', x, 1.0, z + 0.01);
        b.blk(w, 0.04, 0.1, 'metal', x, 0.96, z + 0.05);
        if (w + 1.4 < L) {
            b.cyl(0.2, 0.2, 0.04, 14, 'white', x - w / 2 - 0.45, 2.35, z + 0.02, PI / 2, 0, 0);
        }
    }

    function drawProjectorScreen(b, L, x, z) {
        const w = Math.max(1.6, Math.min(2.6, L - 1.8));
        b.blk(w + 0.16, 0.12, 0.12, 'black', x, 2.38, z + 0.04);
        b.blk(w, 1.32, 0.04, 'white', x, 1.06, z + 0.05);
        b.blk(w + 0.06, 0.05, 0.06, 'black', x, 1.03, z + 0.05);
    }

    function drawAcUnit(b, x, y, z) {
        b.blk(0.95, 0.28, 0.22, 'white', x, y, z);
        b.blk(0.84, 0.04, 0.06, 'black', x, y + 0.03, z + 0.1);
        b.blk(0.08, 0.03, 0.02, 'led', x + 0.34, y + 0.12, z + 0.11);
    }

    function drawApar(b, x, z) {
        b.cyl(0.11, 0.11, 0.52, 10, 'red', x, 0.26, z);
        b.cyl(0.05, 0.08, 0.08, 8, 'black', x, 0.56, z);
        b.blk(0.03, 0.1, 0.1, 'black', x + 0.04, 0.56, z);
    }

    function drawLabBench(b, x, z) {
        b.blk(1.9, 0.84, 0.82, 'woodDark', x, 0, z);
        b.blk(1.96, 0.06, 0.88, 'labTop', x, 0.84, z);
        b.blk(0.38, 0.04, 0.28, 'metal', x + 0.45, 0.9, z);
        b.cyl(0.02, 0.02, 0.28, 6, 'chrome', x + 0.45, 1.04, z - 0.1);
        [-0.55, 0.55].forEach((dx) => {
            b.cyl(0.16, 0.16, 0.05, 10, 'seatBlack', x + dx, 0.48, z + 0.72);
            b.cyl(0.03, 0.03, 0.48, 6, 'metal', x + dx, 0.24, z + 0.72);
        });
    }

    function drawMedicalBed(b, x, z) {
        b.blk(0.88, 0.4, 1.92, 'metal', x, 0, z);
        b.blk(0.84, 0.12, 1.84, 'mattress', x, 0.4, z);
        b.blk(0.48, 0.08, 0.28, 'white', x, 0.52, z - 0.68);
        b.blk(0.86, 0.05, 1.15, 'sheet', x, 0.52, z + 0.42);
    }

    function drawServerRack(b, x, z) {
        b.blk(0.62, 2.0, 0.88, 'black', x, 0, z);
        for (let k = 0; k < 6; k++) {
            b.blk(0.5, 0.04, 0.02, 'led', x, 0.36 + k * 0.28, z + 0.45);
        }
    }

    /* -------------------------------------------------- Dynamic Furnishers */
    function resolveZoneCenter(zone, L, D, defaultX, defaultZ) {
        switch (zone) {
            case 'front':
                return [defaultX, -D / 2 + Math.min(1.55, D * 0.24)];
            case 'back':
                return [defaultX, D / 2 - Math.min(0.85, D * 0.18)];
            case 'left':
                return [-L / 2 + Math.min(1.15, L * 0.22), defaultZ];
            case 'right':
                return [L / 2 - Math.min(1.15, L * 0.22), defaultZ];
            case 'center':
                return [0, 0.15];
            default:
                return [defaultX, defaultZ];
        }
    }

    function withPlacement(b, L, D, x, z, pl, cb) {
        const ox = Number(pl && pl.offset_x) || 0;
        const oz = Number(pl && pl.offset_z) || 0;
        const ry = (Number(pl && pl.rotation_y) || 0) * DEG;
        const px = clamp(x + ox, -L / 2 + 0.35, L / 2 - 0.35);
        const pz = clamp(z + oz, -D / 2 + 0.35, D / 2 - 0.35);
        b.at(px, 0, pz, ry);
        cb(px, pz);
        b.pop();
    }

    function placeWallItem(b, L, D, item, wallIndex) {
        const type = item.item_type;
        const pl = item.placement || {};
        const zone = pl.zone || 'auto';
        const ox = Number(pl.offset_x) || 0;
        const oz = Number(pl.offset_z) || 0;
        const qty = Math.max(1, Number(item.quantity) || 1);
        const cond = item.condition || 'baik';

        if (type === 'whiteboard') {
            const x = clamp(ox, -L / 2 + 1.0, L / 2 - 1.0);
            const z = clamp(-D / 2 + 0.03 + oz, -D / 2 + 0.03, D / 2 - 0.4);
            drawWhiteboard(b, L, x, z);
            conditionMarker(b, cond, x, 2.28, z + 0.1);
            return;
        }

        if (type === 'projector_screen') {
            const baseZ = zone === 'back' ? D / 2 - 0.25 : -D / 2 + 0.16;
            const x = clamp((zone === 'auto' ? 0.35 : 0) + ox, -L / 2 + 1.0, L / 2 - 1.0);
            const z = clamp(baseZ + oz, -D / 2 + 0.12, D / 2 - 0.2);
            drawProjectorScreen(b, L, x, z);
            conditionMarker(b, cond, x, 2.55, z + 0.12);
            return;
        }

        if (type === 'ac_unit') {
            const count = Math.min(4, qty);
            const side = zone === 'left' ? -1 : zone === 'right' ? 1 : wallIndex % 2 === 0 ? 1 : -1;
            const wx = side * (L / 2 - 0.18);
            const ry = side > 0 ? -PI / 2 : PI / 2;
            const span = Math.max(0.8, D - 2.0);
            for (let i = 0; i < count; i++) {
                const wz = count === 1 ? oz : -span / 2 + (span * i) / (count - 1) + oz;
                const cz = clamp(wz, -D / 2 + 0.85, D / 2 - 0.85);
                b.at(clamp(wx + ox, -L / 2 + 0.18, L / 2 - 0.18), 0, cz, ry);
                drawAcUnit(b, 0, 2.32, 0);
                conditionMarker(b, cond, 0, 2.72, 0.12);
                b.pop();
            }
            return;
        }

        if (type === 'apar') {
            const count = Math.min(4, qty);
            for (let i = 0; i < count; i++) {
                const side = i % 2 === 0 ? 1 : -1;
                const defX = zone === 'left' ? -L / 2 + 0.38 : zone === 'right' ? L / 2 - 0.38 : side * (L / 2 - 0.42);
                const defZ = zone === 'front' ? -D / 2 + 0.42 : D / 2 - 0.42 - Math.floor(i / 2) * 0.45;
                const px = clamp(defX + ox, -L / 2 + 0.32, L / 2 - 0.32);
                const pz = clamp(defZ + oz, -D / 2 + 0.32, D / 2 - 0.32);
                drawApar(b, px, pz);
                conditionMarker(b, cond, px, 0.78, pz);
            }
        }
    }

    function placeAnchorItem(b, L, D, item, idx) {
        const type = item.item_type;
        const pl = item.placement || {};
        const zone = pl.zone || 'auto';
        const cond = item.condition || 'baik';
        const qty = Math.max(1, Number(item.quantity) || 1);

        if (type === 'teacher_desk') {
            const [zx, zz] = resolveZoneCenter(zone, L, D, -L / 4, -D / 2 + 1.15);
            withPlacement(b, L, D, zx, zz, pl, () => {
                desk(b, 0, 0, Math.min(1.4, Math.max(0.9, L - 1.2)));
                chairFacing(b, 0, -0.45, PI, 'seatBlack');
                conditionMarker(b, cond, 0, 0.96, 0);
            });
            return;
        }

        if (type === 'executive_desk') {
            const [zx, zz] = resolveZoneCenter(zone, L, D, 0, -D / 2 + 1.45);
            withPlacement(b, L, D, zx, zz, pl, () => {
                b.blk(Math.min(2.0, L - 1.4), 0.05, 0.9, 'woodDark', 0, 0.74, 0);
                b.blk(Math.min(1.9, L - 1.5), 0.7, 0.8, 'woodDark', 0, 0.04, 0);
                b.blk(0.5, 0.32, 0.03, 'screenOn', 0.3, 0.99, -0.15);
                chairFacing(b, 0, -0.7, PI, 'seatBlack');
                [-0.5, 0.5].forEach((dx) => chair(b, dx, 0.88, 'seatBlack'));
                conditionMarker(b, cond, 0, 1.38, 0);
            });
            return;
        }

        if (type === 'security_desk') {
            const [zx, zz] = resolveZoneCenter(zone, L, D, L / 2 - 0.65, -0.25);
            withPlacement(b, L, D, zx, zz, pl, () => {
                const len = Math.min(2.5, D - 1.5);
                b.blk(0.72, 0.78, len, 'woodDark', 0, 0, 0);
                b.blk(0.78, 0.05, len + 0.06, 'wood', 0, 0.78, 0);
                b.blk(0.03, 0.32, 0.52, 'screenOn', 0.03, 1.0, -0.45);
                b.blk(0.03, 0.32, 0.52, 'screenOn', 0.03, 1.0, 0.25);
                chairFacing(b, -0.68, -0.15, -PI / 2, 'seatBlack');
                conditionMarker(b, cond, 0, 1.48, 0);
            });
            return;
        }

        if (type === 'stage_podium') {
            const [zx, zz] = resolveZoneCenter(zone, L, D, 0, -D / 2 + 1.3);
            withPlacement(b, L, D, zx, zz, pl, () => {
                const sw = Math.max(2.4, L - 0.9);
                b.blk(sw, 0.48, Math.min(2.3, D * 0.32), 'wood', 0, 0, 0);
                b.blk(Math.max(2.0, sw - 0.5), 2.15, 0.08, 'blue', 0, 0.48, -0.95);
                b.blk(0.66, 1.05, 0.48, 'woodDark', sw / 4, 0.48, 0.1);
                conditionMarker(b, cond, sw / 4, 1.72, 0.1);
            });
            return;
        }

        if (type === 'workbench') {
            const count = Math.min(3, qty);
            const [zx, zz] = resolveZoneCenter(zone, L, D, 0, -D / 2 + 0.65);
            const totalW = Math.max(1.4, L - 1.2);
            const eachW = Math.min(2.6, totalW / count - 0.15);
            for (let i = 0; i < count; i++) {
                const wx = count === 1 ? zx : (-(count - 1) * (eachW + 0.18)) / 2 + i * (eachW + 0.18);
                withPlacement(b, L, D, wx, zz + (idx > 0 ? 0.05 : 0), pl, () => {
                    b.blk(eachW, 0.88, 0.68, 'metal', 0, 0, 0);
                    b.blk(eachW + 0.04, 0.05, 0.72, 'woodDark', 0, 0.88, 0);
                    b.blk(0.14, 0.18, 0.18, 'rail', -eachW / 4, 0.93, -0.1);
                    conditionMarker(b, cond, 0, 1.22, 0);
                });
            }
        }
    }

    function placeStorageItem(b, L, D, item, rng, slotIndex) {
        const type = item.item_type;
        const pl = item.placement || {};
        const zone = pl.zone || 'auto';
        const cond = item.condition || 'baik';
        const qty = Math.max(1, Number(item.quantity) || 1);

        if (type === 'bookshelf') {
            if (qty >= 3 && (zone === 'center' || zone === 'auto') && D >= 5.2) {
                const rows = Math.min(4, qty);
                const spanZ = Math.max(1.4, D - 3.0);
                for (let r = 0; r < rows; r++) {
                    const rz = -D / 2 + 0.65 + (rows === 1 ? 0 : (spanZ * r) / (rows - 1));
                    withPlacement(b, L, D, 0, rz, pl, () => {
                        drawBookshelf(b, 0, 0, Math.max(1.6, Math.min(5.2, L - 1.6)), true, rng);
                        conditionMarker(b, cond, 0, 2.22, 0);
                    });
                }
                return;
            }
            const count = Math.min(4, qty);
            const [zx, zz] = resolveZoneCenter(zone, L, D, L / 2 - 1.15 - slotIndex * 0.25, D / 2 - 0.36);
            const maxW = Math.max(1.1, Math.min(1.6, (L - 2.4) / count));
            for (let i = 0; i < count; i++) {
                const bx = count === 1 ? zx : clamp(zx - ((count - 1) * (maxW + 0.1)) / 2 + i * (maxW + 0.1), -L / 2 + 0.9, L / 2 - 0.9);
                const bz = blocksDoor(bx, zz, D) ? -D / 2 + 0.36 : zz;
                withPlacement(b, L, D, bx, bz, pl, () => {
                    drawBookshelf(b, 0, 0, maxW, true, rng);
                    conditionMarker(b, cond, 0, 2.22, 0);
                });
            }
            return;
        }

        if (type === 'sofa_set') {
            const [zx, zz] = resolveZoneCenter(zone, L, D, -L / 2 + 0.72, 0.55);
            withPlacement(b, L, D, zx, zz, pl, () => {
                b.blk(0.84, 0.44, 1.85, 'sofa', 0, 0, 0);
                b.blk(0.18, 0.48, 1.85, 'sofa', -0.34, 0.26, 0);
                b.blk(0.75, 0.04, 0.8, 'wood', 0.88, 0.4, 0);
                b.blk(0.06, 0.4, 0.06, 'metal', 0.58, 0, -0.32);
                b.blk(0.06, 0.4, 0.06, 'metal', 1.18, 0, 0.32);
                conditionMarker(b, cond, 0, 1.05, 0);
            });
            return;
        }

        const isGlass = type === 'glass_cabinet';
        const isTool = type === 'tool_cabinet';
        const count = Math.min(5, qty);
        const defaultX = isTool ? L / 2 - 0.85 : isGlass ? -L / 2 + 0.8 : -L / 2 + 0.85;
        const defaultZ = zone === 'front' ? -D / 2 + 0.42 : D / 2 - 0.38;
        const stepX = isGlass ? 1.05 : 0.95;

        for (let i = 0; i < count; i++) {
            let cx = zone === 'right' ? L / 2 - 0.7 : zone === 'left' ? -L / 2 + 0.7 : defaultX + i * stepX;
            let cz = defaultZ;
            if (zone === 'left' || zone === 'right') {
                cz = -D / 2 + 0.9 + i * 1.05;
            } else if (cx > L / 2 - 0.65) {
                cx = -L / 2 + 0.85 + ((i * stepX) % Math.max(1.2, L - 1.6));
                cz = -D / 2 + 0.42;
            }
            if (blocksDoor(cx, cz, D)) {
                cx = cx < 0 ? -1.25 : 1.25;
            }
            withPlacement(b, L, D, cx, cz, pl, () => {
                if (isTool) {
                    b.blk(0.8, 1.38, 0.48, 'red', 0, 0, 0);
                    for (let dr = 0; dr < 4; dr++) {
                        b.blk(0.7, 0.04, 0.03, 'chrome', 0, 0.28 + dr * 0.26, 0.25);
                    }
                    conditionMarker(b, cond, 0, 1.58, 0);
                } else if (isGlass) {
                    b.blk(0.95, 1.75, 0.4, 'metal', 0, 0, 0);
                    b.blk(0.84, 1.32, 0.04, 'glass', 0, 0.28, 0.22);
                    conditionMarker(b, cond, 0, 1.98, 0);
                } else {
                    b.blk(0.9, 1.78, 0.4, 'metal', 0, 0, 0);
                    b.blk(0.04, 0.2, 0.03, 'black', 0.14, 0.88, 0.21);
                    conditionMarker(b, cond, 0, 2.0, 0);
                }
            });
        }
    }

    function placeFloorItem(b, L, D, item, rng) {
        const type = item.item_type;
        const pl = item.placement || {};
        const zone = pl.zone || 'auto';
        const cond = item.condition || 'baik';
        const qty = Math.max(1, Number(item.quantity) || 1);

        if (type === 'toilet_stall') {
            const count = Math.min(5, qty);
            const horiz = L < D;
            const span = horiz ? D : L;
            const depth = horiz ? L : D;
            const n = Math.min(count, Math.max(1, Math.floor((span - 0.6) / 1.0)));
            b.at(0, 0, 0, horiz ? PI / 2 : 0);
            for (let i = 0; i < n; i++) {
                const x = -span / 2 + 0.3 + 0.5 + i * 1.0;
                b.blk(0.04, 1.7, 1.5, 'partition', x - 0.5, 0.2, -depth / 2 + 0.8);
                b.blk(0.8, 1.6, 0.04, 'door', x, 0.25, -depth / 2 + 1.55);
                b.cyl(0.17, 0.14, 0.4, 10, 'white', x, 0.2, -depth / 2 + 0.45);
                b.blk(0.4, 0.4, 0.18, 'white', x, 0.5, -depth / 2 + 0.16);
                conditionMarker(b, cond, x, 1.98, -depth / 2 + 1.2);
            }
            b.blk(0.04, 1.7, 1.5, 'partition', -span / 2 + 0.3 + n * 1.0, 0.2, -depth / 2 + 0.8);
            for (let i = 0; i < 2; i++) {
                const x = -span / 2 + 0.7 + i * 0.9;
                b.blk(0.5, 0.12, 0.4, 'white', x, 0.85, depth / 2 - 0.35);
                b.blk(0.6, 0.75, 0.03, 'glass', x, 1.1, depth / 2 - 0.12);
            }
            b.pop();
            return;
        }

        if (type === 'student_desk') {
            const maxCols = Math.max(1, Math.min(6, Math.floor((L - 1.0) / 1.38)));
            const maxRows = Math.max(1, Math.min(6, Math.floor((D - 2.9) / 1.08)));
            const count = Math.min(qty, maxCols * maxRows);
            const sx = (-(maxCols - 1) * 1.38) / 2;
            const zBase = zone === 'front' ? -D / 2 + 1.6 : zone === 'back' ? -D / 2 + 2.6 : -D / 2 + 2.25;
            for (let i = 0; i < count; i++) {
                const r = Math.floor(i / maxCols);
                const c = i % maxCols;
                const x = sx + c * 1.38;
                const z = clamp(zBase + r * 1.08, -D / 2 + 0.9, D / 2 - 0.9);
                withPlacement(b, L, D, x, z, pl, () => {
                    desk(b, 0, 0, 1.0);
                    chair(b, 0, 0.54);
                    if (i === 0) {
                        conditionMarker(b, cond, 0, 0.98, 0);
                    }
                });
            }
            return;
        }

        if (type === 'pc_workstation') {
            const maxCols = Math.max(1, Math.min(8, Math.floor((L - 0.9) / 1.25)));
            const maxRows = Math.max(1, Math.min(4, Math.floor((D - 2.6) / 1.48)));
            const count = Math.min(qty, maxCols * maxRows);
            const sx = (-(maxCols - 1) * 1.25) / 2;
            for (let i = 0; i < count; i++) {
                const r = Math.floor(i / maxCols);
                const c = i % maxCols;
                const x = sx + c * 1.25;
                const z = clamp(-D / 2 + 2.25 + r * 1.48, -D / 2 + 0.9, D / 2 - 0.9);
                withPlacement(b, L, D, x, z, pl, () => {
                    pcTable(b, 0, 0, 1.18, i % 3 !== 0);
                    chair(b, 0, 0.66, 'seatBlack');
                    if (i === 0) {
                        conditionMarker(b, cond, 0, 1.38, -0.05);
                    }
                });
            }
            return;
        }

        if (type === 'office_desk') {
            const maxCols = Math.max(1, Math.min(5, Math.floor((L - 0.9) / 1.95)));
            const maxRows = Math.max(1, Math.min(3, Math.floor((D - 1.5) / 2.25)));
            const count = Math.min(qty, maxCols * maxRows);
            const sx = count < maxCols ? (-(count - 1) * 1.95) / 2 : (-(maxCols - 1) * 1.95) / 2;
            const [zx, zz] = resolveZoneCenter(zone, L, D, 0, count === 1 ? 0 : -D / 2 + 1.25);
            for (let i = 0; i < count; i++) {
                const r = Math.floor(i / maxCols);
                const c = i % maxCols;
                const x = count === 1 ? zx : sx + c * 1.95;
                const z = count === 1 ? zz : clamp(-D / 2 + 1.2 + r * 2.25, -D / 2 + 0.95, D / 2 - 1.0);
                withPlacement(b, L, D, x, z, pl, () => {
                    officeDesk(b, 0, 0);
                    if (i === 0) {
                        conditionMarker(b, cond, 0, 1.38, 0);
                    }
                });
            }
            return;
        }

        if (type === 'server_rack') {
            const maxN = Math.max(1, Math.min(8, Math.floor((L - 0.9) / 0.8)));
            const count = Math.min(qty, maxN);
            const [zx, zz] = resolveZoneCenter(zone, L, D, 0, -D / 2 + 0.72);
            const sx = zx - ((count - 1) * 0.8) / 2;
            for (let i = 0; i < count; i++) {
                withPlacement(b, L, D, sx + i * 0.8, zz, pl, () => {
                    drawServerRack(b, 0, 0);
                    if (i === 0) {
                        conditionMarker(b, cond, 0, 2.2, 0);
                    }
                });
            }
            return;
        }

        if (type === 'lab_bench') {
            const maxCols = Math.max(1, Math.min(3, Math.floor((L - 0.9) / 2.3)));
            const maxRows = Math.max(1, Math.min(2, Math.floor((D - 2.0) / 2.15)));
            const count = Math.min(qty, maxCols * maxRows);
            const sx = (-(maxCols - 1) * 2.3) / 2;
            for (let i = 0; i < count; i++) {
                const r = Math.floor(i / maxCols);
                const c = i % maxCols;
                const x = sx + c * 2.3;
                const z = clamp(-D / 2 + 1.85 + r * 2.15, -D / 2 + 0.95, D / 2 - 1.0);
                withPlacement(b, L, D, x, z, pl, () => {
                    drawLabBench(b, 0, 0);
                    if (i === 0) {
                        conditionMarker(b, cond, 0, 1.32, 0);
                    }
                });
            }
            return;
        }

        if (type === 'moto_lift') {
            const bodies = ['motoRed', 'motoBlue', 'motoBlack', 'motoYellow'];
            const maxCols = Math.max(1, Math.min(4, Math.floor((L - 0.9) / 2.35)));
            const maxRows = Math.max(1, Math.min(2, Math.floor((D - 2.0) / 2.55)));
            const count = Math.min(qty, maxCols * maxRows);
            const sx = (-(maxCols - 1) * 2.35) / 2;
            for (let i = 0; i < count; i++) {
                const r = Math.floor(i / maxCols);
                const c = i % maxCols;
                const x = sx + c * 2.35;
                const z = clamp(-D / 2 + 2.25 + r * 2.45, -D / 2 + 1.1, D / 2 - 1.1);
                withPlacement(b, L, D, x, z, pl, () => {
                    b.blk(1.5, 0.14, 0.6, 'metal', 0, 0, 0);
                    C.motoModel(b, 0, 0.14, 0, PI / 2, bodies[i % 4]);
                    if (i === 0) {
                        conditionMarker(b, cond, 0, 1.35, 0);
                    }
                });
            }
            return;
        }

        if (type === 'medical_bed') {
            const maxN = Math.max(1, Math.min(4, Math.floor((L - 1.0) / 1.32)));
            const count = Math.min(qty, maxN);
            const [zx, zz] = resolveZoneCenter(zone, L, D, -L / 2 + 0.95, -D / 2 + 1.35);
            for (let i = 0; i < count; i++) {
                const x = zone === 'center' ? (-(count - 1) * 1.32) / 2 + i * 1.32 : zx + i * 1.32;
                withPlacement(b, L, D, x, zz, pl, () => {
                    drawMedicalBed(b, 0, 0);
                    if (i === 0) {
                        conditionMarker(b, cond, 0, 0.88, 0);
                    }
                });
            }
            return;
        }

        if (type === 'meeting_table') {
            const [zx, zz] = resolveZoneCenter(zone, L, D, 0, 0.1);
            withPlacement(b, L, D, zx, zz, pl, () => {
                const tw = Math.max(1.8, L - 2.4);
                b.blk(tw, 0.05, 1.28, 'wood', 0, 0.74, 0);
                b.blk(Math.max(1.2, tw - 0.9), 0.7, 0.48, 'woodDark', 0, 0.04, 0);
                const n = Math.max(2, Math.floor((tw - 0.4) / 0.8));
                for (let i = 0; i < n; i++) {
                    const cx = (-(n - 1) * 0.8) / 2 + i * 0.8;
                    chairFacing(b, cx, -0.92, PI, 'seatBlack');
                    chair(b, cx, 0.92, 'seatBlack');
                }
                conditionMarker(b, cond, 0, 1.05, 0);
            });
            return;
        }

        if (type === 'reading_table') {
            const count = Math.min(3, qty);
            const [zx, zz] = resolveZoneCenter(zone, L, D, 0, D / 2 - 1.55);
            for (let i = 0; i < count; i++) {
                const x = count === 1 ? zx : (-(count - 1) * 2.5) / 2 + i * 2.5;
                withPlacement(b, L, D, x, zz, pl, () => {
                    b.blk(1.75, 0.05, 0.88, 'wood', 0, 0.74, 0);
                    b.blk(1.65, 0.7, 0.04, 'woodDark', 0, 0.04, 0);
                    [-0.55, 0.55].forEach((dx) => {
                        chair(b, dx, 0.72, 'seatGreen');
                        chairFacing(b, dx, -0.72, PI, 'seatGreen');
                    });
                    if (i === 0) {
                        conditionMarker(b, cond, 0, 1.05, 0);
                    }
                });
            }
            return;
        }

        if (type === 'audience_chair') {
            const maxCols = Math.max(2, Math.min(10, Math.floor((L - 1.4) / 0.56)));
            const maxRows = Math.max(1, Math.min(6, Math.floor((D - 3.6) / 0.82)));
            const count = Math.min(qty, maxCols * maxRows);
            const sx = (-(maxCols - 1) * 0.56) / 2;
            for (let i = 0; i < count; i++) {
                const r = Math.floor(i / maxCols);
                const c = i % maxCols;
                const x = sx + c * 0.56;
                const z = clamp(-D / 2 + 2.95 + r * 0.82, -D / 2 + 1.0, D / 2 - 0.8);
                withPlacement(b, L, D, x, z, pl, () => {
                    chair(b, 0, 0, 'seatRed');
                    if (i === 0) {
                        conditionMarker(b, cond, 0, 1.15, 0);
                    }
                });
            }
            return;
        }

        if (type === 'water_tank') {
            const count = Math.min(4, qty);
            const [zx, zz] = resolveZoneCenter(zone, L, D, 0, 0);
            for (let i = 0; i < count; i++) {
                const tx = clamp(zx + (i - (count - 1) / 2) * 1.35, -L / 2 + 0.7, L / 2 - 0.7);
                const tz = clamp(zz, -D / 2 + 0.7, D / 2 - 0.7);
                withPlacement(b, L, D, tx, tz, pl, () => {
                    b.cyl(0.55, 0.55, 1.2, 16, i % 2 === 0 ? 'torenOrange' : 'torenBlue', 0, 0.6, 0);
                    b.cyl(0.32, 0.55, 0.22, 16, i % 2 === 0 ? 'torenOrange' : 'torenBlue', 0, 1.31, 0);
                    b.cyl(0.24, 0.26, 0.12, 12, 'black', 0, 1.48, 0);
                    conditionMarker(b, cond, 0, 1.72, 0);
                });
            }
            return;
        }

        // custom_box / sarana umum lainnya
        const count = Math.min(6, qty);
        const [zx, zz] = resolveZoneCenter(zone, L, D, (rng() - 0.5) * 1.4, 0);
        for (let i = 0; i < count; i++) {
            const bx = clamp(zx + (i % 3) * 0.75 - (Math.min(count, 3) - 1) * 0.375, -L / 2 + 0.5, L / 2 - 0.5);
            const bz = clamp(zz + Math.floor(i / 3) * 0.72, -D / 2 + 0.5, D / 2 - 0.5);
            withPlacement(b, L, D, bx, bz, pl, () => {
                b.blk(0.6, 0.55, 0.55, 'cardboard', 0, 0, 0);
                b.blk(0.56, 0.04, 0.08, 'yellow', 0, 0.55, 0);
                if (i === 0) {
                    conditionMarker(b, cond, 0, 0.82, 0);
                }
            });
        }
    }

    function furnishFromItems(b, room, L, D, items) {
        const rng = C.rngOf(((room.id || 1) * 977) + 31);
        const activeItems = items.filter((it) => it && it.render_in_3d !== false && (Number(it.quantity) || 0) > 0);
        const wallTypes = { whiteboard: 1, projector_screen: 1, ac_unit: 1, apar: 1 };
        const anchorTypes = { teacher_desk: 1, executive_desk: 1, security_desk: 1, stage_podium: 1, workbench: 1 };
        const storageTypes = { bookshelf: 1, filing_cabinet: 1, glass_cabinet: 1, tool_cabinet: 1, sofa_set: 1 };

        let wallIdx = 0;
        let anchorIdx = 0;
        let storageIdx = 0;

        activeItems.forEach((item) => {
            const t = item.item_type;
            if (wallTypes[t]) {
                placeWallItem(b, L, D, item, wallIdx++);
            } else if (anchorTypes[t]) {
                placeAnchorItem(b, L, D, item, anchorIdx++);
            } else if (storageTypes[t]) {
                placeStorageItem(b, L, D, item, rng, storageIdx++);
            } else {
                placeFloorItem(b, L, D, item, rng);
            }
        });
    }

    /* ------------------------------------------- Legacy fallback (no array) */
    function furnishLegacy(b, room, L, D) {
        const name = (room.name || '').toLowerCase();
        const cat = room.category;
        const rng = C.rngOf(((room.id || 1) * 977) + 17);
        if (cat === 'fasilitas') {
            placeFloorItem(b, L, D, { item_type: 'toilet_stall', quantity: 4, placement: { zone: 'center' } }, rng);
        } else if (cat === 'aula') {
            placeAnchorItem(b, L, D, { item_type: 'stage_podium', quantity: 1, placement: { zone: 'front' } }, 0);
            placeFloorItem(b, L, D, { item_type: 'audience_chair', quantity: 40, placement: { zone: 'center' } }, rng);
        } else if (name.includes('server')) {
            placeFloorItem(b, L, D, { item_type: 'server_rack', quantity: 5, placement: { zone: 'front' } }, rng);
        } else if (name.includes('ipa')) {
            placeFloorItem(b, L, D, { item_type: 'lab_bench', quantity: 6, placement: { zone: 'center' } }, rng);
            placeStorageItem(b, L, D, { item_type: 'glass_cabinet', quantity: 4, placement: { zone: 'back' } }, rng, 0);
        } else if (name.includes('labkom') || name.includes('workshop') || (name.includes('rps') && name.includes('rpl'))) {
            placeWallItem(b, L, D, { item_type: 'whiteboard', quantity: 1, placement: { zone: 'front' } }, 0);
            placeAnchorItem(b, L, D, { item_type: 'teacher_desk', quantity: 1, placement: { zone: 'front' } }, 0);
            placeFloorItem(b, L, D, { item_type: 'pc_workstation', quantity: 24, placement: { zone: 'center' } }, rng);
        } else if (cat === 'praktik') {
            placeFloorItem(b, L, D, { item_type: 'moto_lift', quantity: 6, placement: { zone: 'center' } }, rng);
            placeAnchorItem(b, L, D, { item_type: 'workbench', quantity: 1, placement: { zone: 'front' } }, 0);
        } else if (name.includes('perpustakaan')) {
            placeStorageItem(b, L, D, { item_type: 'bookshelf', quantity: 4, placement: { zone: 'center' } }, rng, 0);
            placeFloorItem(b, L, D, { item_type: 'reading_table', quantity: 2, placement: { zone: 'back' } }, rng);
        } else if (name.includes('rapat') || name.includes('osis')) {
            placeFloorItem(b, L, D, { item_type: 'meeting_table', quantity: 1, placement: { zone: 'center' } }, rng);
        } else if (name.includes('management')) {
            placeAnchorItem(b, L, D, { item_type: 'executive_desk', quantity: 1, placement: { zone: 'front' } }, 0);
            placeStorageItem(b, L, D, { item_type: 'sofa_set', quantity: 1, placement: { zone: 'left' } }, rng, 0);
        } else if (name.includes('satpam') || name.includes('piket')) {
            placeAnchorItem(b, L, D, { item_type: 'security_desk', quantity: 1, placement: { zone: 'right' } }, 0);
            placeStorageItem(b, L, D, { item_type: 'sofa_set', quantity: 1, placement: { zone: 'left' } }, rng, 0);
        } else if (name.includes('uks')) {
            placeFloorItem(b, L, D, { item_type: 'medical_bed', quantity: 3, placement: { zone: 'front' } }, rng);
            placeStorageItem(b, L, D, { item_type: 'glass_cabinet', quantity: 1, placement: { zone: 'back' } }, rng, 0);
        } else if (name.includes('bp') || name.includes('konseling')) {
            placeFloorItem(b, L, D, { item_type: 'office_desk', quantity: 1, placement: { zone: 'front' } }, rng);
            placeStorageItem(b, L, D, { item_type: 'sofa_set', quantity: 1, placement: { zone: 'left' } }, rng, 0);
        } else if (cat === 'kelas') {
            placeWallItem(b, L, D, { item_type: 'whiteboard', quantity: 1, placement: { zone: 'front' } }, 0);
            placeAnchorItem(b, L, D, { item_type: 'teacher_desk', quantity: 1, placement: { zone: 'front' } }, 0);
            placeFloorItem(b, L, D, { item_type: 'student_desk', quantity: 30, placement: { zone: 'center' } }, rng);
        } else {
            placeFloorItem(b, L, D, { item_type: 'office_desk', quantity: 6, placement: { zone: 'center' } }, rng);
        }
    }

    /* --------------------------------------------------------------- Shell */
    function roomShell(b, L, D, room) {
        const wallH = FH - 0.55;
        const isWorkshop = room && room.floor === 1 && room.category === 'praktik'
            && `${room.code || ''} ${room.name || ''} ${room.department || ''}`.toUpperCase().match(/TBSM|TSM/);
        const wallMat = isWorkshop ? 'workshopWall' : 'partition';
        b.blk(L, 0.04, D, 'floorTile', 0, -0.02, 0);
        // Sisi kiri (-x lokal)
        b.blk(0.1, wallH, D, wallMat, -(L / 2 - 0.05), 0, 0);
        // Sisi kanan (+x lokal) — untuk R.06 RPS TBSM sejajarkan bukaan pintu gerbang servis motor ke Jalan Argasari
        if (room && room.code === 'R.06') {
            const doorZ = 1.15;
            const doorW = 1.75;
            const doorH = 2.48;
            const zMin = -D / 2;
            const zMax = D / 2;
            const leftSeg = (doorZ - doorW / 2) - zMin;
            const rightSeg = zMax - (doorZ + doorW / 2);
            if (leftSeg > 0.1) {
                b.blk(0.1, wallH, leftSeg, wallMat, L / 2 - 0.05, 0, zMin + leftSeg / 2);
            }
            if (rightSeg > 0.1) {
                b.blk(0.1, wallH, rightSeg, wallMat, L / 2 - 0.05, 0, zMax - rightSeg / 2);
            }
            if (wallH > doorH) {
                b.blk(0.1, wallH - doorH, doorW, wallMat, L / 2 - 0.05, doorH, doorZ);
            }
            // Kusen & garis pintu servis motor sisi dalam
            b.blk(0.14, doorH, 0.08, 'frame', L / 2 - 0.05, 0, doorZ - doorW / 2);
            b.blk(0.14, doorH, 0.08, 'frame', L / 2 - 0.05, 0, doorZ + doorW / 2);
            b.blk(0.14, 0.08, doorW + 0.16, 'frame', L / 2 - 0.05, doorH, doorZ);
        } else {
            b.blk(0.1, wallH, D, wallMat, L / 2 - 0.05, 0, 0);
        }
        // Pilar sudut & lis bawah merah pada interior bengkel motor TBSM/TSM
        if (isWorkshop) {
            [-1, 1].forEach((sx) => {
                [-1, 1].forEach((sz) => {
                    b.blk(0.24, wallH, 0.24, 'workshopRed', sx * (L / 2 - 0.12), 0, sz * (D / 2 - 0.12));
                });
            });
            b.blk(0.12, 0.18, D, 'workshopRed', -(L / 2 - 0.06), 0, 0);
            b.blk(L, 0.18, 0.12, 'workshopRed', 0, 0, -(D / 2 - 0.06));
        }
        const doorX = room && room.code === 'R.03' ? 3.65 : 0;
        const leftDoorSeg = (doorX - 0.65) - (-L / 2);
        const rightDoorSeg = (L / 2) - (doorX + 0.65);
        if (leftDoorSeg > 0.05) {
            b.blk(leftDoorSeg, wallH, 0.1, wallMat, -L / 2 + leftDoorSeg / 2, 0, D / 2 - 0.05);
        }
        if (rightDoorSeg > 0.05) {
            b.blk(rightDoorSeg, wallH, 0.1, wallMat, doorX + 0.65 + rightDoorSeg / 2, 0, D / 2 - 0.05);
        }
        b.blk(1.3, wallH - 2.1, 0.1, wallMat, doorX, 2.1, D / 2 - 0.05);
        const n = Math.max(2, Math.round(L / 2.8));
        for (let i = 0; i < n; i++) {
            const x = -L / 2 + ((i + 0.5) * L) / n;
            b.blk(0.9, 0.05, 0.25, 'lamp', x, FH - 0.6, -D / 4);
            if (D > 6) {
                b.blk(0.9, 0.05, 0.25, 'lamp', x, FH - 0.6, D / 4);
            }
        }
    }

    function buildRoomInterior(b, room) {
        const g = room.geometry;
        const spec = C.WINGS[room.building_code];
        if (!g || !spec) {
            return;
        }
        const L = spec.horizontal ? g.d : g.w;
        const D = spec.horizontal ? g.w : g.d;
        b.at(g.x, (room.floor - 1) * FH + 0.12, g.z, spec.theta);
        roomShell(b, L, D, room);
        if (Array.isArray(room.facility_items)) {
            furnishFromItems(b, room, L, D, room.facility_items);
        } else {
            furnishLegacy(b, room, L, D);
        }
        b.pop();
    }

    C.buildInteriors = function (ib, rooms) {
        rooms.forEach((room) => {
            const b = ib[room.floor];
            if (b) {
                buildRoomInterior(b, room);
            }
        });
    };

    /** Render ulang seluruh interior pada satu lantai secara langsung tanpa reload halaman. */
    C.rebuildFloorInterior = function (built, floor, rooms) {
        const grp = built && built.interiorGroups && built.interiorGroups[floor];
        if (!grp) {
            return;
        }
        while (grp.children.length > 0) {
            const child = grp.children.pop();
            if (child.geometry && typeof child.geometry.dispose === 'function') {
                child.geometry.dispose();
            }
        }
        const batch = new C.Batch(null);
        rooms.forEach((room) => {
            if (Number(room.floor) === Number(floor)) {
                buildRoomInterior(batch, room);
            }
        });
        batch.flush(grp, { cast: false, receive: true });
    };
})();
