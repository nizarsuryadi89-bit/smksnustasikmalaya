/**
 * Campus3D core: tekstur prosedural, registry material, dan Batch (penggabung geometri).
 * Seluruh detail kecil (balustrade, jendela, perabot, dll.) digabung per material
 * agar ribuan objek tetap ringan di GPU.
 */
(function () {
    'use strict';

    const C = (window.Campus3D = window.Campus3D || {});
    const V3 = THREE.Vector3;
    C.FH = 3.4; // tinggi per lantai (m)

    /* ------------------------------------------------------------------ RNG */
    function rngOf(seed) {
        let a = seed >>> 0;
        return function () {
            a = (a + 0x6d2b79f5) >>> 0;
            let t = a;
            t = Math.imul(t ^ (t >>> 15), t | 1);
            t ^= t + Math.imul(t ^ (t >>> 7), t | 61);
            return ((t ^ (t >>> 14)) >>> 0) / 4294967296;
        };
    }
    C.rngOf = rngOf;
    C.rnd = rngOf(20261219);

    function hashStr(s) {
        let h = 2166136261;
        for (let i = 0; i < s.length; i++) {
            h ^= s.charCodeAt(i);
            h = Math.imul(h, 16777619);
        }
        return h >>> 0;
    }

    /* ------------------------------------------------------------- Textures */
    function cv(w, h) {
        const c = document.createElement('canvas');
        c.width = w;
        c.height = h;
        return [c, c.getContext('2d')];
    }

    function speckle(g, w, h, n, cols, size, r) {
        for (let i = 0; i < n; i++) {
            g.fillStyle = cols[(r() * cols.length) | 0];
            const s = 1 + ((r() * size) | 0);
            g.fillRect(r() * w, r() * h, s, s);
        }
    }

    const GEN = {
        wall(r) {
            const [c, g] = cv(256, 256);
            g.fillStyle = '#a9e5e1';
            g.fillRect(0, 0, 256, 256);
            speckle(g, 256, 256, 2600, ['rgba(255,255,255,.10)', 'rgba(20,90,100,.06)', 'rgba(255,255,255,.05)'], 3, r);
            for (let i = 0; i < 14; i++) {
                const x = r() * 256;
                const w = 2 + r() * 6;
                const gr = g.createLinearGradient(0, 0, 0, 256);
                gr.addColorStop(0, 'rgba(30,80,90,0)');
                gr.addColorStop(1, 'rgba(30,80,90,.11)');
                g.fillStyle = gr;
                g.fillRect(x, 0, w, 256);
            }
            return c;
        },
        workshopWall(r) {
            const [c, g] = cv(256, 256);
            g.fillStyle = '#f6f8f9';
            g.fillRect(0, 0, 256, 256);
            speckle(g, 256, 256, 1400, ['rgba(200,210,216,.14)', 'rgba(255,255,255,.22)'], 2, r);
            return c;
        },
        roof(r) {
            const [c, g] = cv(256, 256);
            const rows = 8;
            const rh = 32;
            const tw = 16;
            for (let ro = 0; ro < rows; ro++) {
                const off = (ro % 2) * (tw / 2);
                for (let x = -tw; x < 256 + tw; x += tw) {
                    g.fillStyle = `hsl(${11 + r() * 7},${56 + r() * 10}%,${32 + r() * 10}%)`;
                    g.fillRect(x + off, ro * rh, tw, rh);
                    g.fillStyle = 'rgba(0,0,0,.32)';
                    g.fillRect(x + off, ro * rh, 1.6, rh);
                    g.fillStyle = 'rgba(255,210,170,.10)';
                    g.fillRect(x + off + 2.4, ro * rh, 2, rh);
                }
                const gr = g.createLinearGradient(0, ro * rh, 0, ro * rh + rh);
                gr.addColorStop(0, 'rgba(0,0,0,0)');
                gr.addColorStop(0.68, 'rgba(0,0,0,0)');
                gr.addColorStop(1, 'rgba(0,0,0,.48)');
                g.fillStyle = gr;
                g.fillRect(0, ro * rh, 256, rh);
            }
            speckle(g, 256, 256, 700, ['rgba(40,60,30,.18)', 'rgba(255,255,255,.07)'], 3, r);
            return c;
        },
        paver(r) {
            // paving 'basket weave' (bata terawang) 20x10 cm
            const [c, g] = cv(256, 256);
            g.fillStyle = '#5b6266';
            g.fillRect(0, 0, 256, 256);
            const cell = 32;
            for (let i = 0; i < 8; i++) {
                for (let j = 0; j < 8; j++) {
                    const horiz = (i + j) % 2 === 0;
                    for (let k = 0; k < 2; k++) {
                        g.fillStyle = `hsl(205,7%,${52 + r() * 20}%)`;
                        if (horiz) {
                            g.fillRect(i * cell + 1, j * cell + k * 16 + 1, 30, 14);
                        } else {
                            g.fillRect(i * cell + k * 16 + 1, j * cell + 1, 14, 30);
                        }
                    }
                }
            }
            return c;
        },
        railPanel() {
            // pagar balkon hitam: garis diagonal dua arah + belah ketupat (alpha cutout)
            const [c, g] = cv(512, 128);
            g.clearRect(0, 0, 512, 128);
            g.fillStyle = '#0d1217';
            g.strokeStyle = '#0d1217';
            g.fillRect(0, 0, 512, 8);
            g.fillRect(0, 120, 512, 8);
            g.lineWidth = 7;
            const split = 300;
            g.save();
            g.beginPath();
            g.rect(0, 8, split, 112);
            g.clip();
            for (let x = -128; x < split + 128; x += 22) {
                g.beginPath();
                g.moveTo(x, 128);
                g.lineTo(x + 128, 0);
                g.stroke();
            }
            g.restore();
            g.save();
            g.beginPath();
            g.rect(split, 8, 512 - split, 112);
            g.clip();
            for (let x = split - 128; x < 512 + 128; x += 22) {
                g.beginPath();
                g.moveTo(x, 0);
                g.lineTo(x + 128, 128);
                g.stroke();
            }
            g.restore();
            g.beginPath();
            g.moveTo(split, 36);
            g.lineTo(split + 36, 76);
            g.lineTo(split, 116);
            g.lineTo(split - 36, 76);
            g.closePath();
            g.fill();
            return c;
        },
        roster() {
            // blok roster/ventilasi motif kotak
            const [c, g] = cv(128, 128);
            g.fillStyle = '#cfd6d8';
            g.fillRect(0, 0, 128, 128);
            for (let i = 0; i < 4; i++) {
                for (let j = 0; j < 4; j++) {
                    g.fillStyle = '#9aa4a8';
                    g.fillRect(i * 32 + 2, j * 32 + 2, 28, 28);
                    g.fillStyle = '#e4e9ea';
                    g.fillRect(i * 32 + 5, j * 32 + 5, 22, 22);
                    g.fillStyle = '#2b3338';
                    g.fillRect(i * 32 + 11, j * 32 + 11, 10, 10);
                }
            }
            return c;
        },
        stone(r) {
            const [c, g] = cv(256, 256);
            g.fillStyle = '#b4b8b9';
            g.fillRect(0, 0, 256, 256);
            let y = 0;
            while (y < 256) {
                const h = Math.min(256 - y, 22 + ((r() * 18) | 0));
                let x = -r() * 30;
                while (x < 256) {
                    const w = 28 + ((r() * 44) | 0);
                    g.fillStyle = `hsl(${205 + r() * 20},${4 + r() * 6}%,${22 + r() * 20}%)`;
                    g.fillRect(x + 2, y + 2, w - 3, h - 3);
                    g.fillStyle = 'rgba(255,255,255,.07)';
                    g.fillRect(x + 2, y + 2, w - 3, 2);
                    x += w;
                }
                y += h;
            }
            speckle(g, 256, 256, 900, ['rgba(255,255,255,.08)', 'rgba(0,0,0,.14)'], 2, r);
            return c;
        },
        asphalt(r) {
            const [c, g] = cv(256, 256);
            g.fillStyle = '#2d3238';
            g.fillRect(0, 0, 256, 256);
            speckle(g, 256, 256, 6500, ['rgba(255,255,255,.06)', 'rgba(0,0,0,.14)', 'rgba(160,160,160,.09)'], 2, r);
            return c;
        },
        grass(r) {
            const [c, g] = cv(256, 256);
            g.fillStyle = '#5e9a43';
            g.fillRect(0, 0, 256, 256);
            for (let i = 0; i < 4200; i++) {
                g.strokeStyle = `hsl(${85 + r() * 25},${40 + r() * 22}%,${26 + r() * 22}%)`;
                const x = r() * 256;
                const y = r() * 256;
                g.beginPath();
                g.moveTo(x, y);
                g.lineTo(x + (r() - 0.5) * 3, y - 2 - r() * 4);
                g.stroke();
            }
            return c;
        },
        concrete(r) {
            const [c, g] = cv(256, 256);
            g.fillStyle = '#c6cacc';
            g.fillRect(0, 0, 256, 256);
            speckle(g, 256, 256, 2400, ['rgba(255,255,255,.14)', 'rgba(0,0,0,.07)'], 2, r);
            g.fillStyle = 'rgba(60,60,60,.38)';
            g.fillRect(0, 0, 256, 2);
            g.fillRect(0, 0, 2, 256);
            g.fillRect(0, 127, 256, 2);
            g.fillRect(127, 0, 2, 256);
            return c;
        },
        lattice(r) {
            const [c, g] = cv(256, 256);
            g.fillStyle = '#f2d726';
            g.fillRect(0, 0, 256, 256);
            const cell = 64;
            for (let i = 0; i < 4; i++) {
                for (let j = 0; j < 4; j++) {
                    const cx = i * cell + cell / 2;
                    const cy = j * cell + cell / 2;
                    g.beginPath();
                    g.moveTo(cx, cy - 25);
                    g.lineTo(cx + 25, cy);
                    g.lineTo(cx, cy + 25);
                    g.lineTo(cx - 25, cy);
                    g.closePath();
                    g.fillStyle = 'rgba(70,52,0,.55)';
                    g.fill();
                    g.lineWidth = 3;
                    g.strokeStyle = '#b99a0c';
                    g.stroke();
                }
            }
            g.strokeStyle = 'rgba(150,120,0,.7)';
            g.lineWidth = 3;
            for (let i = 0; i <= 4; i++) {
                g.strokeRect(i * cell - 1, 0, 2, 256);
                g.strokeRect(0, i * cell - 1, 256, 2);
            }
            return c;
        },
        wood(r) {
            const [c, g] = cv(128, 128);
            g.fillStyle = '#b98a56';
            g.fillRect(0, 0, 128, 128);
            for (let i = 0; i < 46; i++) {
                g.fillStyle = `rgba(90,55,20,${0.05 + r() * 0.12})`;
                g.fillRect(0, r() * 128, 128, 1 + r() * 2);
            }
            return c;
        },
        floorTile() {
            const [c, g] = cv(256, 256);
            g.fillStyle = '#d2d8d9';
            g.fillRect(0, 0, 256, 256);
            g.fillStyle = '#e4e8e9';
            g.fillRect(2, 2, 124, 124);
            g.fillRect(130, 130, 124, 124);
            g.fillStyle = '#dbe0e1';
            g.fillRect(130, 2, 124, 124);
            g.fillRect(2, 130, 124, 124);
            return c;
        },
        glass() {
            const [c, g] = cv(64, 128);
            const gr = g.createLinearGradient(0, 0, 0, 128);
            gr.addColorStop(0, '#9db8c6');
            gr.addColorStop(0.45, '#5d7886');
            gr.addColorStop(1, '#26404c');
            g.fillStyle = gr;
            g.fillRect(0, 0, 64, 128);
            g.fillStyle = 'rgba(255,255,255,.17)';
            g.beginPath();
            g.moveTo(0, 90);
            g.lineTo(30, 0);
            g.lineTo(46, 0);
            g.lineTo(0, 128);
            g.closePath();
            g.fill();
            return c;
        },
        yard() {
            // 28 x 18 m, 40 px / m
            const [c, g] = cv(1120, 720);
            for (let i = 0; i < 14; i++) {
                g.fillStyle = i % 2 ? '#4f9a46' : '#58a64d';
                g.fillRect(i * 80, 0, 80, 720);
            }
            const r = rngOf(77);
            speckle(g, 1120, 720, 9000, ['rgba(255,255,255,.05)', 'rgba(0,0,0,.06)'], 3, r);
            g.strokeStyle = 'rgba(255,255,255,.92)';
            g.lineWidth = 5;
            g.strokeRect(30, 30, 1060, 660);
            g.beginPath();
            g.moveTo(560, 30);
            g.lineTo(560, 690);
            g.stroke();
            g.beginPath();
            g.arc(560, 360, 90, 0, Math.PI * 2);
            g.stroke();
            g.beginPath();
            g.arc(560, 360, 6, 0, Math.PI * 2);
            g.fillStyle = '#fff';
            g.fill();
            g.strokeRect(30, 190, 160, 340);
            g.strokeRect(930, 190, 160, 340);
            g.strokeRect(30, 270, 70, 180);
            g.strokeRect(1020, 270, 70, 180);
            g.beginPath();
            g.arc(190, 360, 60, -Math.PI / 2.4, Math.PI / 2.4);
            g.stroke();
            g.beginPath();
            g.arc(930, 360, 60, Math.PI - Math.PI / 2.4, Math.PI + Math.PI / 2.4);
            g.stroke();
            return c;
        },
    };
    const NOREPEAT = { glass: 1, yard: 1, railPanel: 1 };
    const TEXCACHE = {};

    C.init = function (renderer) {
        C.maxAniso = Math.min(8, renderer.capabilities.getMaxAnisotropy());
    };

    C.tex = function (name) {
        if (TEXCACHE[name]) {
            return TEXCACHE[name];
        }
        const canvas = GEN[name](rngOf(hashStr(name)));
        const t = new THREE.CanvasTexture(canvas);
        if (!NOREPEAT[name]) {
            t.wrapS = t.wrapT = THREE.RepeatWrapping;
        }
        t.encoding = THREE.sRGBEncoding;
        t.anisotropy = C.maxAniso || 4;
        TEXCACHE[name] = t;
        return t;
    };

    /* ------------------------------------------------------------ Materials */
    // c=color r=roughness m=metalness map/T=tekstur + ukuran tile (m) e=emissive o=opacity ns=tanpa bayangan
    const DEFS = {
        wall: { c: 0xffffff, map: 'wall', T: 4, r: 0.9 },
        wallPlain: { c: 0xa9e5e1, r: 0.9 },
        wallDark: { c: 0x8fd6d3, r: 0.9 },
        workshopWall: { c: 0xffffff, map: 'workshopWall', T: 4, r: 0.88 },
        workshopRed: { c: 0xc81e1e, r: 0.48, m: 0.08 },
        blue: { c: 0x1799cf, r: 0.5, m: 0.1 },
        blueDark: { c: 0x0b6f9f, r: 0.6 },
        cyan: { c: 0x27bfdc, r: 0.5, m: 0.1 },
        yellow: { c: 0xf6dc2a, r: 0.5, m: 0.05 },
        black: { c: 0x15191e, r: 0.55, m: 0.25 },
        fascia: { c: 0x181b1f, r: 0.6 },
        frame: { c: 0x20272e, r: 0.45, m: 0.45 },
        glass: { c: 0xffffff, map: 'glass', T: 0, r: 0.1, m: 0.5 },
        white: { c: 0xf2f5f6, r: 0.7 },
        concrete: { c: 0xffffff, map: 'concrete', T: 2, r: 0.92 },
        roof: { c: 0xffffff, map: 'roof', T: 2, r: 0.8 },
        roofCap: { c: 0x7b2e18, r: 0.75 },
        lattice: { c: 0xffffff, map: 'lattice', T: 1.2, r: 0.6 },
        paver: { c: 0xffffff, map: 'paver', T: 1.6, r: 0.9 },
        stone: { c: 0xffffff, map: 'stone', T: 1.2, r: 0.92 },
        asphalt: { c: 0xffffff, map: 'asphalt', T: 4, r: 0.95 },
        grass: { c: 0xffffff, map: 'grass', T: 3, r: 0.98 },
        rail: { c: 0x10161c, r: 0.4, m: 0.6 },
        railPanel: { c: 0xffffff, map: 'railPanel', T: 0, r: 0.5, m: 0.2, at: 1 },
        roster: { c: 0xffffff, map: 'roster', T: 1.2, r: 0.8 },
        yellowLime: { c: 0xd5e21c, r: 0.6 },
        carWhite: { c: 0xf0f2f3, r: 0.25, m: 0.5 },
        carYellow: { c: 0xf2c21b, r: 0.25, m: 0.5 },
        carBlue: { c: 0x2748a8, r: 0.25, m: 0.5 },
        carGlass: { c: 0x141c24, r: 0.1, m: 0.7 },
        door: { c: 0x2b7eae, r: 0.5 },
        doorWood: { c: 0x6b4226, r: 0.6 },
        wood: { c: 0xffffff, map: 'wood', T: 1, r: 0.7 },
        woodDark: { c: 0x5a3a22, r: 0.7 },
        floorTile: { c: 0xffffff, map: 'floorTile', T: 2, r: 0.5 },
        partition: { c: 0xeef3f4, r: 0.9 },
        soil: { c: 0x524531, r: 0.96 },
        trunk: { c: 0x60432d, r: 0.92 },
        foliage: { c: 0x3f7a32, r: 0.9 },
        foliageLight: { c: 0x58963c, r: 0.88 },
        foliageDark: { c: 0x2d5f27, r: 0.9 },
        flowerRed: { c: 0xe0364a, r: 0.7 },
        flowerPink: { c: 0xf08ab3, r: 0.7 },
        flowerYellow: { c: 0xf7d83a, r: 0.7 },
        flowerWhite: { c: 0xfafafa, r: 0.7 },
        board: { c: 0xf8fafb, r: 0.35 },
        screen: { c: 0x0b1218, r: 0.2, m: 0.5 },
        screenOn: { c: 0x1d4f73, r: 0.2, e: 0x1e88c8, ei: 0.7 },
        metal: { c: 0xb9c3c8, r: 0.35, m: 0.8 },
        chrome: { c: 0xdfe6ea, r: 0.2, m: 0.9 },
        rubber: { c: 0x1b1d20, r: 0.9 },
        lamp: { c: 0xfff6d8, r: 0.4, e: 0xfff0c0, ei: 0.9, ns: 1 },
        led: { c: 0x22dd77, r: 0.4, e: 0x22dd77, ei: 1.0, ns: 1 },
        meshPanel: { c: 0x1e2c36, r: 0.5, m: 0.4, o: 0.72, ns: 1 },
        seatBlue: { c: 0x2f7fc1, r: 0.6 },
        seatGreen: { c: 0x2e9a5a, r: 0.6 },
        seatBlack: { c: 0x23272b, r: 0.6 },
        seatRed: { c: 0xc2382e, r: 0.6 },
        bookRed: { c: 0xc2382e, r: 0.7 },
        bookBlue: { c: 0x2f6fb3, r: 0.7 },
        bookGreen: { c: 0x2f8f4e, r: 0.7 },
        bookYellow: { c: 0xe3b72b, r: 0.7 },
        labTop: { c: 0x20262b, r: 0.3 },
        cardboard: { c: 0xb78a54, r: 0.85 },
        motoRed: { c: 0xc82b2b, r: 0.35, m: 0.4 },
        motoBlue: { c: 0x1c5aa6, r: 0.35, m: 0.4 },
        motoBlack: { c: 0x252d36, r: 0.35, m: 0.4 },
        motoYellow: { c: 0xd9a816, r: 0.35, m: 0.4 },
        sofa: { c: 0x2f8f6b, r: 0.8 },
        mattress: { c: 0xf4f7f8, r: 0.85 },
        sheet: { c: 0x74b9e0, r: 0.85 },
        red: { c: 0xb8322a, r: 0.5, m: 0.3 },
        bin: { c: 0x2f8f4e, r: 0.7 },
        concreteDark: { c: 0x7e868a, r: 0.9 },
        water: { c: 0x2b6fb0, r: 0.4, m: 0.3 },
        torenOrange: { c: 0xe86a17, r: 0.42, m: 0.08 },
        torenBlue: { c: 0x0f6cb6, r: 0.42, m: 0.08 },
        canopySheet: { c: 0xd9f2fb, r: 0.24, m: 0.08, o: 0.56, ds: 1, ns: 1 },
        canopySteel: { c: 0xdbe3e8, r: 0.36, m: 0.65 },
    };

    C.tileOf = (key) => (DEFS[key] && DEFS[key].T) || 0;
    C.shellByTag = {};
    const MATCACHE = {};

    C.mat = function (key, tag) {
        const id = (tag || 'p') + ':' + key;
        if (MATCACHE[id]) {
            return MATCACHE[id];
        }
        const d = DEFS[key];
        if (!d) {
            throw new Error('Material tidak dikenal: ' + key);
        }
        const m = new THREE.MeshStandardMaterial({ color: d.c, roughness: d.r !== undefined ? d.r : 0.8, metalness: d.m || 0 });
        if (d.map) {
            m.map = C.tex(d.map);
        }
        if (d.e !== undefined) {
            m.emissive = new THREE.Color(d.e);
            m.emissiveIntensity = d.ei || 1;
        }
        if (d.at) {
            m.alphaTest = 0.5;
            m.side = THREE.DoubleSide;
        }
        if (d.ds) {
            m.side = THREE.DoubleSide;
        }
        if (d.o !== undefined) {
            m.transparent = true;
            m.opacity = d.o;
            m.depthWrite = false;
        }
        m.userData.origOpacity = m.opacity;
        m.userData.origTransparent = m.transparent;
        m.userData.origDepthWrite = m.depthWrite;
        if (tag) {
            (C.shellByTag[tag] = C.shellByTag[tag] || []).push(m);
        }
        MATCACHE[id] = m;
        return m;
    };

    /** Atur opasitas semua material "kulit" sebuah tag. opacity=null => pulihkan. */
    C.setShellOpacity = function (tag, opacity) {
        (C.shellByTag[tag] || []).forEach((m) => {
            if (opacity === null) {
                m.opacity = m.userData.origOpacity;
                m.transparent = m.userData.origTransparent;
                m.depthWrite = m.userData.origDepthWrite;
            } else {
                m.transparent = true;
                m.opacity = Math.min(m.userData.origOpacity, opacity);
                m.depthWrite = false;
            }
            m.needsUpdate = true;
        });
    };

    /* ---------------------------------------------------------------- Batch */
    C.Batch = class {
        constructor(tag) {
            this.tag = tag || null;
            this.parts = {};
            this.m = new THREE.Matrix4();
            this.stack = [];
        }

        push(m) {
            this.stack.push(this.m.clone());
            this.m.multiply(m);
            return this;
        }

        at(x, y, z, ry) {
            return this.push(new THREE.Matrix4().makeRotationY(ry || 0).setPosition(x, y, z));
        }

        pop() {
            this.m = this.stack.pop();
            return this;
        }

        addGeo(geo, key, local) {
            const M = local ? this.m.clone().multiply(local) : this.m;
            const p = this.parts[key] || (this.parts[key] = { pos: [], nor: [], uv: [], idx: [], n: 0 });
            const pa = geo.attributes.position;
            const na = geo.attributes.normal;
            const ua = geo.attributes.uv;
            const nm = new THREE.Matrix3().getNormalMatrix(M);
            const v = new V3();
            const n = new V3();
            for (let i = 0; i < pa.count; i++) {
                v.fromBufferAttribute(pa, i).applyMatrix4(M);
                p.pos.push(v.x, v.y, v.z);
                n.fromBufferAttribute(na, i).applyMatrix3(nm).normalize();
                p.nor.push(n.x, n.y, n.z);
                p.uv.push(ua ? ua.getX(i) : 0, ua ? ua.getY(i) : 0);
            }
            if (geo.index) {
                for (let i = 0; i < geo.index.count; i++) {
                    p.idx.push(geo.index.getX(i) + p.n);
                }
            } else {
                for (let i = 0; i < pa.count; i++) {
                    p.idx.push(i + p.n);
                }
            }
            p.n += pa.count;
            geo.dispose();
        }

        /** Kotak berpusat di (x,y,z). */
        box(w, h, d, key, x, y, z, ry, rx, rz) {
            const g = new THREE.BoxGeometry(w, h, d);
            const T = C.tileOf(key);
            if (T) {
                const uv = g.attributes.uv;
                const f = [[d, h], [d, h], [w, d], [w, d], [w, h], [w, h]];
                for (let face = 0; face < 6; face++) {
                    for (let k = 0; k < 4; k++) {
                        const i = face * 4 + k;
                        uv.setXY(i, (uv.getX(i) * f[face][0]) / T, (uv.getY(i) * f[face][1]) / T);
                    }
                }
            }
            const m = new THREE.Matrix4().compose(
                new V3(x || 0, y || 0, z || 0),
                new THREE.Quaternion().setFromEuler(new THREE.Euler(rx || 0, ry || 0, rz || 0)),
                new V3(1, 1, 1),
            );
            this.addGeo(g, key, m);
        }

        /** Kotak dengan sisi bawah di y (pusat di x,z). */
        blk(w, h, d, key, x, y, z, ry) {
            this.box(w, h, d, key, x || 0, (y || 0) + h / 2, z || 0, ry || 0, 0, 0);
        }

        cyl(rt, rb, h, seg, key, x, y, z, rx, ry, rz) {
            const m = new THREE.Matrix4().compose(
                new V3(x || 0, y || 0, z || 0),
                new THREE.Quaternion().setFromEuler(new THREE.Euler(rx || 0, ry || 0, rz || 0)),
                new V3(1, 1, 1),
            );
            this.addGeo(new THREE.CylinderGeometry(rt, rb, h, seg || 10), key, m);
        }

        sph(r, key, x, y, z, sx, sy, sz, seg) {
            const m = new THREE.Matrix4().compose(
                new V3(x || 0, y || 0, z || 0),
                new THREE.Quaternion(),
                new V3(sx || 1, sy || 1, sz || 1),
            );
            this.addGeo(new THREE.SphereGeometry(r, seg || 8, Math.max(4, (seg || 8) - 2)), key, m);
        }

        dodeca(r, key, x, y, z, detail) {
            const m = new THREE.Matrix4().setPosition(x, y, z);
            this.addGeo(new THREE.DodecahedronGeometry(r, detail || 0), key, m);
        }

        /** Batang tipis dari p0 ke p1 (V3). */
        bar(p0, p1, t, key, th) {
            const dir = new V3().subVectors(p1, p0);
            const len = dir.length();
            const mid = new V3().addVectors(p0, p1).multiplyScalar(0.5);
            const q = new THREE.Quaternion().setFromUnitVectors(new V3(0, 0, 1), dir.clone().normalize());
            const m = new THREE.Matrix4().compose(mid, q, new V3(1, 1, 1));
            this.addGeo(new THREE.BoxGeometry(t, th || t, len), key, m);
        }

        /** Bidang miring (atap). UV berbasis meter dunia. */
        quad(p0, p1, p2, p3, key) {
            const T = C.tileOf(key) || 2;
            const n = new V3().subVectors(p1, p0).cross(new V3().subVectors(p3, p0)).normalize();
            const e1 = new V3().subVectors(p1, p0).normalize();
            const e2 = new V3().subVectors(p3, p0);
            e2.addScaledVector(e1, -e2.dot(e1)).normalize();
            const pts = [p0, p1, p2, p3];
            const pos = [];
            const uv = [];
            const nor = [];
            pts.forEach((p) => {
                pos.push(p.x, p.y, p.z);
                const d = new V3().subVectors(p, p0);
                uv.push(d.dot(e1) / T, d.dot(e2) / T);
            });
            const flip = n.y < 0;
            if (flip) {
                n.negate();
            }
            for (let i = 0; i < 4; i++) {
                nor.push(n.x, n.y, n.z);
            }
            const g = new THREE.BufferGeometry();
            g.setAttribute('position', new THREE.Float32BufferAttribute(pos, 3));
            g.setAttribute('normal', new THREE.Float32BufferAttribute(nor, 3));
            g.setAttribute('uv', new THREE.Float32BufferAttribute(uv, 2));
            g.setIndex(flip ? [0, 2, 1, 0, 3, 2] : [0, 1, 2, 0, 2, 3]);
            this.addGeo(g, key);
        }

        flush(parent, o) {
            o = o || {};
            const meshes = [];
            Object.keys(this.parts).forEach((key) => {
                const p = this.parts[key];
                const g = new THREE.BufferGeometry();
                g.setAttribute('position', new THREE.Float32BufferAttribute(p.pos, 3));
                g.setAttribute('normal', new THREE.Float32BufferAttribute(p.nor, 3));
                g.setAttribute('uv', new THREE.Float32BufferAttribute(p.uv, 2));
                g.setIndex(new THREE.BufferAttribute(p.n > 65535 ? new Uint32Array(p.idx) : new Uint16Array(p.idx), 1));
                const mesh = new THREE.Mesh(g, C.mat(key, this.tag));
                mesh.castShadow = o.cast !== false && !(DEFS[key] && DEFS[key].ns);
                mesh.receiveShadow = o.receive !== false;
                mesh.userData.matKey = key;
                parent.add(mesh);
                meshes.push(mesh);
            });
            this.parts = {};
            return meshes;
        }
    };

    /* ---------------------------------------------------------- Sign / logo */
    C.drawLogo = function (g, cx, cy, r) {
        g.save();
        g.beginPath();
        for (let i = 0; i < 5; i++) {
            const a = -Math.PI / 2 + (i * 2 * Math.PI) / 5;
            const x = cx + r * Math.cos(a);
            const y = cy + r * Math.sin(a);
            if (i) {
                g.lineTo(x, y);
            } else {
                g.moveTo(x, y);
            }
        }
        g.closePath();
        g.fillStyle = '#16923a';
        g.fill();
        g.lineWidth = r * 0.09;
        g.strokeStyle = '#f6dc2a';
        g.stroke();
        g.beginPath();
        g.arc(cx, cy + r * 0.06, r * 0.5, 0, Math.PI * 2);
        g.fillStyle = 'rgba(255,255,255,.92)';
        g.fill();
        g.fillStyle = '#16923a';
        g.font = `bold ${r * 0.52}px Arial, sans-serif`;
        g.textAlign = 'center';
        g.textBaseline = 'middle';
        g.fillText('NU', cx, cy + r * 0.08);
        g.restore();
    };

    function finishTex(canvas) {
        const t = new THREE.CanvasTexture(canvas);
        t.encoding = THREE.sRGBEncoding;
        t.anisotropy = C.maxAniso || 4;
        return t;
    }

    C.drawTutWuri = function (g, cx, cy, r) {
        g.save();
        g.beginPath();
        g.arc(cx, cy, r, 0, Math.PI * 2);
        g.fillStyle = '#1b5fb8';
        g.fill();
        g.lineWidth = r * 0.1;
        g.strokeStyle = '#ffffff';
        g.stroke();
        g.fillStyle = '#ffffff';
        g.beginPath();
        g.moveTo(cx - r * 0.6, cy + r * 0.1);
        g.lineTo(cx, cy + r * 0.35);
        g.lineTo(cx + r * 0.6, cy + r * 0.1);
        g.lineTo(cx + r * 0.6, cy + r * 0.45);
        g.lineTo(cx, cy + r * 0.62);
        g.lineTo(cx - r * 0.6, cy + r * 0.45);
        g.closePath();
        g.fill();
        g.fillStyle = '#f6dc2a';
        g.beginPath();
        g.moveTo(cx, cy - r * 0.6);
        g.lineTo(cx + r * 0.16, cy - r * 0.05);
        g.lineTo(cx - r * 0.16, cy - r * 0.05);
        g.closePath();
        g.fill();
        g.restore();
    };

    /** o: {w,h,bg,border,logo:true|'tutwuri',logoTop,lines:[{t,s,c,w}]} */
    C.signTexture = function (o) {
        const w = o.w || 512;
        const h = o.h || 128;
        const [c, g] = cv(w, h);
        g.fillStyle = o.bg || '#ffffff';
        g.fillRect(0, 0, w, h);
        if (o.border) {
            g.lineWidth = o.bw || 6;
            g.strokeStyle = o.border;
            g.strokeRect(g.lineWidth / 2, g.lineWidth / 2, w - g.lineWidth, h - g.lineWidth);
        }
        let x0 = w / 2;
        const total = o.lines.reduce((s, l) => s + l.s * 1.15, 0);
        let y = (h - total) / 2;
        const drawFn = o.logo === 'tutwuri' ? C.drawTutWuri : C.drawLogo;
        if (o.logo && o.logoTop) {
            const r = Math.min(w, h) * 0.17;
            drawFn(g, w / 2, r * 1.35, r);
            const startY = r * 2.9;
            y = startY + (h - startY - total) / 2;
        } else if (o.logo) {
            drawFn(g, h * 0.5, h / 2, h * 0.36);
            x0 = (h + w) / 2;
        }
        o.lines.forEach((l) => {
            g.font = `${l.w || 'bold'} ${l.s}px Arial, sans-serif`;
            g.fillStyle = l.c || '#000';
            g.textAlign = 'center';
            g.textBaseline = 'middle';
            g.fillText(l.t, x0, y + l.s * 0.575);
            y += l.s * 1.15;
        });
        return finishTex(c);
    };

    C.signMesh = function (o, wm, hm, double) {
        const mat = new THREE.MeshStandardMaterial({ map: C.signTexture(o), roughness: 0.45 });
        if (double) {
            mat.side = THREE.DoubleSide;
        }
        return new THREE.Mesh(new THREE.PlaneGeometry(wm, hm), mat);
    };

    function drawPlate(room) {
        const [c, g] = cv(256, 96);
        g.fillStyle = '#f7fafb';
        g.fillRect(0, 0, 256, 96);
        g.lineWidth = 6;
        g.strokeStyle = '#16923a';
        g.strokeRect(3, 3, 250, 90);
        g.fillStyle = '#0b2238';
        g.textAlign = 'center';
        g.textBaseline = 'middle';
        g.font = 'bold 40px Arial, sans-serif';
        g.fillText(room.code, 128, 32);
        let size = 20;
        g.font = `bold ${size}px Arial, sans-serif`;
        while (g.measureText(room.name).width > 232 && size > 11) {
            size -= 1;
            g.font = `bold ${size}px Arial, sans-serif`;
        }
        g.fillStyle = '#1b4f72';
        g.fillText(room.name, 128, 71);
        return c;
    }

    C.roomPlate = function (room) {
        const mat = new THREE.MeshStandardMaterial({ map: finishTex(drawPlate(room)), roughness: 0.4 });
        return new THREE.Mesh(new THREE.PlaneGeometry(1.0, 0.375), mat);
    };

    C.updateRoomPlate = function (mesh, room) {
        if (!mesh) {
            return;
        }
        if (mesh.material.map) {
            mesh.material.map.dispose();
        }
        mesh.material.map = finishTex(drawPlate(room));
        mesh.material.needsUpdate = true;
    };

    /* ------------------------------------------------------------------ Sky */
    C.makeSky = function (scene) {
        const [c, g] = cv(1024, 512);
        const gr = g.createLinearGradient(0, 0, 0, 512);
        gr.addColorStop(0, '#2d74b5');
        gr.addColorStop(0.25, '#4f9bd2');
        gr.addColorStop(0.45, '#9fcfe9');
        gr.addColorStop(0.5, '#d6eaf2');
        gr.addColorStop(1, '#e3eff1');
        g.fillStyle = gr;
        g.fillRect(0, 0, 1024, 512);
        const r = rngOf(4242);
        for (let k = 0; k < 40; k++) {
            const cx = r() * 1024;
            const cy = 70 + r() * 150;
            const puffs = 6 + ((r() * 7) | 0);
            for (let j = 0; j < puffs; j++) {
                const px = cx + (r() - 0.5) * 120;
                const py = cy + (r() - 0.5) * 22;
                const rad = 18 + r() * 34;
                const rg = g.createRadialGradient(px, py, 0, px, py, rad);
                rg.addColorStop(0, 'rgba(255,255,255,.62)');
                rg.addColorStop(1, 'rgba(255,255,255,0)');
                g.fillStyle = rg;
                g.save();
                g.translate(px, py);
                g.scale(1.7, 0.7);
                g.translate(-px, -py);
                g.beginPath();
                g.arc(px, py, rad, 0, Math.PI * 2);
                g.fill();
                g.restore();
            }
        }
        const t = finishTex(c);
        const dome = new THREE.Mesh(
            new THREE.SphereGeometry(450, 32, 16),
            new THREE.MeshBasicMaterial({ map: t, side: THREE.BackSide, fog: false, depthWrite: false }),
        );
        dome.renderOrder = -1;
        scene.add(dome);
        return dome;
    };
})();
