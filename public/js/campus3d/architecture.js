/**
 * Campus3D architecture: fasad sayap gedung, atap limasan genteng, tangga,
 * gerbang, pagar motif, taman, jalan, pepohonan, dan kendaraan.
 * Posisi ruang (pintu, jendela, kolom, papan nama) diturunkan dari data ruang di database Laravel.
 */
(function () {
    'use strict';

    const C = window.Campus3D;
    const FH = C.FH;
    const V3 = THREE.Vector3;
    const M4 = THREE.Matrix4;
    const PI = Math.PI;

    /* --------------------------------------------------------- Wing layouts */
    // theta: rotasi frame lokal sehingga +z lokal = arah ke halaman tengah (sisi koridor).
    const WINGS = {
        'BLD-NORTH': { key: 'north', theta: 0, cx: 0, cz: -16.85, len: 52.8, depth: 9.3, bal: 1.2, floors: 2 },
        'BLD-WEST': { key: 'west', theta: PI / 2, cx: -22.2, cz: 4.5, len: 25, depth: 8.4, bal: 1.2, floors: 3 },
        'BLD-EAST': { key: 'east', theta: -PI / 2, cx: 22.2, cz: 4.5, len: 25, depth: 8.4, bal: 1.2, floors: 3 },
        'BLD-FRONT-W': { key: 'frontW', theta: PI, cx: -10.5, cz: 14.2, len: 9.8, depth: 5.6, bal: 0, floors: 1, flat: true },
        'BLD-FRONT-E': { key: 'frontE', theta: PI, cx: 10.2, cz: 14.2, len: 10.4, depth: 5.6, bal: 1.2, floors: 2, flat: true },
    };
    Object.keys(WINGS).forEach((code) => {
        const s = WINGS[code];
        const sn = Math.sin(s.theta);
        const cs = Math.cos(s.theta);
        s.code = code;
        s.frame = new M4().makeRotationY(s.theta).setPosition(s.cx, 0, s.cz);
        s.toLocal = (wx, wz) => ({
            x: (wx - s.cx) * cs - (wz - s.cz) * sn,
            z: (wx - s.cx) * sn + (wz - s.cz) * cs,
        });
        s.horizontal = Math.abs(sn) > 0.5;
    });
    C.WINGS = WINGS;

    /* ------------------------------------------------------------ Primitives */
    /** Pagar balkon: panel hitam bermotif diagonal di antara kolom (maks 4.2 m per panel). */
    function railPanels(b, xs, y, z) {
        const s = xs.slice().sort((a, c) => a - c);
        for (let i = 0; i < s.length - 1; i++) {
            const full = s[i + 1] - s[i] - 0.34;
            if (full < 0.5) {
                continue;
            }
            const n = Math.max(1, Math.ceil(full / 4.2));
            const w = full / n;
            for (let k = 0; k < n; k++) {
                const cx = s[i] + 0.17 + w * (k + 0.5);
                b.blk(w, 0.95, 0.04, 'railPanel', cx, y + 0.05, z);
            }
            b.blk(full, 0.05, 0.08, 'rail', (s[i] + s[i + 1]) / 2, y + 1.0, z);
        }
    }

    /** Jendela berbingkai hitam tebal dengan kisi (cols x rows) menghadap +z lokal. */
    function windowAt(b, x, y, z, ry, w, h, hood, cols, rows) {
        const nc = cols || (w > 1.6 ? 2 : 1);
        const nr = rows || 2;
        b.at(x, y, z, ry);
        b.blk(w + 0.28, h + 0.28, 0.1, 'frame', 0, -0.14, 0);
        b.blk(w, h, 0.16, 'glass', 0, 0, 0);
        for (let i = 1; i < nc; i++) {
            b.blk(0.05, h, 0.2, 'frame', -w / 2 + (w * i) / nc, 0, 0);
        }
        for (let j = 1; j < nr; j++) {
            b.blk(w, 0.05, 0.2, 'frame', 0, (h * j) / nr, 0);
        }
        b.blk(w + 0.34, 0.06, 0.26, 'white', 0, -0.2, 0.06);
        if (hood) {
            b.blk(w + 0.5, 0.07, 0.5, 'white', 0, h + 0.2, 0.2);
        }
        b.pop();
    }

    /** Pintu: 'single' hitam (lantai dasar), 'double' hitam dua daun, 'glass' kaca berkisi, 'flat' pintu kaca bangunan depan. */
    function doorAt(b, x, y0, z, style) {
        if (style === 'double') {
            b.blk(2.0, 2.4, 0.1, 'frame', x, y0, z);
            [-0.47, 0.47].forEach((dx) => {
                b.blk(0.92, 2.28, 0.14, 'black', x + dx, y0, z + 0.01);
                b.blk(0.3, 1.1, 0.16, 'glass', x + dx, y0 + 0.9, z + 0.01);
            });
        } else if (style === 'glass') {
            windowAt(b, x, y0, z, 0, 1.8, 2.25, false, 2, 5);
        } else if (style === 'flat') {
            windowAt(b, x, y0, z, 0, 0.95, 2.3, false, 1, 6);
            b.blk(0.05, 0.22, 0.2, 'yellow', x - 0.34, y0 + 1.05, z + 0.02);
        } else {
            b.blk(1.1, 2.3, 0.1, 'frame', x, y0, z);
            b.blk(0.92, 2.18, 0.14, 'black', x, y0, z + 0.01);
            b.blk(0.3, 1.4, 0.16, 'glass', x, y0 + 0.6, z + 0.01);
            b.blk(0.05, 0.2, 0.18, 'metal', x + 0.33, y0 + 1.0, z + 0.01);
        }
    }

    function boundaries(lr, len) {
        const ends = [-len / 2 + 0.17, len / 2 - 0.17];
        if (!lr.length) {
            const out = [];
            for (let x = ends[0]; x <= ends[1] + 0.01; x += 4.4) {
                out.push(x);
            }
            return out;
        }
        const raw = [];
        lr.forEach((q) => raw.push(q.lx - q.L / 2, q.lx + q.L / 2));
        raw.sort((a, b) => a - b);
        const inner = [];
        raw.forEach((x) => {
            if (Math.abs(x) < len / 2 - 0.9 && (!inner.length || x - inner[inner.length - 1] > 0.9)) {
                inner.push(x);
            }
        });
        return ends.concat(inner);
    }

    function localRooms(spec, rooms) {
        return rooms.map((room) => {
            const g = room.geometry;
            const p = spec.toLocal(g.x, g.z);
            return {
                room,
                lx: p.x,
                lz: p.z,
                L: spec.horizontal ? g.d : g.w,
                D: spec.horizontal ? g.w : g.d,
            };
        });
    }

    function addToFloor(out, f, mesh, spec) {
        mesh.applyMatrix4(spec.frame);
        out.floorGroups[f].add(mesh);
    }

    /** Lantai 1 Gedung Depan Timur (Pos Satpam/Piket R.04 & OSIS R.05) di bawah Ruang BP/BK (R.20). */
    function frontEastGroundShell(b, spec, lr, out) {
        const { len, depth, bal } = spec;
        const hl = len / 2;
        const hd = depth / 2;
        const coreH = FH - 0.4;

        // Teras beton lantai dasar di bawah kolom penyangga gedung BP/BK
        const porchD = depth + bal + 0.15;
        const porchCz = (bal + 0.15) / 2;
        b.blk(len + 0.2, 0.16, porchD, 'concrete', 0, 0, porchCz);

        // Balok slab lantai 2 (penyangga Ruang BP/BK)
        b.blk(len + 0.46, 0.4, depth + 0.46, 'blue', 0, FH - 0.4, 0);

        // Kolom struktural biru penyangga lantai 2 & teras terbuka Pos Satpam
        [-hl + 0.17, 0, hl - 0.17].forEach((x) => b.blk(0.34, FH, 0.34, 'blue', x, 0, hd + bal - 0.17));
        b.blk(0.38, FH, 0.38, 'blue', hl - 0.17, 0, -hd + 0.17);
        b.blk(0.38, FH, 0.38, 'blue', -hl + 0.17, 0, -hd + 0.17);
        b.blk(0.38, FH, 0.38, 'blue', -hl + 0.17, 0, hd - 0.17);

        // Inti ruang tertutup di bawah BK (local x: -5.0..+3.8, local z: -2.8..+2.6)
        // Menyisakan teras terbuka 1.4 m di sisi gerbang (+x lokal) dan 1.4 m di sisi halaman (+z lokal)
        const coreW = 8.8;
        const coreCx = -0.6;
        const wallT = 0.24;

        // Dinding belakang (sisi jalan / menghadap pagar depan)
        b.blk(coreW, coreH, wallT, 'wall', coreCx, 0, -hd + wallT / 2);
        b.blk(coreW, 0.28, wallT + 0.06, 'blueDark', coreCx, 0, -hd + wallT / 2);
        b.blk(0.36, coreH, 0.14, 'blue', 0, 0, -hd - 0.04);
        [-2.5, 1.8].forEach((wx) => windowAt(b, wx, 1.9, -hd, PI, 1.5, 0.55, false, 3, 1));

        // Dinding timur (sisi tangga luar BK)
        b.blk(wallT, coreH, 5.4, 'wall', -5.0 + wallT / 2, 0, -0.1);
        b.blk(wallT + 0.06, 0.28, 5.4, 'blueDark', -5.0 + wallT / 2, 0, -0.1);

        // Dinding barat Pos Satpam (local x = +3.8, menghadap langsung ke akses gerbang utama)
        const gateX = 3.8;
        b.blk(wallT, coreH, 5.4, 'wall', gateX - wallT / 2, 0, -0.1);
        b.blk(wallT + 0.06, 0.28, 5.4, 'blueDark', gateX - wallT / 2, 0, -0.1);
        b.blk(0.28, coreH, 0.28, 'blue', gateX - 0.08, 0, 2.48);
        b.blk(0.28, coreH, 0.28, 'blue', gateX - 0.08, 0, -2.66);

        // Pintu masuk & jendela loket Pos Satpam menghadap gerbang (+x lokal -> -X dunia)
        b.at(gateX, 0.16, 1.15, PI / 2);
        doorAt(b, 0, 0, 0, 'single');
        b.pop();
        windowAt(b, gateX, 1.05, -0.85, PI / 2, 1.7, 1.05, false, 3, 2);
        b.blk(0.28, 0.08, 1.85, 'blue', gateX + 0.14, 0.96, -0.85);
        for (let v = 0; v < 5; v++) {
            b.blk(0.1, 0.16, 0.16, 'black', gateX + 0.02, 2.66, -2.0 + v * 0.95);
        }

        // Papan nama Pos Satpam di bawah BK (menghadap ke arah gerbang)
        const satpamSign = C.signMesh(
            {
                w: 512,
                h: 96,
                bg: '#0d2638',
                border: '#f6dc2a',
                bw: 6,
                lines: [
                    { t: 'POS SATPAM & PIKET', s: 34, c: '#f6dc2a' },
                    { t: 'LANTAI 1 • BAWAH GEDUNG BP/BK', s: 20, c: '#e6f5fa' },
                ],
            },
            2.4,
            0.45,
        );
        satpamSign.position.set(gateX + 0.05, 2.52, -0.05);
        satpamSign.rotation.y = PI / 2;
        addToFloor(out, 1, satpamSign, spec);

        // Dinding sisi halaman (local z = +2.6) dengan ceruk pintu masuk tengah & deret ventilasi atas
        const frontZ = 2.6;
        b.blk(3.8, coreH, wallT, 'wall', -3.1, 0, frontZ - wallT / 2);
        b.blk(3.4, coreH, wallT, 'wall', 2.1, 0, frontZ - wallT / 2);
        b.blk(1.6, coreH - 2.48, wallT, 'wall', -0.4, 2.48, frontZ - wallT / 2);
        b.blk(3.8, 0.28, wallT + 0.06, 'blueDark', -3.1, 0, frontZ - wallT / 2);
        b.blk(3.4, 0.28, wallT + 0.06, 'blueDark', 2.1, 0, frontZ - wallT / 2);

        // Ceruk pintu masuk tengah (vestibule Pos Satpam / Piket & OSIS)
        b.blk(1.7, 2.34, 0.12, 'wallDark', -0.4, 0.16, 1.72);
        b.blk(0.14, 2.34, 0.85, 'wallDark', -1.2, 0.16, 2.12);
        b.blk(0.14, 2.34, 0.85, 'wallDark', 0.4, 0.16, 2.12);
        doorAt(b, -0.4, 0.16, 1.78, 'single');

        // Deret ventilasi kotak kecil di bagian atas dinding lantai 1 (sesuai referensi Revit)
        for (let v = 0; v < 10; v++) {
            b.blk(0.16, 0.16, 0.1, 'black', -4.55 + v * 0.86, 2.7, frontZ + 0.02);
        }

        // Papan nama ruang R.04 & R.05 di fasad halaman lantai 1
        lr.forEach((q) => {
            const plate = C.roomPlate(q.room);
            plate.position.set(q.lx, 2.25, frontZ + 0.06);
            plate.castShadow = false;
            addToFloor(out, 1, plate, spec);
            out.plates[q.room.id] = plate;
        });
    }

    /** Cek apakah ruang merupakan bengkel otomotif/motor (TBSM/TSM) bertema merah-putih. */
    function isMotorcycleWorkshop(room) {
        if (!room || room.floor !== 1 || room.category !== 'praktik') {
            return false;
        }
        const text = `${room.code || ''} ${room.name || ''} ${room.department || ''}`.toUpperCase();
        return text.includes('TBSM') || text.includes('TSM');
    }

    /** Lapisi dinding putih & tiang/plinth/balok merah khusus ruang bengkel (R.06 & R.11). */
    function paintWorkshopBay(b, spec, q, xs) {
        const { len, depth, bal } = spec;
        const hl = len / 2;
        const hd = depth / 2;
        const leftCandidates = xs.filter((vx) => vx <= q.lx - q.L / 2 + 0.5);
        const rightCandidates = xs.filter((vx) => vx >= q.lx + q.L / 2 - 0.5);
        const colL = leftCandidates.length ? leftCandidates[leftCandidates.length - 1] : -hl + 0.17;
        const colR = rightCandidates.length ? rightCandidates[0] : hl - 0.17;
        const touchesSouthEast = spec.key === 'east' && colR > hl - 0.5;
        const x0 = colL < -hl + 0.5 ? -hl : colL;
        const x1 = colR > hl - 0.5 ? hl : colR;
        const w = x1 - x0;
        const cx = (x0 + x1) / 2;

        // Dinding putih bersih (tipis di depan permukaan wall agar tidak Z-fighting, tetap di belakang kusen jendela/pintu)
        b.blk(w, FH - 0.9, 0.025, 'workshopWall', cx, 0.5, hd + 0.012);
        b.blk(w, FH - 0.9, 0.025, 'workshopWall', cx, 0.5, -hd - 0.012);

        // Tiang kolom merah (koridor halaman & pilaster sisi luar)
        [colL, colR].forEach((px) => {
            if (bal > 0) {
                b.blk(0.38, FH, 0.38, 'workshopRed', px, 0, hd + bal - 0.17);
            }
            b.blk(0.4, FH - 0.4, 0.2, 'workshopRed', px, 0, -hd - 0.045);
        });

        // Plinth bawah merah (memotong bukaan pintu rolling halaman agar pintu tetap rata lantai)
        const gw = Math.min(q.L - 1.6, 5.6);
        const doorL = q.lx - gw / 2 - 0.14;
        const doorR = q.lx + gw / 2 + 0.14;
        if (doorL > x0 + 0.1) {
            b.blk(doorL - x0, 0.5, 0.04, 'workshopRed', (x0 + doorL) / 2, 0, hd + 0.16);
        }
        if (x1 > doorR + 0.1) {
            b.blk(x1 - doorR, 0.5, 0.04, 'workshopRed', (doorR + x1) / 2, 0, hd + 0.16);
        }
        b.blk(w + 0.2, 0.5, 0.04, 'workshopRed', cx, 0, -hd - 0.16);

        // Balok/sabuk atas Lantai 1 merah pada area bengkel
        b.blk(w + 0.28, 0.4, 0.04, 'workshopRed', cx, FH - 0.4, hd + 0.235);
        b.blk(w + 0.28, 0.4, 0.04, 'workshopRed', cx, FH - 0.4, -hd - 0.235);

        // Khusus fasad selatan RPS TBSM (R.06, menghadap Jalan Argasari): dinding putih, tiang sudut & pilaster tengah merah, plinth merah
        if (touchesSouthEast) {
            b.blk(0.025, FH - 0.9, depth, 'workshopWall', hl + 0.012, 0.5, 0);
            [-1, 1].forEach((sz) => b.blk(0.54, FH, 0.54, 'workshopRed', hl, 0, sz * hd));
            b.blk(0.2, FH - 0.4, 0.42, 'workshopRed', hl + 0.045, 0, 0);

            // Plinth merah selatan terbelah rapi di bukaan pintu gerbang servis motor (local z = 0.375 .. 2.325)
            const sDoorMin = 0.375;
            const sDoorMax = 2.325;
            const segEast = sDoorMin - (-hd - 0.15);
            const segWest = (hd + 0.15) - sDoorMax;
            b.blk(0.04, 0.5, segEast, 'workshopRed', hl + 0.16, 0, -hd - 0.15 + segEast / 2);
            b.blk(0.04, 0.5, segWest, 'workshopRed', hl + 0.16, 0, sDoorMax + segWest / 2);

            // Balok merah atas lantai 1 di sisi ujung selatan
            b.blk(0.04, 0.4, depth + 0.5, 'workshopRed', hl + 0.235, FH - 0.4, 0);
        }
    }

    /** Papan mural Visi & Misi SMKS NU Tasikmalaya untuk dinding samping UKS menghadap gerbang utama. */
    function visionMuralMesh(wm, hm) {
        const c = document.createElement('canvas');
        c.width = 1024;
        c.height = 464;
        const g = c.getContext('2d');

        // Latar biru tua-teal elegan senada dengan identitas sekolah & NU
        const bg = g.createLinearGradient(0, 0, 1024, 464);
        bg.addColorStop(0, '#0a2238');
        bg.addColorStop(0.55, '#0d3147');
        bg.addColorStop(1, '#0b3a36');
        g.fillStyle = bg;
        g.fillRect(0, 0, 1024, 464);

        // Strip hijau NU di sisi atas & bawah
        g.fillStyle = '#16923a';
        g.fillRect(0, 0, 1024, 14);
        g.fillRect(0, 450, 1024, 14);

        // Bingkai emas tipis di bagian dalam
        g.strokeStyle = '#f6dc2a';
        g.lineWidth = 5;
        g.strokeRect(20, 26, 984, 412);
        g.strokeStyle = 'rgba(255, 255, 255, 0.22)';
        g.lineWidth = 2;
        g.strokeRect(30, 36, 964, 392);

        // Ornamen tanda kutip besar transparan
        g.fillStyle = 'rgba(246, 220, 42, 0.14)';
        g.font = 'bold 170px Georgia, serif';
        g.textAlign = 'left';
        g.textBaseline = 'top';
        g.fillText('“', 44, 24);
        g.textAlign = 'right';
        g.textBaseline = 'bottom';
        g.fillText('”', 980, 444);

        // Logo NU + judul VISI & MISI
        if (C.drawLogo) {
            C.drawLogo(g, 255, 86, 36);
        }
        g.textAlign = 'left';
        g.textBaseline = 'middle';
        g.fillStyle = '#f6dc2a';
        g.font = 'bold 34px Arial, sans-serif';
        g.fillText('VISI & MISI', 308, 72);
        g.fillStyle = '#e6f5fa';
        g.font = 'bold 24px Arial, sans-serif';
        g.fillText('SMKS NU KOTA TASIKMALAYA', 308, 106);

        // Garis pemisah emas
        g.fillStyle = '#f6dc2a';
        g.fillRect(120, 142, 784, 3);

        // Fungsi bantu gambar baris teks berwarna campuran agar rata tengah rapi
        const drawRichLine = (segments, y, fontSize) => {
            const totalW = segments.reduce((sum, seg) => {
                g.font = `${seg.w || 'bold'} ${fontSize}px Arial, sans-serif`;
                return sum + g.measureText(seg.t).width;
            }, 0);
            let curX = (1024 - totalW) / 2;
            g.textAlign = 'left';
            g.textBaseline = 'middle';
            segments.forEach((seg) => {
                g.fillStyle = seg.c;
                g.font = `${seg.w || 'bold'} ${fontSize}px Arial, sans-serif`;
                g.fillText(seg.t, curX, y);
                curX += g.measureText(seg.t).width;
            });
        };

        drawRichLine([
            { t: '“Menjadi pusat pendidikan yang', c: '#ffffff', w: '600' },
        ], 216, 38);
        drawRichLine([
            { t: 'menghasilkan lulusan ', c: '#ffffff', w: '600' },
            { t: 'BAIK', c: '#f6dc2a', w: 'bold' },
        ], 270, 40);
        drawRichLine([
            { t: 'dan menjadi solusi teknologi di', c: '#ffffff', w: '600' },
        ], 324, 38);
        drawRichLine([
            { t: 'Kota Tasikmalaya pada Tahun ', c: '#ffffff', w: '600' },
            { t: '2028”', c: '#f6dc2a', w: 'bold' },
        ], 378, 40);

        const tex = new THREE.CanvasTexture(c);
        tex.encoding = THREE.sRGBEncoding;
        tex.anisotropy = C.maxAniso || 4;
        const mat = new THREE.MeshStandardMaterial({ map: tex, roughness: 0.42, metalness: 0.05 });
        return new THREE.Mesh(new THREE.PlaneGeometry(wm, hm), mat);
    }

    /* ----------------------------------------------------------- Wing floor */
    function floorShell(b, spec, f, lr, out) {
        if (spec.key === 'frontE' && f === 1) {
            frontEastGroundShell(b, spec, lr, out);
            return;
        }
        const { len, depth, bal } = spec;
        const hl = len / 2;
        const hd = depth / 2;
        const y0 = (f - 1) * FH;
        const top = f === spec.floors;
        const style = f === 1 ? 'ground' : top ? 'top' : 'mid';
        const xs = boundaries(lr, len);
        if (spec.flat && !xs.some((x) => Math.abs(x) < 0.8)) {
            xs.push(0);
        }

        b.blk(len, FH, depth, 'wall', 0, y0, 0);
        if (f === 1) {
            b.blk(len + 0.3, 0.5, depth + 0.3, 'blueDark', 0, 0, 0);
        }
        b.blk(len + 0.46, 0.4, depth + 0.46, 'blue', 0, y0 + FH - 0.4, 0);

        // Balkon / koridor sisi halaman
        if (bal > 0) {
            if (f >= 2) {
                b.blk(len + 0.46, 0.4, bal + 0.1, 'blue', 0, y0 - 0.4, hd + (bal + 0.1) / 2);
                railPanels(b, xs, y0, hd + bal - 0.05);
                if (spec.key === 'frontE') {
                    // Pagar samping balkon sisi barat (atas teras Pos Satpam)
                    b.at(hl - 0.17, y0, hd + bal / 2, PI / 2);
                    b.blk(bal - 0.2, 0.95, 0.04, 'railPanel', 0, 0.05, 0);
                    b.blk(bal, 0.05, 0.08, 'rail', 0, 1.0, 0);
                    b.pop();
                }
            } else {
                b.blk(len + 0.46, 0.16, bal + 0.4, 'concrete', 0, 0, hd + (bal + 0.4) / 2 - 0.1);
            }
            xs.forEach((x) => b.blk(0.34, FH, 0.34, 'blue', x, y0, hd + bal - 0.17));
            if (top && !spec.flat) {
                b.blk(len + 0.2, 0.28, 0.36, 'blue', 0, y0 + FH - 0.28, hd + bal - 0.17);
            }
        } else if (spec.flat && f === 1) {
            b.blk(len + 0.6, 0.14, 1.0, 'concrete', 0, 0, hd + 0.5);
        }

        // Kolom sisi luar di batas ruang
        xs.forEach((x) => b.blk(0.36, FH - 0.4, 0.16, 'blue', x, y0, -hd - 0.04));

        // Kolom sudut & detail dinding ujung
        [-1, 1].forEach((sx) => {
            [-1, 1].forEach((sz) => b.blk(0.5, FH, 0.5, 'blue', sx * hl, y0, sz * hd));
            if (!spec.flat) {
                b.blk(0.14, FH - 0.4, 0.4, 'blue', sx * (hl + 0.04), y0, 0);
                if (!(spec.key === 'east' && sx === 1)) {
                    [-1, 1].forEach((sz) => b.blk(0.03, FH - 1.5, depth / 2 - 0.9, 'wallDark', sx * (hl + 0.01), y0 + 0.55, sz * (depth / 4)));
                }
            }
        });
        if (spec.key === 'frontW') {
            // Pilaster biru vertikal tengah pada fasad halaman Ruang UKS
            b.blk(0.34, FH - 0.54, 0.18, 'blue', -0.2, 0.14, hd + 0.03);

            // Mural Visi & Misi SMKS NU Tasikmalaya pada dinding timur UKS (menghadap langsung ke gerbang utama)
            b.blk(0.03, 2.18, 4.74, 'blueDark', -hl - 0.01, 0.66, 0);
            const mural = visionMuralMesh(4.68, 2.12);
            mural.position.set(-hl - 0.032, 1.75, 0);
            mural.rotation.y = -PI / 2;
            mural.castShadow = false;
            addToFloor(out, f, mural, spec);
        }
        if (spec.key === 'east') {
            // Pilaster biru tengah pada fasad selatan Sayap Timur (menghadap Jalan Argasari)
            b.blk(0.16, FH - 0.4, 0.36, 'blue', hl + 0.04, y0, 0);
        }

        // Pintu, jendela, papan nama per ruang (gaya berbeda tiap lantai sesuai referensi)
        lr.forEach((q) => {
            const x = q.lx;
            const cat = q.room.category;
            const off = Math.min(q.L * 0.28, q.L / 2 - 1.3);
            const wide = q.L >= 5.2;
            let doorStyle = 'single';

            if (spec.key === 'frontW') {
                // Fasad UKS sesuai referensi Revit: jendela lebar kiri, pilaster tengah, jendela tengah-kanan, pintu di ujung kanan
                windowAt(b, -2.5, y0 + 0.92, hd, 0, 2.25, 1.92, false, 3, 4);
                windowAt(b, 1.45, y0 + 0.92, hd, 0, 1.5, 1.92, false, 2, 4);
                doorAt(b, 3.65, y0 + 0.14, hd, 'flat');
                doorStyle = null;
            } else if (spec.flat) {
                doorStyle = 'flat';
                if (wide) {
                    [-off, off].forEach((dx) => windowAt(b, x + dx, y0 + 0.95, hd, 0, 1.9, 1.9, false, 3, 4));
                }
            } else if (style === 'ground') {
                // deret ventilasi kotak kecil di atas dinding lantai dasar
                const nv = Math.max(2, Math.floor(q.L / 0.6));
                for (let v = 0; v < nv; v++) {
                    b.blk(0.16, 0.16, 0.1, 'black', x - q.L / 2 + ((v + 0.5) * q.L) / nv, y0 + 2.78, hd + 0.02);
                }
                if (cat === 'praktik') {
                    // pintu rolling/sliding besar bengkel
                    const gw = Math.min(q.L - 1.6, 5.6);
                    b.blk(gw + 0.3, 2.9, 0.1, 'frame', x, y0, hd);
                    b.blk(gw, 2.75, 0.14, 'black', x, y0, hd + 0.02);
                    for (let s = 0; s <= Math.floor(gw / 0.2); s++) {
                        b.blk(0.04, 2.5, 0.17, 'rail', x - gw / 2 + 0.1 + s * 0.2, y0 + 0.1, hd + 0.02);
                    }
                    [0.9, 1.8].forEach((hy) => b.blk(gw, 0.06, 0.18, 'metal', x, y0 + hy, hd + 0.02));
                    doorStyle = null;
                } else if (cat === 'fasilitas') {
                    b.blk(Math.min(2.4, q.L - 1.2), 1.6, 0.1, 'roster', x - 0.2, y0 + 0.9, hd);
                } else if (wide) {
                    [-off, off].forEach((dx) => {
                        windowAt(b, x + dx, y0 + 1.95, hd, 0, 0.95, 0.7, false, 1, 1);
                        windowAt(b, x + dx, y0 + 0.45, hd, 0, 1.3, 1.1, false, 2, 1);
                    });
                }
            } else if (style === 'mid') {
                doorStyle = 'double';
                if (wide) {
                    [-off, off].forEach((dx) => {
                        windowAt(b, x + dx, y0 + 2.0, hd, 0, 0.9, 0.5, false, 1, 1);
                        windowAt(b, x + dx, y0 + 1.1, hd, 0, 0.85, 0.7, false, 1, 1);
                    });
                }
            } else {
                doorStyle = 'glass';
                if (wide) {
                    [-off, off].forEach((dx) => windowAt(b, x + dx, y0 + 1.05, hd, 0, 1.7, 1.55, false, 3, 4));
                }
            }
            if (doorStyle) {
                doorAt(b, x, y0, hd, doorStyle);
            }

            const plate = C.roomPlate(q.room);
            const plateX = spec.key === 'frontW' ? 3.65 : x;
            const plateY = spec.key === 'frontW' ? y0 + 2.74 : y0 + 2.72;
            plate.position.set(plateX, plateY, hd + 0.075);
            plate.castShadow = false;
            addToFloor(out, f, plate, spec);
            out.plates[q.room.id] = plate;

            // Jendela sisi luar
            const n = spec.flat ? 2 : Math.max(1, Math.min(4, Math.round(q.L / 3.3)));
            for (let i = 0; i < n; i++) {
                const wx = x - q.L / 2 + ((i + 0.5) * q.L) / n;
                if (spec.flat) {
                    windowAt(b, wx, y0 + 1.9, -hd, PI, 1.8, 0.55, false, 3, 1);
                } else if (f === 1) {
                    windowAt(b, wx, y0 + 1.0, -hd, PI, 1.8, 0.75, false, 3, 1);
                    [-0.45, 0.45].forEach((dx) => b.blk(0.2, 0.2, 0.1, 'black', wx + dx, y0 + 2.25, -hd - 0.02));
                } else {
                    windowAt(b, wx, y0 + 0.95, -hd, PI, 1.9, 1.5, true, 3, 3);
                }
                if (cat !== 'kelas' && cat !== 'fasilitas' && cat !== 'praktik' && f > 1 && i % 2 === 0) {
                    b.blk(0.9, 0.32, 0.3, 'white', wx, y0 + 0.45, -hd - 0.16);
                    b.blk(0.7, 0.04, 0.02, 'rail', wx, y0 + 0.57, -hd - 0.32);
                }
            }

            if (isMotorcycleWorkshop(q.room)) {
                paintWorkshopBay(b, spec, q, xs);
            }
        });

        // Atap datar bangunan depan: menjorok ke halaman, ramping 0.22 m di sisi pagar agar tidak menabrak pagar 0.5 m
        if (spec.flat && top) {
            const ovFront = 0.85;
            const ovBack = 0.22;
            const ovSide = 0.45;
            const zMin = -hd - ovBack;
            const zMax = hd + bal + ovFront;
            const roofD = zMax - zMin;
            const roofCz = (zMin + zMax) / 2;
            const roofW = len + 2 * ovSide;
            b.blk(roofW, 0.34, roofD, 'blue', 0, y0 + FH, roofCz);
            b.blk(roofW - 0.3, 0.04, roofD - 0.3, 'concrete', 0, y0 + FH + 0.34, roofCz);
            b.blk(roofW - 0.1, 0.06, roofD - 0.1, 'white', 0, y0 + FH - 0.04, roofCz);
        }

        // Sayap utara: parapet atas dengan panel lattice kuning & papan nama
        if (spec.key === 'north' && top) {
            const zf = hd + bal - 0.2;
            b.blk(len + 0.4, 1.6, 0.34, 'wall', 0, y0 + FH, zf);
            [-10.4, 10.4].forEach((x) => b.blk(7.8, 1.2, 0.12, 'lattice', x, y0 + FH + 0.2, zf + 0.2));
            b.blk(12.2, 1.5, 0.14, 'blue', 0, y0 + FH + 0.1, zf + 0.2);
            b.blk(len + 0.7, 0.16, 0.56, 'blue', 0, y0 + FH + 1.6, zf + 0.02);
            [-1, 1].forEach((sx) => b.blk(0.5, 1.7, 0.5, 'blue', sx * (hl - 0.1), y0 + FH, zf));
            const sign = C.signMesh(
                {
                    w: 1024,
                    h: 128,
                    bg: '#0d2638',
                    border: '#f6dc2a',
                    bw: 6,
                    logo: 'tutwuri',
                    lines: [
                        { t: "LEMBAGA PENDIDIKAN MA'ARIF NU", s: 24, c: '#e6eef2' },
                        { t: 'SMK NU KOTA TASIKMALAYA', s: 44, c: '#ffffff' },
                        { t: 'CENTER OF EXCELLENCE', s: 28, c: '#f6dc2a' },
                    ],
                },
                11.8,
                1.34,
            );
            sign.position.set(0, y0 + FH + 0.85, zf + 0.285);
            addToFloor(out, f, sign, spec);
        }
    }

    function buildWing(spec, fb, out, rooms) {
        const lr = localRooms(spec, rooms);
        for (let f = 1; f <= spec.floors; f++) {
            const b = fb[f];
            b.push(spec.frame);
            floorShell(
                b,
                spec,
                f,
                lr.filter((q) => q.room.floor === f),
                out,
            );
            b.pop();
        }
    }

    /* ---------------------------------------------------------------- Roofs */
    C.hipRoof = function (b, cfg) {
        const { cx, cz, w, d, y, h } = cfg;
        const hw = w / 2;
        const hd = d / 2;
        const P = (x, yy, z) => new V3(x, yy, z);
        let r0;
        let r1;
        if (w >= d) {
            const r = (w - d) / 2;
            r0 = P(cx - r, y + h, cz);
            r1 = P(cx + r, y + h, cz);
            b.quad(P(cx - hw, y, cz + hd), P(cx + hw, y, cz + hd), r1, r0, 'roof');
            b.quad(P(cx + hw, y, cz - hd), P(cx - hw, y, cz - hd), r0, r1, 'roof');
            b.quad(P(cx - hw, y, cz - hd), P(cx - hw, y, cz + hd), r0, r0, 'roof');
            b.quad(P(cx + hw, y, cz + hd), P(cx + hw, y, cz - hd), r1, r1, 'roof');
            b.bar(P(cx - hw, y, cz + hd), r0, 0.2, 'roofCap');
            b.bar(P(cx - hw, y, cz - hd), r0, 0.2, 'roofCap');
            b.bar(P(cx + hw, y, cz + hd), r1, 0.2, 'roofCap');
            b.bar(P(cx + hw, y, cz - hd), r1, 0.2, 'roofCap');
        } else {
            const r = (d - w) / 2;
            r0 = P(cx, y + h, cz - r);
            r1 = P(cx, y + h, cz + r);
            b.quad(P(cx + hw, y, cz - hd), P(cx + hw, y, cz + hd), r1, r0, 'roof');
            b.quad(P(cx - hw, y, cz + hd), P(cx - hw, y, cz - hd), r0, r1, 'roof');
            b.quad(P(cx + hw, y, cz + hd), P(cx - hw, y, cz + hd), r1, r1, 'roof');
            b.quad(P(cx - hw, y, cz - hd), P(cx + hw, y, cz - hd), r0, r0, 'roof');
            b.bar(P(cx + hw, y, cz + hd), r1, 0.2, 'roofCap');
            b.bar(P(cx - hw, y, cz + hd), r1, 0.2, 'roofCap');
            b.bar(P(cx + hw, y, cz - hd), r0, 0.2, 'roofCap');
            b.bar(P(cx - hw, y, cz - hd), r0, 0.2, 'roofCap');
        }
        b.bar(r0, r1, 0.3, 'roofCap', 0.3);
        // Fascia hitam di tepi atap & soffit
        b.blk(w + 0.06, 0.45, 0.12, 'fascia', cx, y - 0.2, cz + hd);
        b.blk(w + 0.06, 0.45, 0.12, 'fascia', cx, y - 0.2, cz - hd);
        b.blk(0.12, 0.45, d + 0.06, 'fascia', cx - hw, y - 0.2, cz);
        b.blk(0.12, 0.45, d + 0.06, 'fascia', cx + hw, y - 0.2, cz);
        b.blk(w, 0.08, d, 'wallPlain', cx, y - 0.16, cz);
    };

    /* --------------------------------------------------------------- Stairs */
    /** Satu flight tangga: mulai di xStart, bergerak ke arah dir (+1/-1) sambil naik setinggi FH. */
    function stairFlight(b, xStart, z, dir, y0, width, steps, solid) {
        const rise = FH / steps;
        const run = 0.28;
        for (let i = 0; i < steps; i++) {
            const h = rise * (i + 1);
            const x = xStart + dir * (i * run + run / 2);
            if (solid) {
                b.blk(run, h, width, 'concrete', x, y0, z);
            } else {
                b.blk(run, 0.3, width, 'concrete', x, y0 + h - 0.3, z);
            }
        }
        const len = steps * run;
        [-1, 1].forEach((s) => {
            b.bar(
                new V3(xStart, y0 + 1.0, z + (s * width) / 2),
                new V3(xStart + dir * len, y0 + FH + 1.0, z + (s * width) / 2),
                0.06,
                'rail',
            );
        });
    }

    function buildStairs(fb) {
        [-1, 1].forEach((side) => {
            const toward = -side; // arah menuju tengah kampus
            const xa = side * 25.6;
            const xb = xa + toward * 5.04;
            const stairZ = -10.05;
            const stairW = 1.62;

            // Flight lantai 1 -> 2 & lantai 2 -> 3 digeser ke utara agar menyisakan jalur akses ke koridor barat/timur
            stairFlight(fb[1], xa, stairZ, toward, 0, stairW, 18, true);
            stairFlight(fb[2], xb + toward * 1.8, stairZ, side, FH, stairW, 18, false);

            // Bordes lantai 2 & lantai 3 yang tersambung langsung ke koridor R.23 / R.26
            fb[2].blk(1.9, 0.3, 3.05, 'concrete', xb + toward * 0.9, FH - 0.3, -9.5);
            fb[2].blk(3.8, 0.3, 1.24, 'concrete', side * 18.7, FH - 0.3, -8.62);
            fb[3].blk(1.9, 0.3, 3.05, 'concrete', xa + toward * 0.45, FH * 2 - 0.3, -9.5);
            fb[3].blk(8.2, 0.3, 1.24, 'concrete', side * 20.9, FH * 2 - 0.3, -8.62);

            // Pagar pengaman balkon/koridor penghubung tangga di sisi halaman
            fb[2].blk(1.6, 0.95, 0.04, 'railPanel', side * 17.7, FH + 0.05, -8.08);
            fb[2].blk(1.6, 0.05, 0.08, 'rail', side * 17.7, FH + 1.0, -8.08);
            fb[3].blk(8.0, 0.95, 0.04, 'railPanel', side * 20.9, FH * 2 + 0.05, -8.08);
            fb[3].blk(8.0, 0.05, 0.08, 'rail', side * 20.9, FH * 2 + 1.0, -8.08);

            // Kolom penyangga struktural di sepanjang tepi utara & tengah stairwell hingga elevasi bawah dak cor (y = 9.48 m)
            [26.24, 21.6, 16.97].forEach((px) => {
                fb[1].blk(0.32, FH, 0.32, 'blue', side * px, 0, -11.2);
                fb[2].blk(0.32, FH, 0.32, 'blue', side * px, FH, -11.2);
                fb[3].blk(0.32, 2.68, 0.32, 'blue', side * px, FH * 2, -11.2);
            });
            fb[1].blk(0.3, FH, 0.3, 'blue', xb + toward * 1.7, 0, -10.82);
            fb[2].blk(0.3, FH, 0.3, 'blue', xb + toward * 1.7, FH, -10.82);

            // Penutup sisi luar tangga (x = ±26.24) + roster ventilasi tiap lantai
            [1, 2, 3].forEach((fl) => {
                const fy = (fl - 1) * FH;
                const fh = fl === 3 ? 2.68 : FH;
                fb[fl].blk(0.24, fh, 3.2, 'wall', side * 26.24, fy, -9.6);
                fb[fl].blk(0.28, 0.24, 3.28, 'blue', side * 26.24, fy + fh - 0.24, -9.6);
                fb[fl].blk(0.28, 1.05, 1.85, 'roster', side * 26.24, fy + 1.15, -9.6);
            });

            // Header dinding utara lantai 3 (z = -11.20, y = 8.56..9.48) agar atap dak cor menumpu rapat di atas parapet Sayap Utara
            fb[3].blk(9.6, 0.92, 0.32, 'wall', side * 21.6, 8.56, -11.2);
            fb[3].blk(9.68, 0.16, 0.38, 'blue', side * 21.6, 9.32, -11.2);

            // Tangga monyet besi vertikal di sisi dalam dinding luar sebagai akses perawatan toren
            const ladX = side * 26.02;
            [-10.95, -10.45].forEach((lz) => fb[3].blk(0.04, 2.8, 0.04, 'rail', ladX, FH * 2, lz));
            for (let r = 0; r < 9; r++) {
                fb[3].blk(0.04, 0.04, 0.5, 'rail', ladX, FH * 2 + 0.25 + r * 0.3, -10.7);
            }
        });
        // Tangga luar ke BP/BK (R.20) — terselip rapi antara gedung BK (x=15.4) & koridor Sayap Timur (x=16.8)
        const b = fb[1];
        const steps = 16;
        const rise = FH / steps;
        const run = 0.28;
        const startZ = 15.88;
        for (let i = 0; i < steps; i++) {
            b.blk(1.25, rise * (i + 1), run, 'concrete', 16.1, 0, startZ - i * run - run / 2);
        }
        b.bar(new V3(16.7, 0.95, startZ), new V3(16.7, FH + 0.95, startZ - steps * run), 0.06, 'rail');
        fb[2].blk(1.3, 0.3, 1.2, 'concrete', 16.1, FH - 0.3, 10.8);
        fb[2].blk(1.3, 0.95, 0.04, 'railPanel', 16.1, FH + 0.05, 10.22);
        fb[2].blk(1.3, 0.05, 0.08, 'rail', 16.1, FH + 1.0, 10.22);
    }

    /** Model 3D tangki air silinder berulir (toren air) beserta bahu kubah & tutup atas hitam. */
    function waterTank(b, x, y, z, r, h, matKey) {
        const bodyH = h * 0.78;
        const neckH = h * 0.14;
        b.cyl(r, r, bodyH, 20, matKey, x, y + bodyH / 2, z);
        [0.24, 0.5, 0.76].forEach((frac) => {
            b.cyl(r + 0.032, r + 0.032, 0.055, 20, matKey, x, y + bodyH * frac, z);
        });
        b.cyl(r * 0.56, r, neckH, 20, matKey, x, y + bodyH + neckH / 2, z);
        b.cyl(r * 0.42, r * 0.46, h * 0.08, 16, 'black', x, y + bodyH + neckH + h * 0.04, z);
        // Cincin inlet/outlet & pipa dasar
        b.cyl(r * 0.2, r * 0.2, 0.04, 10, 'rail', x + r * 0.18, y + bodyH + neckH * 0.6, z);
    }

    /** Atap dak cor penutup stairwell sudut + dudukan, sepasang toren air, dan pipa distribusi ke jamban. */
    function buildStairDakAndToren(dakBatch, torenBatch) {
        const dakY = 9.76; // 1.5 cm di bawah fascia atap limasan Barat/Timur (9.775 m) agar tidak clipping
        const padY = dakY + 0.22; // 9.98 m

        [-1, 1].forEach((side) => {
            const cx = side * 21.615;
            const w = 9.93; // |x| = 16.65 .. 26.58 (di dalam benteng ±26.90)
            const cz = -9.7;
            const d = 3.48; // z = -11.44 .. -7.96 (bebas dari cucuran atap utara -11.50)

            // Plat atap dak cor: plafon putih bawah, lisplank biru, & permukaan atas beton screed
            dakBatch.blk(w - 0.1, 0.06, d - 0.1, 'white', cx, 9.46, cz);
            dakBatch.blk(w, 0.2, d, 'blue', cx, 9.52, cz);
            dakBatch.blk(w - 0.16, 0.04, d - 0.16, 'concrete', cx, 9.72, cz);

            // List/parapet dak rendah sisi utara (z = -11.35)
            dakBatch.blk(w, 0.34, 0.18, 'concrete', cx, dakY, -11.35);
            dakBatch.blk(w + 0.06, 0.06, 0.24, 'blue', cx, dakY + 0.34, -11.35);

            // List/parapet samping kiri-kanan berhenti rapi sebelum fascia atap limasan (z = -9.18)
            [16.74, 26.49].forEach((px) => {
                dakBatch.blk(0.18, 0.34, 2.26, 'concrete', side * px, dakY, -10.31);
                dakBatch.blk(0.24, 0.06, 2.32, 'blue', side * px, dakY + 0.34, -10.31);
            });

            // Dudukan cor beton & rangka baja untuk sepasang toren air
            const padCx = side * 23.45;
            const padCz = -10.3;
            torenBatch.blk(3.8, 0.16, 1.44, 'concreteDark', padCx, dakY, padCz);
            torenBatch.blk(3.86, 0.06, 1.5, 'rail', padCx, dakY + 0.16, padCz);

            // Sepasang toren air (1500 L) di atas dak cor
            const xOuter = side * 24.35;
            const xInner = side * 22.55;
            waterTank(torenBatch, xOuter, padY, padCz, 0.58, 1.55, 'torenOrange');
            waterTank(torenBatch, xInner, padY, padCz, 0.58, 1.55, 'torenBlue');

            // Pipa manifold penghubung antar-toren & pipa distribusi turun ke shaft Jamban
            const pipeY = padY + 0.18;
            torenBatch.bar(new V3(xInner, pipeY, -10.95), new V3(side * 25.95, pipeY, -10.95), 0.065, 'white');
            torenBatch.bar(new V3(xOuter, pipeY, padCz + 0.2), new V3(xOuter, pipeY, -10.95), 0.065, 'white');
            torenBatch.bar(new V3(xInner, pipeY, padCz + 0.2), new V3(xInner, pipeY, -10.95), 0.065, 'white');
            torenBatch.bar(new V3(side * 25.95, pipeY, -10.95), new V3(side * 25.95, pipeY, -11.1), 0.065, 'white');
            torenBatch.bar(new V3(side * 25.95, pipeY, -11.1), new V3(side * 25.95, 0.35, -11.1), 0.075, 'white');
            // Pipa pengisian atas
            torenBatch.bar(new V3(xInner, padY + 1.38, padCz - 0.18), new V3(xOuter, padY + 1.38, padCz - 0.18), 0.045, 'metal');
            torenBatch.bar(new V3(side * 24.35, padY + 1.38, -10.48), new V3(side * 25.72, padY + 1.38, -10.95), 0.045, 'metal');
            torenBatch.bar(new V3(side * 25.72, padY + 1.38, -10.95), new V3(side * 25.72, 0.35, -10.95), 0.045, 'metal');
            // Klep / kran indikator biru pada pipa utama
            torenBatch.blk(0.14, 0.12, 0.14, 'blue', side * 25.2, pipeY - 0.04, -10.95);
        });
    }

    /** Rencana atap kanopi baja lengkung & membran polikarbonat penutup seluruh lapangan tengah (dari ujung ke ujung). */
    function buildCourtyardCanopy(group) {
        const bSteel = new C.Batch(null);
        const bSheet = new C.Batch(null);

        const halfW = 16.4; // menutup penuh dari eave Sayap Barat (-15.9) ke Sayap Timur (+15.9)
        const zMin = -11.6; // mulai dari tepi parapet Sayap Utara
        const zMax = 16.8; // menutup hingga area depan UKS, jalur gerbang, & BP/BK
        const lenZ = zMax - zMin;
        const cz = (zMin + zMax) / 2;
        const eaveY = 10.75; // tinggi tepi kanopi (di atas atap Sayap Utara 10.05 & eave Barat/Timur 10.2)
        const rise = 2.8; // tinggi lengkungan tengah (puncak y = 13.55 m)
        const segs = 16;

        const archY = (x) => eaveY + rise * (1 - Math.pow(x / halfW, 2));
        const lowerY = (x) => (eaveY - 0.55) + (rise - 0.55) * (1 - Math.pow(x / halfW, 2));

        // 6 rangka kuda-kuda baja lengkung (cremona truss) & kolom WF tepi
        const trussZs = [-10.8, -5.4, 0.0, 5.4, 10.4, 16.5];
        trussZs.forEach((tz) => {
            // Kolom penyangga kiri & kanan di luar garis lapangan & bebas dari tangga BP/BK (z=15.88)
            [-1, 1].forEach((s) => {
                const cx = s * 16.0;
                bSteel.blk(0.56, 0.36, 0.56, 'concreteDark', cx, 0, tz);
                bSteel.blk(0.24, eaveY - 0.36, 0.24, 'canopySteel', cx, 0.36, tz);
                bSteel.blk(0.32, 0.14, 0.32, 'blue', cx, 0.36, tz);
                // Siku penopang diagonal ke kuda-kuda atas
                bSteel.bar(new V3(cx, eaveY - 1.35, tz), new V3(s * 14.3, lowerY(14.3), tz), 0.1, 'canopySteel');
            });

            // Busur atas, busur bawah, & batang pengaku diagonal zigzag
            for (let i = 0; i < segs; i++) {
                const x0 = -halfW + (2 * halfW * i) / segs;
                const x1 = -halfW + (2 * halfW * (i + 1)) / segs;
                const p0 = new V3(x0, archY(x0), tz);
                const p1 = new V3(x1, archY(x1), tz);
                const q0 = new V3(x0, lowerY(x0), tz);
                const q1 = new V3(x1, lowerY(x1), tz);
                bSteel.bar(p0, p1, 0.11, 'canopySteel', 0.14);
                bSteel.bar(q0, q1, 0.09, 'canopySteel', 0.11);
                bSteel.bar(q0, p0, 0.065, 'canopySteel');
                bSteel.bar(i % 2 === 0 ? q0 : p0, i % 2 === 0 ? p1 : q1, 0.055, 'canopySteel');
            }
            bSteel.bar(new V3(halfW, lowerY(halfW), tz), new V3(halfW, archY(halfW), tz), 0.065, 'canopySteel');
        });

        // Balok tepi memanjang & talang air biru di kedua sisi panjang
        [-1, 1].forEach((s) => {
            bSteel.blk(0.22, 0.28, lenZ, 'canopySteel', s * 16.0, eaveY - 0.65, cz);
            bSteel.blk(0.28, 0.22, lenZ + 0.16, 'blue', s * halfW, eaveY - 0.12, cz);
        });

        // 9 gording memanjang (purlin) sepanjang bentang utara–selatan
        for (let i = 0; i <= 8; i++) {
            const px = -halfW + (2 * halfW * i) / 8;
            const py = archY(px) - 0.06;
            bSteel.bar(new V3(px, py, zMin), new V3(px, py, zMax), 0.085, 'canopySteel', 0.11);
        }

        // Lembaran atap polikarbonat / membran semi-transparan mengikuti lengkungan parabola
        for (let i = 0; i < segs; i++) {
            const x0 = -halfW + (2 * halfW * i) / segs;
            const x1 = -halfW + (2 * halfW * (i + 1)) / segs;
            const y0 = archY(x0) + 0.06;
            const y1 = archY(x1) + 0.06;
            bSheet.quad(
                new V3(x0, y0, zMax),
                new V3(x1, y1, zMax),
                new V3(x1, y1, zMin),
                new V3(x0, y0, zMin),
                'canopySheet',
            );
            // Lisplank depan & belakang lengkung berwarna biru
            bSteel.bar(new V3(x0, y0, zMax), new V3(x1, y1, zMax), 0.14, 'blue', 0.26);
            bSteel.bar(new V3(x0, y0, zMin), new V3(x1, y1, zMin), 0.14, 'blue', 0.26);
        }

        // Rusuk sambungan membran (standing seam) tipis agar tekstur atap lebih realistis
        for (let rz = zMin + 1.8; rz < zMax - 1.0; rz += 2.6) {
            for (let i = 0; i < segs; i++) {
                const x0 = -halfW + (2 * halfW * i) / segs;
                const x1 = -halfW + (2 * halfW * (i + 1)) / segs;
                bSteel.bar(
                    new V3(x0, archY(x0) + 0.09, rz),
                    new V3(x1, archY(x1) + 0.09, rz),
                    0.035,
                    'white',
                    0.05,
                );
            }
        }

        bSteel.flush(group, { cast: true, receive: true });
        bSheet.flush(group, { cast: false, receive: false });
    }

    /* --------------------------------------------------------- Vegetation etc */
    function tree(b, x, z, s) {
        const r = C.rnd;
        b.cyl(0.16 * s, 0.3 * s, 2.7 * s, 8, 'trunk', x, 1.35 * s, z);
        for (let i = 0; i < 3; i++) {
            const a = r() * PI * 2;
            b.bar(
                new V3(x, 2.1 * s, z),
                new V3(x + Math.cos(a) * 0.9 * s, 3.1 * s, z + Math.sin(a) * 0.9 * s),
                0.09 * s,
                'trunk',
            );
        }
        const mats = ['foliage', 'foliageLight', 'foliageDark', 'foliageLight'];
        const n = 8;
        for (let i = 0; i < n; i++) {
            const a = (i / n) * PI * 2 + r();
            const rad = (0.5 + r() * 1.2) * s;
            const yy = (3.2 + r() * 2.2) * s;
            b.dodeca((0.85 + r() * 0.65) * s, mats[i % 4], x + Math.cos(a) * rad, yy, z + Math.sin(a) * rad, 1);
        }
        b.dodeca(1.5 * s, 'foliage', x, 4.0 * s, z, 1);
    }

    function lampPost(b, x, z, h) {
        b.cyl(0.07, 0.1, h, 8, 'rail', x, h / 2, z);
        b.blk(0.35, 0.1, 0.35, 'concreteDark', x, 0, z);
        b.blk(0.9, 0.06, 0.08, 'rail', x + 0.45, h - 0.05, z);
        b.blk(0.5, 0.1, 0.22, 'lamp', x + 0.85, h - 0.14, z);
    }

    function bench(b, x, z, ry) {
        b.at(x, 0, z, ry);
        b.blk(1.7, 0.06, 0.45, 'wood', 0, 0.42, 0);
        b.blk(1.7, 0.4, 0.05, 'wood', 0, 0.55, -0.22);
        [-0.7, 0.7].forEach((px) => b.blk(0.08, 0.42, 0.4, 'concreteDark', px, 0, 0));
        b.pop();
    }

    function planter(b, cx, len, z) {
        const r = C.rnd;
        b.blk(len, 0.5, 1.1, 'cyan', cx, 0, z);
        b.blk(len - 0.24, 0.08, 0.86, 'soil', cx, 0.5, z);
        const flowers = ['flowerRed', 'flowerPink', 'flowerYellow', 'flowerWhite'];
        for (let x = cx - len / 2 + 0.6; x <= cx + len / 2 - 0.6; x += 0.85) {
            const zz = z + (r() - 0.5) * 0.35;
            b.sph(0.3 + r() * 0.12, r() > 0.5 ? 'foliage' : 'foliageLight', x, 0.78, zz, 1, 0.8, 1, 7);
            for (let k = 0; k < 4; k++) {
                b.sph(0.07, flowers[(r() * 4) | 0], x + (r() - 0.5) * 0.55, 0.92 + r() * 0.14, zz + (r() - 0.5) * 0.4, 1, 1, 1, 5);
            }
            if (r() > 0.6) {
                b.cyl(0.0, 0.13, 0.85, 5, 'foliageDark', x + 0.3, 1.0, zz + 0.1);
            }
        }
    }

    function fenceSection(b, cx, len, z) {
        b.blk(len, 0.68, 0.4, 'stone', cx, 0, z);
        const bays = Math.max(2, Math.round(len / 5.5));
        const bw = len / bays;
        for (let i = 0; i <= bays; i++) {
            const px = cx - len / 2 + i * bw;
            b.blk(0.5, 2.55, 0.5, 'stone', px, 0, z);
            b.blk(0.6, 0.12, 0.6, 'blue', px, 2.55, z);
        }
        for (let i = 0; i < bays; i++) {
            const bx = cx - len / 2 + (i + 0.5) * bw;
            const pw = bw - 0.5;
            // Balok batu alam atas + bingkai biru mengelilingi kisi diagonal
            b.blk(pw, 0.42, 0.38, 'stone', bx, 2.08, z);
            b.blk(pw, 0.12, 0.28, 'blue', bx, 1.96, z);
            b.blk(pw, 0.12, 0.28, 'blue', bx, 0.68, z);
            [-1, 1].forEach((s) => b.blk(0.12, 1.4, 0.28, 'blue', bx + s * (pw / 2 - 0.06), 0.68, z));
            b.blk(pw - 0.24, 1.16, 0.05, 'railPanel', bx, 0.8, z);
        }
    }

    function plantStrip(b, cx, cz, len, ry) {
        const r = C.rnd;
        b.at(cx, 0, cz, ry);
        b.blk(len, 0.34, 0.7, 'yellow', 0, 0, 0);
        b.blk(len, 0.06, 0.12, 'yellowLime', 0, 0.34, 0.29);
        b.blk(len, 0.06, 0.12, 'yellowLime', 0, 0.34, -0.29);
        b.blk(len - 0.16, 0.06, 0.46, 'soil', 0, 0.34, 0);
        const flowers = ['flowerRed', 'flowerPink', 'flowerWhite'];
        for (let x = -len / 2 + 0.5; x <= len / 2 - 0.5; x += 0.85) {
            b.sph(0.26 + r() * 0.1, r() > 0.5 ? 'foliage' : 'foliageLight', x, 0.6, (r() - 0.5) * 0.2, 1, 0.9, 1, 7);
            if (r() > 0.4) {
                for (let k = 0; k < 3; k++) {
                    b.sph(0.06, flowers[(r() * 3) | 0], x + (r() - 0.5) * 0.4, 0.8 + r() * 0.2, (r() - 0.5) * 0.3, 1, 1, 1, 5);
                }
            }
        }
        b.pop();
    }

    function car(b, x, z, ry, body) {
        b.at(x, 0.06, z, ry);
        b.blk(4.2, 0.62, 1.7, body, 0, 0.28, 0);
        b.blk(2.3, 0.62, 1.5, 'carGlass', -0.2, 0.9, 0);
        b.blk(2.0, 0.08, 1.4, body, -0.2, 1.52, 0);
        b.blk(0.1, 0.1, 1.6, body, 2.05, 0.9, 0);
        [-0.55, 0.55].forEach((dz) => {
            b.blk(0.06, 0.16, 0.4, 'lamp', 2.1, 0.62, dz);
            b.blk(0.06, 0.16, 0.4, 'seatRed', -2.1, 0.62, dz);
        });
        [-1.3, 1.3].forEach((wx) => [-0.82, 0.82].forEach((wz) => {
            b.cyl(0.33, 0.33, 0.24, 14, 'rubber', wx, 0.33, wz, PI / 2, 0, 0);
            b.cyl(0.18, 0.18, 0.26, 10, 'chrome', wx, 0.33, wz, PI / 2, 0, 0);
        }));
        b.pop();
    }

    function moto(b, x, z, ry, body) {
        C.motoModel(b, x, 0, z, ry, body);
    }

    C.motoModel = function (b, x, y, z, ry, body) {
        b.at(x, y, z, ry);
        [-0.62, 0.62].forEach((wx) => {
            b.cyl(0.3, 0.3, 0.1, 14, 'rubber', wx, 0.3, 0, PI / 2, 0, 0);
            b.cyl(0.17, 0.17, 0.13, 10, 'chrome', wx, 0.3, 0, PI / 2, 0, 0);
        });
        b.blk(0.9, 0.1, 0.14, 'black', 0, 0.36, 0);
        b.blk(0.55, 0.3, 0.26, body, 0.18, 0.55, 0);
        b.blk(0.5, 0.1, 0.26, 'black', -0.2, 0.84, 0);
        b.blk(0.55, 0.28, 0.28, body, -0.42, 0.42, 0);
        b.blk(0.32, 0.04, 0.3, body, -0.72, 0.68, 0);
        b.box(0.05, 0.62, 0.07, 'chrome', 0.56, 0.62, 0.0, 0, 0, -0.35);
        b.blk(0.1, 0.08, 0.7, 'black', 0.46, 0.98, 0);
        b.blk(0.12, 0.16, 0.18, 'lamp', 0.64, 0.78, 0);
        b.blk(0.5, 0.08, 0.12, 'chrome', -0.1, 0.22, 0.2);
        b.blk(0.4, 0.05, 0.34, body, 0.55, 0.66, 0);
        b.pop();
    };

    /* ----------------------------------------------------------------- Site */
    function buildSite(site, scene, out) {
        const r = C.rnd;

        // Batas benteng & pagar berjarak tepat 0.5 m dari dinding luar bangunan
        const wallClearance = 0.5;
        const fenceZ = 17.0 + wallClearance + 0.2; // 17.7 (sisi dalam 17.5 -> 0.5 m dari dinding selatan z=17.0)
        const sideX = 26.4 + wallClearance + 0.2; // 27.1 (sisi dalam 26.9 -> 0.5 m dari dinding samping x=±26.4)
        const wallZ0 = -21.5 - wallClearance - 0.2; // -22.2 (sisi dalam -22.0 -> 0.5 m dari dinding utara z=-21.5)
        const siteDepth = fenceZ - wallZ0;
        const siteCz = (fenceZ + wallZ0) / 2;
        out.fenceZ = fenceZ;

        // Tanah, paving ketat di dalam benteng, dan halaman tengah
        site.blk(240, 0.3, 220, 'grass', 0, -0.3, 0);
        // Paving diperketat di dalam perimeter (sisi timur berhenti di z=17.0 agar tidak meluber ke jalur taman/ramp RPS TBSM)
        const westPaveW = 18.0 + sideX;
        site.blk(westPaveW, 0.08, siteDepth, 'paver', -sideX + westPaveW / 2, 0, siteCz);
        const eastPaveW = sideX - 18.0;
        const eastDepth = 17.0 - wallZ0;
        const eastCz = (17.0 + wallZ0) / 2;
        site.blk(eastPaveW, 0.08, eastDepth, 'paver', 18.0 + eastPaveW / 2, 0, eastCz);
        site.blk(8.6, 0.1, 9.4, 'paver', 0, 0.0, 14.5);
        const yardCurb = [
            [29, 0.18, 0.5, 0, -9.75],
            [29, 0.18, 0.5, 0, 8.75],
            [0.5, 0.18, 18, -14.25, -0.5],
            [0.5, 0.18, 18, 14.25, -0.5],
        ];
        yardCurb.forEach(([w, h, d, x, z]) => site.blk(w, h, d, 'concrete', x, 0.08, z));

        const yard = new THREE.Mesh(
            new THREE.PlaneGeometry(28, 18),
            new THREE.MeshStandardMaterial({ map: C.tex('yard'), roughness: 0.95 }),
        );
        yard.rotation.x = -PI / 2;
        yard.position.set(0, 0.1, -0.5);
        yard.receiveShadow = true;
        scene.add(yard);

        // Jalan Argasari + trotoar (mengikuti posisi pagar baru z = 17.7)
        const planterZ = fenceZ + 0.85; // 18.55
        const sidewalkZ = fenceZ + 2.6; // 20.3
        const curbZ = fenceZ + 3.9; // 21.6
        const roadZ = fenceZ + 8.5; // 26.2

        site.blk(240, 0.16, 9.0, 'asphalt', 0, -0.1, roadZ);
        for (let x = -100; x <= 100; x += 6.5) {
            site.blk(3.0, 0.02, 0.16, 'white', x, 0.06, roadZ);
        }
        site.blk(240, 0.02, 0.12, 'white', 0, 0.06, roadZ - 4.0);
        site.blk(240, 0.02, 0.12, 'white', 0, 0.06, roadZ + 4.0);
        // Trotoar terbelah rapi di mulut jalan masuk servis motor RPS TBSM (x = 19.78 .. 21.92)
        const rpsX = 20.85;
        const rpsW = 2.15;
        const rpsL = rpsX - rpsW / 2;
        const rpsR = rpsX + rpsW / 2;
        const swLeftW = rpsL - (-120);
        const swRightW = 120 - rpsR;
        site.blk(swLeftW, 0.2, 2.4, 'concrete', -120 + swLeftW / 2, 0, sidewalkZ);
        site.blk(swRightW, 0.2, 2.4, 'concrete', rpsR + swRightW / 2, 0, sidewalkZ);
        site.blk(8.6, 0.22, 2.4, 'paver', 0, 0, sidewalkZ);
        for (let x = -100, i = 0; x <= 100; x += 1.1, i++) {
            if (Math.abs(x) < 4.6 || (x >= 19.65 && x <= 22.05)) {
                continue;
            }
            site.blk(1.05, 0.22, 0.22, i % 2 ? 'white' : 'black', x, 0.0, curbZ);
        }

        // Jalur masuk & ramp aspal dari Jalan Argasari ke pintu servis motor RPS TBSM (R.06)
        site.blk(rpsW, 0.22, 1.95, 'asphalt', rpsX, 0, 17.995);
        [-1, 1].forEach((side) => {
            site.blk(0.14, 0.26, 1.95, 'concrete', rpsX + side * (rpsW / 2 + 0.07), 0, 17.995);
        });
        const rampZ0 = 18.97;
        const rampZ1 = 21.78;
        const rampY0 = 0.22;
        const rampY1 = 0.06;
        const rLen = Math.hypot(rampZ1 - rampZ0, rampY0 - rampY1);
        const rTilt = Math.atan2(rampY0 - rampY1, rampZ1 - rampZ0);
        site.box(rpsW, 0.06, rLen, 'asphalt', rpsX, (rampY0 + rampY1) / 2 - 0.03, (rampZ0 + rampZ1) / 2, 0, rTilt, 0);
        [-1, 1].forEach((side) => {
            site.box(0.14, 0.14, rLen, 'concrete', rpsX + side * (rpsW / 2 + 0.07), (rampY0 + rampY1) / 2 - 0.03, (rampZ0 + rampZ1) / 2, 0, rTilt, 0);
        });
        // Marka garis putih tipis pemandu masuk servis motor
        [-0.75, 0.75].forEach((dx) => site.blk(0.08, 0.015, 0.8, 'white', rpsX + dx, 0.065, 22.0));

        // Taman semak & bunga rendah di sisi kiri-kanan jalan masuk servis motor (depan Sayap Timur)
        [
            { cx: 18.95, len: 1.2 },
            { cx: 24.3, len: 4.1 },
        ].forEach((bed) => {
            site.blk(bed.len, 0.22, 0.85, 'soil', bed.cx, 0, 18.15);
            site.blk(bed.len + 0.12, 0.26, 0.1, 'concrete', bed.cx, 0, 18.6);
            const flowers = ['flowerRed', 'flowerPink', 'flowerYellow', 'flowerWhite'];
            for (let fx = bed.cx - bed.len / 2 + 0.35; fx <= bed.cx + bed.len / 2 - 0.25; fx += 0.65) {
                site.sph(0.26 + r() * 0.1, r() > 0.5 ? 'foliage' : 'foliageLight', fx, 0.4, 18.15 + (r() - 0.5) * 0.25, 1, 0.78, 1, 7);
                for (let k = 0; k < 2; k++) {
                    site.sph(0.06, flowers[(r() * 4) | 0], fx + (r() - 0.5) * 0.35, 0.56 + r() * 0.08, 18.15 + (r() - 0.5) * 0.25, 1, 1, 1, 5);
                }
            }
        });

        // Gerbang utama (z = 17.7, sejajar pagar depan)
        [-3.95, 3.95].forEach((gx) => {
            site.blk(0.95, 4.2, 0.95, 'yellow', gx, 0, fenceZ);
            site.blk(0.26, 3.4, 0.98, 'stone', gx, 0.4, fenceZ);
            site.blk(1.1, 0.16, 1.1, 'blue', gx, 4.2, fenceZ);
            site.sph(0.2, 'lamp', gx, 4.55, fenceZ, 1, 1, 1, 8);
        });
        site.blk(9.0, 0.72, 0.75, 'yellow', 0, 3.5, fenceZ);
        [-2.85, 2.85].forEach((gx) => {
            site.blk(2.3, 2.0, 0.08, 'frame', gx, 0.2, fenceZ - 0.35);
            for (let i = 0; i <= 10; i++) {
                site.blk(0.04, 2.0, 0.1, 'rail', gx - 1.15 + i * 0.23, 0.2, fenceZ - 0.35);
            }
            site.blk(2.3, 0.05, 0.1, 'rail', gx, 1.0, fenceZ - 0.35);
        });
        const gateSign = C.signMesh(
            { w: 1024, h: 96, bg: '#e9f3dc', border: '#f6dc2a', bw: 8, lines: [{ t: 'SMK NU TASIKMALAYA', s: 58, c: '#1b8a3c' }] },
            6.6,
            0.62,
            true,
        );
        gateSign.position.set(0, 3.86, fenceZ + 0.4);
        scene.add(gateSign);
        const gateSignBack = gateSign.clone();
        gateSignBack.rotation.y = PI;
        gateSignBack.position.set(0, 3.86, fenceZ - 0.4);
        scene.add(gateSignBack);

        // Pagar motif + planter (sisi barat penuh ke x=-27.1; sisi timur berhenti di x=18.0 agar fasad RPS TBSM terbuka ke jalan)
        const fenceProxyDefs = [];
        [-1, 1].forEach((s) => {
            const endX = s === -1 ? sideX : 18.0;
            const len = endX - 4.4;
            const cx = s * (4.4 + len / 2);
            fenceSection(site, cx, len, fenceZ);
            planter(site, cx, len, planterZ);
            fenceProxyDefs.push({ x: cx, w: len });
        });
        out.fenceProxyDefs = fenceProxyDefs;

        // Penutup sudut pagar timur ke dinding Sayap Timur (x=18.0, z=17.0..17.7)
        site.blk(0.42, 2.55, 0.75, 'stone', 18.0, 0, 17.35);
        site.blk(0.5, 0.12, 0.82, 'blue', 18.0, 2.55, 17.35);

        // Benteng tembok belakang & samping (0.5 m dari dinding bangunan)
        const backW = sideX * 2 + 0.4;
        site.blk(backW, 2.4, 0.4, 'wall', 0, 0, wallZ0);
        site.blk(backW + 0.4, 0.16, 0.6, 'blue', 0, 2.4, wallZ0);
        [-1, 1].forEach((s) => {
            const dLen = s === -1 ? siteDepth : eastDepth;
            const dCz = s === -1 ? siteCz : eastCz;
            site.blk(0.4, 2.4, dLen, 'wall', s * sideX, 0, dCz);
            site.blk(0.6, 0.16, dLen + 0.4, 'blue', s * sideX, 2.4, dCz);
        });
        // Penutup pendek benteng timur ke sudut tenggara Sayap Timur (x=26.4..27.1, z=17.0)
        site.blk(0.75, 2.4, 0.4, 'wall', 26.75, 0, 17.0);
        site.blk(0.82, 0.16, 0.52, 'blue', 26.75, 2.4, 17.0);
        for (let x = -27.1; x <= 27.11; x += 5.42) {
            site.blk(0.45, 2.55, 0.5, 'blue', x, 0, wallZ0);
        }
        for (let z = wallZ0; z <= fenceZ - 1.5; z += 5.7) {
            [-1, 1].forEach((s) => {
                if (s === 1 && z > 16.5) {
                    return;
                }
                site.blk(0.5, 2.55, 0.45, 'blue', s * sideX, 0, z);
            });
        }

        // Tiang bendera
        site.cyl(0.07, 0.1, 7.8, 10, 'white', 0, 3.9, -6.2);
        site.cyl(0.5, 0.58, 0.45, 8, 'white', 0, 0.22, -6.2);
        site.sph(0.13, 'yellow', 0, 7.85, -6.2, 1, 1, 1, 8);

        // Lampu jalan & taman
        [-26, -13, 13, 26].forEach((x) => lampPost(site, x, sidewalkZ + 0.9, 5.4));
        [-14.8, 14.8].forEach((x) => [-6, 6].forEach((z) => lampPost(site, x, z, 3.8)));

        // Bangku & tempat sampah
        [-9, 0, 9].forEach((x) => bench(site, x, 9.6, PI));
        [-9, 9].forEach((x) => bench(site, x, -8.9, 0));
        [-12, 12].forEach((x) => site.blk(0.45, 0.8, 0.45, 'bin', x, 0, 9.6));

        // Pohon (di luar benteng x=±27.1 / z=-22.2 & di tepi seberang jalan)
        [
            [-14.8, 3, 1.0], [14.8, 3, 1.05], [-14, -8.5, 1.1], [14, -8.5, 1.0],
            [-33, 13, 1.3], [-32, -6, 1.25], [-33, -23, 1.35], [33, 12, 1.3],
            [32, -8, 1.25], [33, -24, 1.4], [-20, -29, 1.3], [0, -30, 1.4],
            [20, -29, 1.3], [-32, 19.6, 1.15], [32, 19.6, 1.2],
            [-24, 33.5, 1.2], [24, 33.5, 1.25],
        ].forEach(([x, z, s]) => tree(site, x, z, s));

        // Motor parkir di sisi gerbang (tidak menghalangi akses teras Pos Satpam di bawah BK)
        for (let i = 0; i < 4; i++) {
            moto(site, 3.9, 14.8 - i * 1.05, PI / 2, i % 2 ? 'motoBlue' : 'motoRed');
        }
        for (let i = 0; i < 4; i++) {
            moto(site, -3.9, 14.8 - i * 1.05, -PI / 2, i % 2 ? 'motoYellow' : 'motoBlack');
        }

        // Planter kuning di kaki bangunan sisi halaman
        plantStrip(site, -13, -10.45, 9, 0);
        plantStrip(site, 13, -10.45, 9, 0);
        plantStrip(site, -15.9, 3, 13, PI / 2);
        plantStrip(site, 15.9, 3, 13, PI / 2);

        // Mobil parkir di tepi jalan
        car(site, -22, roadZ - 2.8, 0, 'carWhite');
        car(site, 14, roadZ - 2.8, 0, 'carYellow');
        car(site, 29, roadZ - 2.8, 0, 'carBlue');

        // Bendera berkibar
        const flagCanvas = document.createElement('canvas');
        flagCanvas.width = 64;
        flagCanvas.height = 40;
        const fg = flagCanvas.getContext('2d');
        fg.fillStyle = '#d91f26';
        fg.fillRect(0, 0, 64, 20);
        fg.fillStyle = '#ffffff';
        fg.fillRect(0, 20, 64, 20);
        const flagTex = new THREE.CanvasTexture(flagCanvas);
        flagTex.encoding = THREE.sRGBEncoding;
        const flag = new THREE.Mesh(
            new THREE.PlaneGeometry(1.9, 1.15, 12, 2),
            new THREE.MeshStandardMaterial({ map: flagTex, side: THREE.DoubleSide, roughness: 0.7 }),
        );
        flag.position.set(1.02, 7.0, -6.2);
        flag.castShadow = true;
        scene.add(flag);
        out.flag = flag;

        // Banner kuning sayap timur (ujung selatan)
        out.eastBanner = { x: 19.9, z: 17.0 };
    }

    /* --------------------------------------------------------------- Public */
    C.buildCampus = function (scene, data) {
        const out = {
            floorGroups: { 1: new THREE.Group(), 2: new THREE.Group(), 3: new THREE.Group() },
            interiorGroups: { 1: new THREE.Group(), 2: new THREE.Group(), 3: new THREE.Group() },
            roofGroups: {},
            proxies: [],
            plates: {},
            flag: null,
            buildingByCode: {},
        };
        (data.buildings || []).forEach((bd) => (out.buildingByCode[bd.code] = bd));
        [1, 2, 3].forEach((f) => {
            out.floorGroups[f].add(out.interiorGroups[f]);
            scene.add(out.floorGroups[f]);
        });

        const site = new C.Batch(null);
        const fb = { 1: new C.Batch('f1'), 2: new C.Batch('f2'), 3: new C.Batch('f3') };
        const ib = { 1: new C.Batch(null), 2: new C.Batch(null), 3: new C.Batch(null) };

        buildSite(site, scene, out);

        Object.keys(WINGS).forEach((code) => {
            const rooms = (data.rooms || []).filter((rm) => rm.building_code === code && rm.geometry);
            buildWing(WINGS[code], fb, out, rooms);
        });
        buildStairs(fb);

        // Banner sayap timur: papan hitam bergaris kuning vertikal dengan logo Tut Wuri Handayani
        const bx = out.eastBanner.x;
        const bz = out.eastBanner.z;
        fb[2].blk(3.5, 5.7, 0.2, 'black', bx, FH + 0.5, bz + 0.1);
        for (let i = 0; i < 12; i++) {
            const sx = bx - 1.54 + i * 0.28;
            fb[2].blk(0.15, 1.75, 0.26, 'yellow', sx, FH + 0.6, bz + 0.1);
            fb[2].blk(0.15, 1.0, 0.26, 'yellow', sx, FH + 5.05, bz + 0.1);
        }
        fb[2].blk(3.7, 0.12, 0.3, 'yellow', bx, FH + 0.5, bz + 0.1);
        fb[2].blk(3.7, 0.12, 0.3, 'yellow', bx, FH + 6.1, bz + 0.1);
        const banner = C.signMesh(
            {
                w: 512,
                h: 384,
                bg: '#0b0d10',
                logo: 'tutwuri',
                logoTop: true,
                lines: [
                    { t: 'SMKS NU', s: 58, c: '#f6dc2a' },
                    { t: 'Tasikmalaya', s: 50, c: '#f6dc2a' },
                ],
            },
            3.3,
            2.45,
        );
        banner.position.set(bx, FH + 4.55 - 1.65 + 0.9, bz + 0.25);
        out.floorGroups[2].add(banner);

        // Kanopi & spandrel biru Lantai 2 membungkus fasad selatan Sayap Timur di bawah banner & melindungi pintu servis RPS TBSM
        fb[2].blk(9.78, 0.04, 0.62, 'white', 21.69, 2.94, 17.31);
        fb[2].blk(9.78, 0.9, 0.62, 'blue', 21.69, 2.98, 17.31);

        // Pintu gerbang teralis servis motor masyarakat luar (RPS TBSM / R.06) di fasad selatan Sayap Timur
        const sdX = 20.85;
        const sdZ = 17.0;
        fb[1].blk(1.95, 2.68, 0.2, 'frame', sdX, 0.08, sdZ + 0.04);
        fb[1].blk(1.75, 2.58, 0.12, 'black', sdX, 0.08, sdZ + 0.05);
        // Daun bawah plat baja solid + rel pengunci tengah & atas
        fb[1].blk(1.72, 0.52, 0.16, 'rail', sdX, 0.1, sdZ + 0.08);
        fb[1].blk(1.72, 0.06, 0.14, 'rail', sdX, 1.34, sdZ + 0.09);
        fb[1].blk(1.72, 0.06, 0.14, 'rail', sdX, 2.58, sdZ + 0.09);
        // Dua bingkai pertemuan tengah & gagang kunci
        [-0.04, 0.04].forEach((dx) => fb[1].blk(0.045, 2.52, 0.16, 'rail', sdX + dx, 0.1, sdZ + 0.09));
        fb[1].blk(0.04, 0.22, 0.08, 'metal', sdX - 0.1, 1.15, sdZ + 0.15);
        fb[1].blk(0.04, 0.22, 0.08, 'metal', sdX + 0.1, 1.15, sdZ + 0.15);
        // 15 jeruji besi vertikal
        for (let i = 0; i < 15; i++) {
            const bxBar = 20.1 + i * (1.5 / 14);
            fb[1].blk(0.038, 1.96, 0.06, 'rail', bxBar, 0.62, sdZ + 0.11);
        }
        // Papan penanda kecil di atas pintu servis motor (tema merah-putih bengkel TBSM)
        const serviceSign = C.signMesh(
            {
                w: 512,
                h: 64,
                bg: '#b91c1c',
                border: '#ffffff',
                bw: 5,
                lines: [{ t: 'SERVIS MOTOR • RPS TBSM', s: 28, c: '#ffffff' }],
            },
            1.95,
            0.22,
        );
        serviceSign.position.set(sdX, 2.78, sdZ + 0.16);
        out.floorGroups[1].add(serviceSign);

        // Interior ruang
        if (C.buildInteriors) {
            C.buildInteriors(ib, data.rooms || []);
        }

        // Flush
        const siteGroup = new THREE.Group();
        scene.add(siteGroup);
        site.flush(siteGroup, { cast: true, receive: true });
        [1, 2, 3].forEach((f) => {
            fb[f].flush(out.floorGroups[f], { cast: true, receive: true });
            ib[f].flush(out.interiorGroups[f], { cast: false, receive: true });
        });

        // Atap limasan
        const roofCfg = {
            north: { cx: 0, cz: -16.95, w: 54.6, d: 10.9, y: FH * 2 + 0.2, h: 2.9, explode: 9.6 },
            west: { cx: -21.7, cz: 4.5, w: 11.6, d: 27.2, y: FH * 3, h: 3.3, explode: 14.4 },
            east: { cx: 21.7, cz: 4.5, w: 11.6, d: 27.2, y: FH * 3, h: 3.3, explode: 14.4 },
        };
        Object.keys(roofCfg).forEach((k) => {
            const rb = new C.Batch('roof');
            C.hipRoof(rb, roofCfg[k]);
            const g = new THREE.Group();
            rb.flush(g, { cast: true, receive: true });
            g.userData.explode = roofCfg[k].explode;
            scene.add(g);
            out.roofGroups[k] = g;
        });

        // Atap dak cor penutup stairwell sudut + instalasi toren air (ikut terangkat saat slice/exploded)
        const dakSlabBatch = new C.Batch('roof');
        const torenBatch = new C.Batch(null);
        buildStairDakAndToren(dakSlabBatch, torenBatch);
        const stairDakGroup = new THREE.Group();
        dakSlabBatch.flush(stairDakGroup, { cast: true, receive: true });
        torenBatch.flush(stairDakGroup, { cast: true, receive: true });
        stairDakGroup.userData.explode = 13.8;
        scene.add(stairDakGroup);
        out.roofGroups.stairDak = stairDakGroup;

        // Rencana atap kanopi penutup seluruh area lapangan tengah (tersembunyi default; tampil via ceklis "Pasang Kanopi")
        const canopyGroup = new THREE.Group();
        buildCourtyardCanopy(canopyGroup);
        canopyGroup.visible = false;
        canopyGroup.userData.explode = 15.2;
        scene.add(canopyGroup);
        out.canopyGroup = canopyGroup;

        // Proxy picking gedung (kotak transparan dari data database)
        const proxyMat = new THREE.MeshBasicMaterial({ visible: false });
        (data.buildings || []).forEach((bd) => {
            if (bd.code === 'PGR-001') {
                (out.fenceProxyDefs || []).forEach((fd) => {
                    const m = new THREE.Mesh(new THREE.BoxGeometry(fd.w, 2.55, 1.2), proxyMat);
                    m.position.set(fd.x, 1.28, out.fenceZ || 17.7);
                    m.userData.building = bd;
                    scene.add(m);
                    out.proxies.push(m);
                });
                return;
            }
            const m = new THREE.Mesh(new THREE.BoxGeometry(bd.size.w, bd.size.h, bd.size.d), proxyMat);
            m.position.set(bd.position.x, bd.position.y + bd.size.h / 2, bd.position.z);
            m.userData.building = bd;
            scene.add(m);
            out.proxies.push(m);
        });

        return out;
    };

    /** Tambahkan papan nama koridor jika ruang baru belum memiliki plate 3D. */
    C.ensureRoomPlate = function (built, room) {
        if (!built || !room || !room.geometry || built.plates[room.id]) {
            return null;
        }
        const spec = WINGS[room.building_code];
        const grp = built.floorGroups && built.floorGroups[room.floor];
        if (!spec || !grp) {
            return null;
        }
        const p = spec.toLocal(room.geometry.x, room.geometry.z);
        const y0 = (room.floor - 1) * FH;
        const frontZ = spec.key === 'frontE' && room.floor === 1 ? 2.6 + 0.06 : spec.depth / 2 + 0.075;
        const plateY = spec.key === 'frontE' && room.floor === 1 ? 2.25 : y0 + 2.72;
        const plate = C.roomPlate(room);
        plate.position.set(p.x, plateY, frontZ);
        plate.castShadow = false;
        plate.applyMatrix4(spec.frame);
        grp.add(plate);
        built.plates[room.id] = plate;
        return plate;
    };
})();
