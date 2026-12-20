/**
 * Campus3D app: scene, kamera, interaksi, manajemen Sarana & Prasarana,
 * dan editor isi interior 3D yang tersinkronisasi langsung dengan API Laravel.
 */
(function () {
    'use strict';

    const C = window.Campus3D;
    const CFG = window.CAMPUS_CONFIG;
    const FH = C.FH;

    const CATEGORY_COLORS = {
        kelas: 0x38bdf8,
        praktik: 0xf59e0b,
        lab: 0xa78bfa,
        kantor: 0x34d399,
        layanan: 0x2dd4bf,
        fasilitas: 0x94a3b8,
        aula: 0xfb7185,
    };

    const CAMERA_PRESETS = {
        default: { pos: [0, 16, 52], target: [0, 4.5, 0] },
        gate: { pos: [0, 6.6, 41], target: [0, 5.0, 0] },
        front: { pos: [2, 10.5, 29], target: [0, 2.8, 13.8] },
        yard: { pos: [16, 22, 18], target: [0, 0.8, -1] },
        north: { pos: [0, 12, 8], target: [0, 5.2, -16.5] },
        west: { pos: [3, 15, 24], target: [-22, 5.2, 4.5] },
        east: { pos: [-3, 15, 24], target: [22, 5.2, 4.5] },
    };

    let scene;
    let camera;
    let renderer;
    let controls;
    let raycaster;
    let pointer;
    let built = null;
    let campusData = { buildings: [], rooms: [], summary: {} };
    let allFacilityItems = [];
    let roomMeshes = [];
    let labelSprites = [];
    let activeFloor = 'all';
    let activeMode = 'orbit';
    let activeDetailTab = 'info';
    let autoRotate = false;
    let showLabels = true;
    let showCanopy = false;
    let selectedItem = null;
    let camTween = null;
    let clock = null;
    let downPos = null;

    const viewport = document.getElementById('viewport');
    const $ = (id) => document.getElementById(id);

    function esc(v) {
        return String(v ?? '').replace(/[&<>"']/g, (ch) => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#39;',
        }[ch]));
    }

    function catalogOf(type) {
        return (C.ITEM_CATALOG || []).find((it) => it.type === type) || null;
    }

    function conditionLabel(cond) {
        if (cond === 'rusak_ringan') {
            return 'Rusak Ringan';
        }
        if (cond === 'rusak_berat') {
            return 'Rusak Berat';
        }
        return 'Baik';
    }

    function conditionBadgeClass(cond) {
        if (cond === 'rusak_berat') {
            return 'danger';
        }
        return cond === 'rusak_ringan' ? 'warn' : 'ok';
    }

    function statusBadgeClass(status) {
        if (status === 'aktif') {
            return 'ok';
        }
        return status === 'perbaikan' ? 'danger' : 'warn';
    }

    function toast(msg, isError) {
        const el = $('toast');
        el.textContent = msg;
        el.classList.toggle('error', Boolean(isError));
        el.classList.add('show');
        clearTimeout(el._t);
        el._t = setTimeout(() => el.classList.remove('show'), 2800);
    }

    async function apiJson(url, options) {
        const opts = Object.assign({}, options || {});
        opts.headers = Object.assign({
            Accept: 'application/json',
            'X-CSRF-TOKEN': CFG.csrf,
        }, opts.headers || {});
        if (opts.body && typeof opts.body !== 'string') {
            opts.headers['Content-Type'] = 'application/json';
            opts.body = JSON.stringify(opts.body);
        }
        const res = await fetch(url, opts);
        let json = {};
        try {
            json = await res.json();
        } catch (err) {
            json = {};
        }
        if (!res.ok) {
            const firstErr = json.errors ? Object.values(json.errors)[0] : null;
            const errMsg = Array.isArray(firstErr) ? firstErr[0] : (json.message || `Request gagal (${res.status}).`);
            throw new Error(errMsg);
        }
        return json;
    }

    function makeLabelSprite(text, x, y, z, color) {
        const c = document.createElement('canvas');
        const ctx = c.getContext('2d');
        ctx.font = 'bold 24px Inter, Arial, sans-serif';
        const w = Math.max(96, Math.ceil(ctx.measureText(text).width + 26));
        c.width = w;
        c.height = 46;
        ctx.fillStyle = 'rgba(8, 22, 34, 0.86)';
        ctx.strokeStyle = 'rgba(110, 218, 236, 0.45)';
        ctx.lineWidth = 2;
        ctx.beginPath();
        if (ctx.roundRect) {
            ctx.roundRect(1, 1, w - 2, 44, 10);
        } else {
            ctx.rect(1, 1, w - 2, 44);
        }
        ctx.fill();
        ctx.stroke();
        ctx.font = 'bold 22px Inter, Arial, sans-serif';
        ctx.fillStyle = color || '#7ee8f7';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.fillText(text, w / 2, 23);
        const tex = new THREE.CanvasTexture(c);
        const sprite = new THREE.Sprite(new THREE.SpriteMaterial({ map: tex, transparent: true, depthTest: false }));
        sprite.position.set(x, y, z);
        sprite.scale.set(w / 32, 1.4, 1);
        sprite.renderOrder = 10;
        sprite.visible = showLabels;
        labelSprites.push(sprite);
        scene.add(sprite);
    }

    /* -------------------------------------------------------- Room volumes */
    function buildRoomVolumes() {
        roomMeshes.forEach((m) => m.parent && m.parent.remove(m));
        roomMeshes = [];
        campusData.rooms.forEach((room) => {
            const g = room.geometry;
            const grp = built.floorGroups[room.floor];
            if (!g || !grp) {
                return;
            }
            const color = CATEGORY_COLORS[room.category] || 0x38bdf8;
            const mat = new THREE.MeshStandardMaterial({
                color,
                emissive: color,
                emissiveIntensity: 0.22,
                transparent: true,
                opacity: 0,
                roughness: 0.4,
                depthWrite: false,
            });
            const mesh = new THREE.Mesh(new THREE.BoxGeometry(g.w, g.h || 2.8, g.d), mat);
            mesh.position.set(g.x, (room.floor - 1) * FH + (g.h || 2.8) / 2 + 0.14, g.z);
            mesh.userData.room = room;
            grp.add(mesh);
            roomMeshes.push(mesh);
            const edges = new THREE.LineSegments(
                new THREE.EdgesGeometry(mesh.geometry),
                new THREE.LineBasicMaterial({ color: 0xe6fbff, transparent: true, opacity: 0 }),
            );
            edges.userData.isEdge = true;
            mesh.add(edges);
        });
        applyVisualState();
    }

    /* -------------------------------------------------------- Visual state */
    function applyVisualState() {
        if (!built) {
            return;
        }
        const isXray = activeMode === 'xray';
        const isExploded = activeMode === 'exploded';
        const sliceFloor = activeFloor === 'all' ? null : Number(activeFloor);

        [1, 2, 3].forEach((f) => {
            built.floorGroups[f].visible = sliceFloor === null || f <= sliceFloor;
            const translucent = isXray || (sliceFloor !== null && f === sliceFloor);
            C.setShellOpacity('f' + f, translucent ? (isXray ? 0.16 : 0.22) : null);
        });

        Object.keys(built.roofGroups).forEach((k) => {
            const g = built.roofGroups[k];
            g.visible = sliceFloor === null || (k === 'north' && sliceFloor === 3);
        });
        C.setShellOpacity('roof', isXray ? 0.1 : null);

        if (built.canopyGroup) {
            built.canopyGroup.visible = showCanopy && sliceFloor === null;
        }

        roomMeshes.forEach((m) => {
            const room = m.userData.room;
            const isActive = selectedItem && selectedItem.type === 'room' && selectedItem.data.id === room.id;
            const isSliceTop = sliceFloor !== null && room.floor === sliceFloor;
            const showVol = isXray || isExploded || isSliceTop || isActive;
            m.material.opacity = isActive ? 0.22 : isXray ? 0.26 : isExploded ? 0.24 : isSliceTop ? 0.12 : 0;
            m.material.emissiveIntensity = isActive ? 0.45 : 0.18;
            m.material.depthWrite = false;
            const edge = m.children.find((c) => c.userData.isEdge);
            if (edge) {
                edge.material.opacity = showVol ? (isActive ? 0.95 : 0.35) : 0;
            }
        });

        labelSprites.forEach((s) => {
            s.visible = showLabels;
        });
    }

    function updateExplodedOffsets() {
        const isExploded = activeMode === 'exploded';
        [1, 2, 3].forEach((f) => {
            const grp = built.floorGroups[f];
            const target = isExploded ? (f - 1) * 4.8 : 0;
            grp.position.y += (target - grp.position.y) * 0.12;
        });
        Object.keys(built.roofGroups).forEach((k) => {
            const g = built.roofGroups[k];
            const target = isExploded ? g.userData.explode : 0;
            g.position.y += (target - g.position.y) * 0.12;
        });
        if (built.canopyGroup) {
            const target = isExploded ? built.canopyGroup.userData.explode : 0;
            built.canopyGroup.position.y += (target - built.canopyGroup.position.y) * 0.12;
        }
    }

    function animateCamera(pos, target) {
        camTween = {
            startPos: camera.position.clone(),
            endPos: new THREE.Vector3(pos[0], pos[1], pos[2]),
            startTarget: controls.target.clone(),
            endTarget: new THREE.Vector3(target[0], target[1], target[2]),
            t: 0,
        };
    }

    function setActiveFloorUI(floorVal) {
        activeFloor = String(floorVal);
        document.querySelectorAll('[data-floor]').forEach((b) => {
            b.classList.toggle('active', b.dataset.floor === activeFloor);
        });
        applyVisualState();
        renderRoomList($('roomSearch').value);
    }

    function focusRoomInterior(room) {
        if (!room || !room.geometry) {
            return;
        }
        setActiveFloorUI(String(room.floor));
        const g = room.geometry;
        const spec = C.WINGS[room.building_code];
        const y = (room.floor - 1) * FH + 1.3;
        let off = [0, 9.5];
        if (spec) {
            const nx = Math.sin(spec.theta);
            const nz = Math.cos(spec.theta);
            off = [nx * 9.5, nz * 9.5];
        }
        animateCamera([g.x + off[0], y + 7.2, g.z + off[1]], [g.x, y, g.z]);
    }

    /* ----------------------------------------------------------- Summaries */
    function recomputeSummaryFromLocal() {
        const rooms = campusData.rooms || [];
        const buildings = campusData.buildings || [];
        let totalUnits = 0;
        let goodUnits = 0;
        let ringanUnits = 0;
        let beratUnits = 0;
        let itemsCount = 0;

        rooms.forEach((rm) => {
            const items = Array.isArray(rm.facility_items) ? rm.facility_items : [];
            itemsCount += items.length;
            items.forEach((it) => {
                const q = Number(it.quantity) || 0;
                totalUnits += q;
                if (it.condition === 'baik') {
                    goodUnits += q;
                } else if (it.condition === 'rusak_ringan') {
                    ringanUnits += q;
                } else if (it.condition === 'rusak_berat') {
                    beratUnits += q;
                }
            });
        });

        // Include building-only items (room_id === null) from allFacilityItems
        allFacilityItems.forEach((it) => {
            if (!it.room_id) {
                const q = Number(it.quantity) || 0;
                itemsCount += 1;
                totalUnits += q;
                if (it.condition === 'baik') {
                    goodUnits += q;
                } else if (it.condition === 'rusak_ringan') {
                    ringanUnits += q;
                } else if (it.condition === 'rusak_berat') {
                    beratUnits += q;
                }
            }
        });

        const summary = {
            buildings_count: buildings.filter((b) => b.category === 'bangunan' || b.category === 'layanan').length,
            rooms_count: rooms.length,
            total_capacity: rooms.reduce((s, r) => s + (Number(r.capacity) || 0), 0),
            facility_items_count: itemsCount,
            facility_units_total: totalUnits,
            by_condition: {
                baik: goodUnits,
                rusak_ringan: ringanUnits,
                rusak_berat: beratUnits,
            },
        };
        campusData.summary = summary;
        updateSummaryUI(summary);
    }

    function updateSummaryUI(summary) {
        if (!summary) {
            return;
        }
        $('statBuildings').textContent = summary.buildings_count ?? '—';
        $('statRooms').textContent = summary.rooms_count ?? '—';
        $('statCapacity').textContent = summary.total_capacity ?? '—';
        $('statSarpras').textContent = summary.facility_units_total ?? '0';

        $('kpiBuildings').textContent = summary.buildings_count ?? '—';
        $('kpiRooms').textContent = summary.rooms_count ?? '—';
        $('kpiUnits').textContent = summary.facility_units_total ?? '0';
        const cond = summary.by_condition || {};
        $('kpiGood').textContent = cond.baik ?? '0';
        $('kpiDamaged').textContent = (Number(cond.rusak_ringan) || 0) + (Number(cond.rusak_berat) || 0);
    }

    /* ----------------------------------------------------------- Dropdowns */
    function populateItemTypeSelect(selectEl) {
        const groups = {};
        (C.ITEM_CATALOG || []).forEach((it) => {
            (groups[it.group] = groups[it.group] || []).push(it);
        });
        selectEl.innerHTML = Object.keys(groups)
            .map((grp) => {
                const opts = groups[grp]
                    .map((it) => `<option value="${esc(it.type)}">${esc(it.icon)} ${esc(it.label)}</option>`)
                    .join('');
                return `<optgroup label="${esc(grp)}">${opts}</optgroup>`;
            })
            .join('');
    }

    function populateLocationSelectors() {
        const roomFilter = $('spRoomFilter');
        const prevFilter = roomFilter.value;
        const roomOpts = campusData.rooms
            .map((r) => `<option value="room:${r.id}">${esc(r.code)} — ${esc(r.name)} (L${r.floor})</option>`)
            .join('');
        const bldOpts = campusData.buildings
            .map((b) => `<option value="bld:${b.id}">${esc(b.code)} — ${esc(b.name)}</option>`)
            .join('');

        roomFilter.innerHTML = `<option value="">Semua Ruang / Gedung</option>`
            + `<optgroup label="Ruang Interior">${roomOpts}</optgroup>`
            + `<optgroup label="Gedung / Infrastruktur">${bldOpts}</optgroup>`;
        roomFilter.value = prevFilter;

        const targetSel = $('spFiTarget');
        const prevTarget = targetSel.value;
        targetSel.innerHTML = `<optgroup label="Ruang (Tampil di Interior 3D)">${roomOpts}</optgroup>`
            + `<optgroup label="Gedung / Area Luar">${bldOpts}</optgroup>`;
        if (prevTarget) {
            targetSel.value = prevTarget;
        }

        const nrBld = $('nrBuilding');
        const prevBld = nrBld.value;
        nrBld.innerHTML = campusData.buildings
            .filter((b) => b.category === 'bangunan' || b.category === 'layanan')
            .map((b) => `<option value="${b.id}">${esc(b.code)} — ${esc(b.name)}</option>`)
            .join('');
        if (prevBld) {
            nrBld.value = prevBld;
        }
    }

    /* ---------------------------------------------------- Left room search */
    function renderRoomList(query) {
        const list = $('roomResults');
        const q = (query || '').trim().toLowerCase();
        const filtered = campusData.rooms.filter((r) => {
            if (activeFloor !== 'all' && r.floor !== Number(activeFloor)) {
                return false;
            }
            if (!q) {
                return true;
            }
            return (
                r.code.toLowerCase().includes(q)
                || r.name.toLowerCase().includes(q)
                || (r.department || '').toLowerCase().includes(q)
                || r.category.toLowerCase().includes(q)
            );
        });
        if (!filtered.length) {
            list.innerHTML = '<div style="font-size:11px;color:#9eb8c8;padding:6px;">Tidak ada ruang cocok.</div>';
            return;
        }
        list.innerHTML = filtered
            .map((r) => {
                const act = selectedItem && selectedItem.type === 'room' && selectedItem.data.id === r.id;
                return `<button class="room-item ${act ? 'active' : ''}" data-room-id="${r.id}">
                    <span class="room-code">${esc(r.code)}</span>
                    <span class="room-name">${esc(r.name)}</span>
                    <span class="room-fl">L${r.floor}</span>
                </button>`;
            })
            .join('');
        list.querySelectorAll('.room-item').forEach((btn) => {
            btn.onclick = () => {
                const room = campusData.rooms.find((r) => r.id === Number(btn.dataset.roomId));
                if (room) {
                    selectRoom(room, true);
                }
            };
        });
    }

    /* --------------------------------------------------- Detail inspector */
    function setDetailTab(tab) {
        activeDetailTab = tab;
        document.querySelectorAll('[data-detail-tab]').forEach((b) => {
            b.classList.toggle('active', b.dataset.detailTab === tab);
        });
        $('detailTabInfo').style.display = tab === 'info' ? 'block' : 'none';
        $('detailTabInterior').style.display = tab === 'interior' ? 'block' : 'none';
    }

    function openRoomItemForm(room, item) {
        const form = $('facilityItemForm');
        form.classList.add('show');
        $('fiRoomId').value = room ? String(room.id) : '';
        $('fiBuildingId').value = room ? String(room.building_id) : '';
        if (item) {
            $('fiFormTitle').textContent = `Edit Sarana • ${item.code}`;
            $('fiId').value = String(item.id);
            $('fiItemType').value = item.item_type;
            $('fiName').value = item.name;
            $('fiCategory').value = item.category;
            $('fiBrand').value = item.brand || '';
            $('fiQty').value = item.quantity;
            $('fiUnit').value = item.unit || 'unit';
            $('fiCondition').value = item.condition;
            $('fiYear').value = item.acquisition_year ?? '';
            $('fiRender3d').checked = item.render_in_3d !== false;
            const pl = item.placement || {};
            $('fiZone').value = pl.zone || 'auto';
            $('fiOffsetX').value = pl.offset_x ?? 0;
            $('fiOffsetZ').value = pl.offset_z ?? 0;
            $('fiRotationY').value = pl.rotation_y ?? 0;
            $('fiNotes').value = item.notes || '';
        } else {
            $('fiFormTitle').textContent = `Input Isi Interior • ${room ? room.code : ''}`;
            $('fiId').value = '';
            const defaultType = room && room.category === 'lab' ? 'pc_workstation' : 'student_desk';
            $('fiItemType').value = defaultType;
            const meta = catalogOf(defaultType);
            $('fiName').value = meta ? meta.label : '';
            $('fiCategory').value = meta ? meta.category : 'meubelair';
            $('fiBrand').value = '';
            $('fiQty').value = 1;
            $('fiUnit').value = meta ? meta.unit : 'unit';
            $('fiCondition').value = 'baik';
            $('fiYear').value = new Date().getFullYear();
            $('fiRender3d').checked = true;
            $('fiZone').value = 'auto';
            $('fiOffsetX').value = 0;
            $('fiOffsetZ').value = 0;
            $('fiRotationY').value = 0;
            $('fiNotes').value = '';
        }
        form.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function renderRoomInteriorList(room) {
        const list = $('roomItemsList');
        const items = Array.isArray(room.facility_items) ? room.facility_items : [];
        $('roomInteriorCount').textContent = String(items.length);

        if (!items.length) {
            list.innerHTML = `<div class="empty-state">
                <div style="margin-bottom:8px;">Belum ada sarana / isi interior tercatat pada ruang ini.</div>
                <button type="button" id="emptyPresetBtn" class="btn-primary" style="font-size:11px;">✨ Isi Otomatis Sesuai Fungsi Ruang</button>
            </div>`;
            const emptyBtn = $('emptyPresetBtn');
            if (emptyBtn) {
                emptyBtn.onclick = () => applyRoomPreset(room, true);
            }
            return;
        }

        list.innerHTML = items.map((it) => {
            const meta = catalogOf(it.item_type);
            const icon = meta ? meta.icon : '📦';
            const zone = (it.placement && it.placement.zone) || 'auto';
            return `<div class="item-card" data-item-id="${it.id}">
                <div class="item-card-head">
                    <div>
                        <div class="item-card-title">${esc(icon)} ${esc(it.name)}</div>
                        <div class="item-card-meta">${esc(it.code)} • ${esc(it.category.replace('_', ' '))}${it.brand ? ` • ${esc(it.brand)}` : ''} • zona: ${esc(zone)}</div>
                    </div>
                    <span class="badge ${conditionBadgeClass(it.condition)}" style="font-size:9px;">${esc(conditionLabel(it.condition))}</span>
                </div>
                <div class="item-card-actions">
                    <div class="qty-stepper">
                        <button type="button" class="qty-btn" data-qty-delta="-1" data-item-id="${it.id}" title="Kurangi jumlah">−</button>
                        <span>${it.quantity} ${esc(it.unit || 'unit')}</span>
                        <button type="button" class="qty-btn" data-qty-delta="1" data-item-id="${it.id}" title="Tambah jumlah">+</button>
                    </div>
                    <div style="display:flex;gap:4px;">
                        <button type="button" class="mini-btn ${it.render_in_3d !== false ? 'on' : ''}" data-toggle-3d="${it.id}" title="Tampil/sembunyikan di 3D">3D</button>
                        <button type="button" class="mini-btn" data-edit-fi="${it.id}">Edit</button>
                        <button type="button" class="mini-btn danger" data-del-fi="${it.id}">Hapus</button>
                    </div>
                </div>
            </div>`;
        }).join('');

        list.querySelectorAll('[data-qty-delta]').forEach((btn) => {
            btn.onclick = () => {
                const it = items.find((x) => x.id === Number(btn.dataset.itemId));
                if (!it) {
                    return;
                }
                const nextQty = Math.max(1, Math.min(500, (Number(it.quantity) || 1) + Number(btn.dataset.qtyDelta)));
                if (nextQty === it.quantity) {
                    return;
                }
                quickPatchFacilityItem(room, it, { quantity: nextQty });
            };
        });
        list.querySelectorAll('[data-toggle-3d]').forEach((btn) => {
            btn.onclick = () => {
                const it = items.find((x) => x.id === Number(btn.dataset.toggle3d));
                if (it) {
                    quickPatchFacilityItem(room, it, { render_in_3d: !(it.render_in_3d !== false) });
                }
            };
        });
        list.querySelectorAll('[data-edit-fi]').forEach((btn) => {
            btn.onclick = () => {
                const it = items.find((x) => x.id === Number(btn.dataset.editFi));
                if (it) {
                    openRoomItemForm(room, it);
                }
            };
        });
        list.querySelectorAll('[data-del-fi]').forEach((btn) => {
            btn.onclick = () => {
                const it = items.find((x) => x.id === Number(btn.dataset.delFi));
                if (it) {
                    deleteFacilityItem(it);
                }
            };
        });
    }

    function selectRoom(room, focus, preferredTab) {
        selectedItem = { type: 'room', data: room };
        $('detailPanel').classList.add('show');
        $('detailHeader').textContent = `Detail Ruang • ${room.code}`;
        $('detailTitle').textContent = room.name;
        $('detailSub').textContent = `${room.building_name || 'Gedung'} • Lantai ${room.floor}`;
        $('detailBadges').innerHTML = `
            <span class="badge">${esc(room.category)}</span>
            ${room.department ? `<span class="badge">${esc(room.department)}</span>` : ''}
            <span class="badge ${statusBadgeClass(room.status)}">${esc(room.status.replace('_', ' '))}</span>`;
        $('detailMeta').innerHTML = `
            <div class="kv"><span>Kode Ruang</span><strong>${esc(room.code)}</strong></div>
            <div class="kv"><span>Lantai</span><strong>Lantai ${room.floor}</strong></div>
            <div class="kv"><span>Kapasitas</span><strong>${room.capacity ?? '—'} siswa</strong></div>
            <div class="kv"><span>Luas Area</span><strong>${room.area_sqm ? `${room.area_sqm} m²` : '—'}</strong></div>
            <div class="kv"><span>Item Interior 3D</span><strong>${Array.isArray(room.facility_items) ? room.facility_items.length : (room.facility_items_count ?? 0)} jenis</strong></div>`;
        $('detailDesc').textContent = room.description || 'Belum ada deskripsi ruang.';
        $('roomDetailTabs').style.display = 'grid';
        $('detailActions').style.display = 'flex';
        $('buildingActions').style.display = 'none';
        $('editRoomForm').classList.remove('show');
        $('editBuildingForm').classList.remove('show');
        $('facilityItemForm').classList.remove('show');

        $('fName').value = room.name;
        $('fCategory').value = room.category;
        $('fDept').value = room.department || '';
        $('fCapacity').value = room.capacity ?? '';
        $('fArea').value = room.area_sqm ?? '';
        $('fStatus').value = room.status;
        $('fDesc').value = room.description || '';

        renderRoomInteriorList(room);
        setDetailTab(preferredTab || activeDetailTab || 'info');
        renderRoomList($('roomSearch').value);
        applyVisualState();

        if (focus && room.geometry) {
            const g = room.geometry;
            const spec = C.WINGS[room.building_code];
            const y = (room.floor - 1) * FH + 1.8;
            let off = [0, 14];
            if (spec) {
                const nx = Math.sin(spec.theta);
                const nz = Math.cos(spec.theta);
                off = [nx * 15, nz * 15];
            }
            animateCamera([g.x + off[0], y + 8, g.z + off[1]], [g.x, y, g.z]);
        }
    }

    function selectBuilding(bld) {
        selectedItem = { type: 'building', data: bld };
        $('detailPanel').classList.add('show');
        $('detailHeader').textContent = `Aset Gedung • ${bld.code}`;
        $('detailTitle').textContent = bld.name;
        $('detailSub').textContent = `${bld.category.replace('_', ' ')} • ${bld.floors_count} lantai`;
        $('detailBadges').innerHTML = `
            <span class="badge">${esc(bld.category.replace('_', ' '))}</span>
            <span class="badge ${statusBadgeClass(bld.status)}">${esc(bld.status.replace('_', ' '))}</span>`;
        $('detailMeta').innerHTML = `
            <div class="kv"><span>Kode Aset</span><strong>${esc(bld.code)}</strong></div>
            <div class="kv"><span>Jumlah Lantai</span><strong>${bld.floors_count} lantai</strong></div>
            <div class="kv"><span>Ruang Terdata</span><strong>${bld.rooms_count ?? 0} ruang</strong></div>
            <div class="kv"><span>Sarana Terdata</span><strong>${bld.facility_items_count ?? 0} jenis</strong></div>`;
        $('detailDesc').textContent = bld.description || '';
        $('roomDetailTabs').style.display = 'none';
        setDetailTab('info');
        $('detailActions').style.display = 'none';
        $('buildingActions').style.display = 'flex';
        $('editRoomForm').classList.remove('show');
        $('editBuildingForm').classList.remove('show');
        $('bName').value = bld.name;
        $('bCategory').value = bld.category;
        $('bFloors').value = bld.floors_count;
        $('bStatus').value = bld.status;
        $('bDesc').value = bld.description || '';
        applyVisualState();
    }

    /* -------------------------------------------------------- Live sync 3D */
    function syncRoomItemInMemory(item, mode) {
        const room = campusData.rooms.find((r) => r.id === Number(item.room_id));
        if (room) {
            if (!Array.isArray(room.facility_items)) {
                room.facility_items = [];
            }
            if (mode === 'delete') {
                room.facility_items = room.facility_items.filter((x) => x.id !== item.id);
            } else {
                const idx = room.facility_items.findIndex((x) => x.id === item.id);
                if (idx === -1) {
                    room.facility_items.push(item);
                } else {
                    room.facility_items[idx] = item;
                }
            }
            room.facility_items_count = room.facility_items.length;
            C.rebuildFloorInterior(built, room.floor, campusData.rooms);
        }

        if (mode === 'delete') {
            allFacilityItems = allFacilityItems.filter((x) => x.id !== item.id);
        } else {
            const gi = allFacilityItems.findIndex((x) => x.id === item.id);
            if (gi === -1) {
                allFacilityItems.push(item);
            } else {
                allFacilityItems[gi] = item;
            }
        }

        if (selectedItem && selectedItem.type === 'room' && room && selectedItem.data.id === room.id) {
            renderRoomInteriorList(room);
            $('detailMeta').querySelectorAll('.kv strong')[4].textContent = `${room.facility_items.length} jenis`;
        }
        recomputeSummaryFromLocal();
    }

    async function quickPatchFacilityItem(room, item, payload) {
        try {
            const json = await apiJson(`${CFG.facilityItemsUrl}/${item.id}`, {
                method: 'PATCH',
                body: payload,
            });
            syncRoomItemInMemory(json.data, 'update');
            renderSarprasTables();
            toast('Perubahan sarana diterapkan ke 3D.');
        } catch (err) {
            toast(err.message, true);
        }
    }

    async function deleteFacilityItem(item) {
        if (!window.confirm(`Hapus sarana "${item.name}" (${item.code})?`)) {
            return;
        }
        try {
            await apiJson(`${CFG.facilityItemsUrl}/${item.id}`, { method: 'DELETE' });
            syncRoomItemInMemory(item, 'delete');
            renderSarprasTables();
            toast('Sarana dihapus & interior 3D diperbarui.');
        } catch (err) {
            toast(err.message, true);
        }
    }

    async function applyRoomPreset(room, replace) {
        try {
            const json = await apiJson(`${CFG.roomBase}/${room.id}/facility-preset`, {
                method: 'POST',
                body: { replace: Boolean(replace) },
            });
            const updatedRoom = json.data;
            const idx = campusData.rooms.findIndex((r) => r.id === updatedRoom.id);
            if (idx !== -1) {
                campusData.rooms[idx] = updatedRoom;
            }
            await refreshFacilityItems();
            C.rebuildFloorInterior(built, updatedRoom.floor, campusData.rooms);
            selectRoom(updatedRoom, false, 'interior');
            focusRoomInterior(updatedRoom);
            renderSarprasTables();
            recomputeSummaryFromLocal();
            toast('Isi interior default diterapkan ke 3D.');
        } catch (err) {
            toast(err.message, true);
        }
    }

    /* ------------------------------------------------------- Sarpras Modal */
    async function refreshFacilityItems() {
        const json = await apiJson(CFG.facilityItemsUrl);
        allFacilityItems = json.data || [];
        return allFacilityItems;
    }

    function openSarprasModal(tab, prefill) {
        $('sarprasModal').classList.add('show');
        populateLocationSelectors();
        setSarprasTab(tab || 'items');
        refreshFacilityItems()
            .then(() => {
                recomputeSummaryFromLocal();
                renderSarprasTables();
                if (prefill && prefill.newRoomBuildingId) {
                    $('spRoomForm').classList.add('show');
                    $('nrBuilding').value = String(prefill.newRoomBuildingId);
                }
            })
            .catch((err) => toast(err.message, true));
    }

    function setSarprasTab(tab) {
        document.querySelectorAll('[data-sarpras-tab]').forEach((b) => {
            b.classList.toggle('active', b.dataset.sarprasTab === tab);
        });
        $('sarprasTabItems').classList.toggle('show', tab === 'items');
        $('sarprasTabRooms').classList.toggle('show', tab === 'rooms');
        $('sarprasTabBuildings').classList.toggle('show', tab === 'buildings');
    }

    function renderSarprasTables() {
        // 1. Facility items table
        const q = ($('spSearch').value || '').trim().toLowerCase();
        const loc = $('spRoomFilter').value;
        const cat = $('spCategoryFilter').value;
        const cond = $('spConditionFilter').value;

        const filteredItems = allFacilityItems.filter((it) => {
            if (loc.startsWith('room:') && Number(it.room_id) !== Number(loc.slice(5))) {
                return false;
            }
            if (loc.startsWith('bld:') && Number(it.building_id) !== Number(loc.slice(4))) {
                return false;
            }
            if (cat && it.category !== cat) {
                return false;
            }
            if (cond && it.condition !== cond) {
                return false;
            }
            if (q) {
                const hay = `${it.code} ${it.name} ${it.brand || ''} ${it.item_type} ${it.room_code || ''} ${it.room_name || ''}`.toLowerCase();
                if (!hay.includes(q)) {
                    return false;
                }
            }
            return true;
        });

        const tbody = $('spItemsTable');
        if (!filteredItems.length) {
            tbody.innerHTML = '<tr><td colspan="8" style="text-align:center;color:var(--muted);padding:18px;">Tidak ada data sarana sesuai filter.</td></tr>';
        } else {
            tbody.innerHTML = filteredItems.map((it) => {
                const meta = catalogOf(it.item_type);
                const locLabel = it.room_code
                    ? `${it.room_code} • ${it.room_name} (L${it.room_floor || ''})`
                    : `${it.building_code || '—'} • ${it.building_name || ''}`;
                return `<tr>
                    <td><strong style="color:#5ee2f3;">${esc(it.code)}</strong></td>
                    <td><strong>${esc(meta ? meta.icon : '📦')} ${esc(it.name)}</strong><div style="font-size:10px;color:var(--muted);">${esc(meta ? meta.label : it.item_type)}${it.brand ? ` • ${esc(it.brand)}` : ''}</div></td>
                    <td>${esc(locLabel)}</td>
                    <td>${esc(it.category.replace('_', ' '))}</td>
                    <td><strong>${it.quantity}</strong> ${esc(it.unit || 'unit')}</td>
                    <td><span class="badge ${conditionBadgeClass(it.condition)}" style="font-size:9.5px;">${esc(conditionLabel(it.condition))}</span></td>
                    <td>${it.render_in_3d !== false ? '<span class="badge ok" style="font-size:9px;">Tampil</span>' : '<span class="badge" style="font-size:9px;opacity:0.6;">Sembunyi</span>'}</td>
                    <td style="white-space:nowrap;">
                        ${it.room_id ? `<button type="button" class="mini-btn" data-sp-view-room="${it.room_id}">3D</button>` : ''}
                        <button type="button" class="mini-btn" data-sp-edit="${it.id}">Edit</button>
                        <button type="button" class="mini-btn danger" data-sp-del="${it.id}">Hapus</button>
                    </td>
                </tr>`;
            }).join('');

            tbody.querySelectorAll('[data-sp-view-room]').forEach((btn) => {
                btn.onclick = () => {
                    const room = campusData.rooms.find((r) => r.id === Number(btn.dataset.spViewRoom));
                    if (room) {
                        $('sarprasModal').classList.remove('show');
                        selectRoom(room, false, 'interior');
                        focusRoomInterior(room);
                    }
                };
            });
            tbody.querySelectorAll('[data-sp-edit]').forEach((btn) => {
                btn.onclick = () => {
                    const it = allFacilityItems.find((x) => x.id === Number(btn.dataset.spEdit));
                    if (!it) {
                        return;
                    }
                    $('spItemForm').classList.add('show');
                    $('spItemFormTitle').textContent = `Edit Sarana • ${it.code}`;
                    $('spFiId').value = String(it.id);
                    $('spFiTarget').value = it.room_id ? `room:${it.room_id}` : `bld:${it.building_id}`;
                    $('spFiType').value = it.item_type;
                    $('spFiName').value = it.name;
                    $('spFiCategory').value = it.category;
                    $('spFiBrand').value = it.brand || '';
                    $('spFiQty').value = it.quantity;
                    $('spFiUnit').value = it.unit || 'unit';
                    $('spFiCondition').value = it.condition;
                    $('spFiYear').value = it.acquisition_year ?? '';
                    $('spFiZone').value = (it.placement && it.placement.zone) || 'auto';
                    $('spFiNotes').value = it.notes || '';
                    $('spFiRender3d').checked = it.render_in_3d !== false;
                };
            });
            tbody.querySelectorAll('[data-sp-del]').forEach((btn) => {
                btn.onclick = () => {
                    const it = allFacilityItems.find((x) => x.id === Number(btn.dataset.spDel));
                    if (it) {
                        deleteFacilityItem(it);
                    }
                };
            });
        }

        // 2. Rooms table
        const rtbody = $('spRoomsTable');
        rtbody.innerHTML = campusData.rooms.map((rm) => {
            const count = Array.isArray(rm.facility_items) ? rm.facility_items.length : (rm.facility_items_count ?? 0);
            return `<tr>
                <td><strong style="color:#5ee2f3;">${esc(rm.code)}</strong></td>
                <td><strong>${esc(rm.name)}</strong></td>
                <td>${esc(rm.building_code || '—')}</td>
                <td>L${rm.floor}</td>
                <td>${esc(rm.category)}</td>
                <td>${rm.capacity ?? '—'}</td>
                <td>${count} jenis</td>
                <td><span class="badge ${statusBadgeClass(rm.status)}" style="font-size:9.5px;">${esc(rm.status.replace('_', ' '))}</span></td>
                <td><button type="button" class="mini-btn" data-sp-open-room="${rm.id}">Interior 3D</button></td>
            </tr>`;
        }).join('');
        rtbody.querySelectorAll('[data-sp-open-room]').forEach((btn) => {
            btn.onclick = () => {
                const room = campusData.rooms.find((r) => r.id === Number(btn.dataset.spOpenRoom));
                if (room) {
                    $('sarprasModal').classList.remove('show');
                    selectRoom(room, false, 'interior');
                    focusRoomInterior(room);
                }
            };
        });

        // 3. Buildings table
        const btbody = $('spBuildingsTable');
        btbody.innerHTML = campusData.buildings.map((bd) => `<tr>
            <td><strong style="color:#5ee2f3;">${esc(bd.code)}</strong></td>
            <td><strong>${esc(bd.name)}</strong></td>
            <td>${esc(bd.category.replace('_', ' '))}</td>
            <td>${bd.floors_count}</td>
            <td>${bd.rooms_count ?? 0}</td>
            <td>${bd.facility_items_count ?? 0}</td>
            <td><span class="badge ${statusBadgeClass(bd.status)}" style="font-size:9.5px;">${esc(bd.status.replace('_', ' '))}</span></td>
            <td><button type="button" class="mini-btn" data-sp-edit-bld="${bd.id}">Edit / Fokus</button></td>
        </tr>`).join('');
        btbody.querySelectorAll('[data-sp-edit-bld]').forEach((btn) => {
            btn.onclick = () => {
                const bd = campusData.buildings.find((b) => b.id === Number(btn.dataset.spEditBld));
                if (bd) {
                    $('sarprasModal').classList.remove('show');
                    selectBuilding(bd);
                    $('editBuildingForm').classList.add('show');
                    if (bd.meta && bd.meta.camera) {
                        animateCamera(bd.meta.camera.pos, bd.meta.camera.target);
                    }
                }
            };
        });
    }

    /* --------------------------------------------------------- Interaction */
    function pick(e) {
        pointer.x = (e.clientX / window.innerWidth) * 2 - 1;
        pointer.y = -(e.clientY / window.innerHeight) * 2 + 1;
        raycaster.setFromCamera(pointer, camera);

        if (activeMode !== 'orbit' || activeFloor !== 'all') {
            const visibleRooms = roomMeshes.filter((m) => m.parent && m.parent.visible);
            const hits = raycaster.intersectObjects(visibleRooms, false);
            if (hits.length) {
                selectRoom(hits[0].object.userData.room, false);
                return;
            }
        }
        const bHits = raycaster.intersectObjects(built.proxies, false);
        if (bHits.length && bHits[0].object.userData.building) {
            selectBuilding(bHits[0].object.userData.building);
        }
    }

    async function loadCampusData() {
        campusData = await apiJson(CFG.campusUrl);
        updateSummaryUI(campusData.summary);
    }

    /* --------------------------------------------------------------- Scene */
    function initScene() {
        if (!window.THREE || !THREE.OrbitControls) {
            throw new Error('Library Three.js atau OrbitControls gagal dimuat.');
        }
        scene = new THREE.Scene();
        scene.fog = new THREE.Fog(0xd6e8ef, 90, 230);

        camera = new THREE.PerspectiveCamera(40, window.innerWidth / window.innerHeight, 0.4, 1200);
        camera.position.set(...CAMERA_PRESETS.gate.pos);

        renderer = new THREE.WebGLRenderer({ antialias: true });
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        renderer.setSize(window.innerWidth, window.innerHeight);
        renderer.shadowMap.enabled = true;
        renderer.shadowMap.type = THREE.PCFSoftShadowMap;
        renderer.outputEncoding = THREE.sRGBEncoding;
        viewport.appendChild(renderer.domElement);
        C.init(renderer);
        C.makeSky(scene);

        controls = new THREE.OrbitControls(camera, renderer.domElement);
        controls.target.set(...CAMERA_PRESETS.gate.target);
        controls.enableDamping = true;
        controls.dampingFactor = 0.07;
        controls.maxPolarAngle = Math.PI * 0.488;
        controls.minDistance = 5;
        controls.maxDistance = 150;
        controls.update();

        scene.add(new THREE.HemisphereLight(0xf0f9ff, 0x627c53, 0.95));
        const sun = new THREE.DirectionalLight(0xfff4de, 1.3);
        sun.position.set(-34, 52, 40);
        sun.castShadow = true;
        sun.shadow.mapSize.set(4096, 4096);
        sun.shadow.camera.left = -58;
        sun.shadow.camera.right = 58;
        sun.shadow.camera.top = 58;
        sun.shadow.camera.bottom = -58;
        sun.shadow.camera.near = 5;
        sun.shadow.camera.far = 160;
        sun.shadow.bias = -0.0004;
        sun.shadow.normalBias = 0.04;
        scene.add(sun);
        const fill = new THREE.DirectionalLight(0xc2e6f5, 0.35);
        fill.position.set(35, 18, -28);
        scene.add(fill);

        raycaster = new THREE.Raycaster();
        pointer = new THREE.Vector2();

        built = C.buildCampus(scene, campusData);

        makeLabelSprite('SAYAP UTARA (LT. 1–2)', 0, FH * 2 + 6.5, -16.9);
        makeLabelSprite('SAYAP BARAT (LT. 1–3)', -22, FH * 3 + 5.2, 4.5);
        makeLabelSprite('SAYAP TIMUR (LT. 1–3)', 22, FH * 3 + 5.2, 4.5);
        makeLabelSprite('GERBANG UTAMA', 0, 6.0, 17.7, '#fde047');
        makeLabelSprite('RUANG UKS', -10.5, 4.4, 14.2, '#6ee7b7');
        makeLabelSprite('POS SATPAM • PIKET • BP/BK', 10.2, 8.2, 14.2, '#6ee7b7');
        makeLabelSprite('JALAN ARGASARI', 0, 1.6, 26.2, '#e2f4fa');

        buildRoomVolumes();
        renderRoomList('');

        window.addEventListener('resize', () => {
            camera.aspect = window.innerWidth / window.innerHeight;
            camera.updateProjectionMatrix();
            renderer.setSize(window.innerWidth, window.innerHeight);
        });
        renderer.domElement.addEventListener('pointerdown', (e) => {
            downPos = { x: e.clientX, y: e.clientY };
        });
        renderer.domElement.addEventListener('pointerup', (e) => {
            if (downPos && Math.hypot(e.clientX - downPos.x, e.clientY - downPos.y) < 5) {
                pick(e);
            }
            downPos = null;
        });
    }

    function animate() {
        requestAnimationFrame(animate);
        if (!clock) {
            clock = new THREE.Clock();
        }
        const t = clock.getElapsedTime();

        if (built.flag) {
            const pos = built.flag.geometry.attributes.position;
            for (let i = 0; i < pos.count; i++) {
                const x = pos.getX(i);
                pos.setZ(i, Math.sin(x * 2.8 - t * 4.5) * 0.1 * ((x + 0.95) / 1.9));
            }
            pos.needsUpdate = true;
        }

        if (camTween) {
            camTween.t = Math.min(1, camTween.t + 0.035);
            const ease = 1 - Math.pow(1 - camTween.t, 3);
            camera.position.lerpVectors(camTween.startPos, camTween.endPos, ease);
            controls.target.lerpVectors(camTween.startTarget, camTween.endTarget, ease);
            if (camTween.t >= 1) {
                camTween = null;
            }
        }

        updateExplodedOffsets();
        controls.autoRotate = autoRotate;
        controls.autoRotateSpeed = 0.65;
        controls.update();
        renderer.render(scene, camera);
    }

    /* ------------------------------------------------------------------ UI */
    function bindUI() {
        populateItemTypeSelect($('fiItemType'));
        populateItemTypeSelect($('spFiType'));
        populateLocationSelectors();

        $('fiItemType').addEventListener('change', (e) => {
            const meta = catalogOf(e.target.value);
            if (meta && !$('fiId').value) {
                $('fiName').value = meta.label;
                $('fiCategory').value = meta.category;
                $('fiUnit').value = meta.unit;
            }
        });
        $('spFiType').addEventListener('change', (e) => {
            const meta = catalogOf(e.target.value);
            if (meta && !$('spFiId').value) {
                $('spFiName').value = meta.label;
                $('spFiCategory').value = meta.category;
                $('spFiUnit').value = meta.unit;
            }
        });

        document.querySelectorAll('.quick-btn').forEach((btn) => {
            btn.onclick = () => {
                document.querySelectorAll('.quick-btn').forEach((b) => b.classList.remove('active'));
                btn.classList.add('active');
                const preset = CAMERA_PRESETS[btn.dataset.cam] || CAMERA_PRESETS.default;
                autoRotate = false;
                $('rotateBtn').classList.remove('active');
                animateCamera(preset.pos, preset.target);
            };
        });

        document.querySelectorAll('[data-floor]').forEach((btn) => {
            btn.onclick = () => {
                setActiveFloorUI(btn.dataset.floor);
                if (activeFloor !== 'all') {
                    animateCamera([20, 30, 36], [0, (Number(activeFloor) - 1) * FH + 1, 0]);
                }
            };
        });

        document.querySelectorAll('[data-mode]').forEach((btn) => {
            btn.onclick = () => {
                document.querySelectorAll('[data-mode]').forEach((b) => b.classList.remove('active'));
                btn.classList.add('active');
                activeMode = btn.dataset.mode;
                if (activeMode === 'exploded') {
                    animateCamera([34, 28, 50], [0, 8, -2]);
                }
                applyVisualState();
            };
        });

        $('canopyToggle').addEventListener('change', (e) => {
            showCanopy = Boolean(e.target.checked);
            $('canopyToggleWrap').classList.toggle('active', showCanopy);
            if (showCanopy && activeFloor !== 'all') {
                setActiveFloorUI('all');
            } else {
                applyVisualState();
            }
            if (showCanopy) {
                toast('Pratinjau rencana atap kanopi lapangan aktif.');
            }
        });

        document.querySelectorAll('[data-detail-tab]').forEach((btn) => {
            btn.onclick = () => setDetailTab(btn.dataset.detailTab);
        });

        document.querySelectorAll('[data-sarpras-tab]').forEach((btn) => {
            btn.onclick = () => setSarprasTab(btn.dataset.sarprasTab);
        });

        $('roomSearch').addEventListener('input', (e) => renderRoomList(e.target.value));
        $('toggleInspectBtn').onclick = () => {
            $('inspectPanel').style.display = 'none';
            $('reopenInspectBtn').style.display = 'grid';
        };
        $('reopenInspectBtn').onclick = () => {
            $('inspectPanel').style.display = 'block';
            $('reopenInspectBtn').style.display = 'none';
        };
        $('closeDetailBtn').onclick = () => {
            $('detailPanel').classList.remove('show');
            selectedItem = null;
            applyVisualState();
            renderRoomList($('roomSearch').value);
        };

        $('resetBtn').onclick = () => {
            autoRotate = false;
            $('rotateBtn').classList.remove('active');
            animateCamera(CAMERA_PRESETS.default.pos, CAMERA_PRESETS.default.target);
        };
        $('rotateBtn').onclick = (e) => {
            autoRotate = !autoRotate;
            e.currentTarget.classList.toggle('active', autoRotate);
        };
        $('labelBtn').onclick = (e) => {
            showLabels = !showLabels;
            e.currentTarget.classList.toggle('active', showLabels);
            applyVisualState();
        };
        $('fullscreenBtn').onclick = () => {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen && document.documentElement.requestFullscreen();
            } else {
                document.exitFullscreen && document.exitFullscreen();
            }
        };

        // Detail room actions
        $('editRoomBtn').onclick = () => $('editRoomForm').classList.toggle('show');
        $('cancelEditBtn').onclick = () => $('editRoomForm').classList.remove('show');
        $('focusObjBtn').onclick = () => {
            if (selectedItem && selectedItem.type === 'room') {
                selectRoom(selectedItem.data, true);
            }
        };
        $('peekInteriorBtn').onclick = () => {
            if (selectedItem && selectedItem.type === 'room') {
                focusRoomInterior(selectedItem.data);
            }
        };
        $('addRoomItemBtn').onclick = () => {
            if (selectedItem && selectedItem.type === 'room') {
                openRoomItemForm(selectedItem.data, null);
            }
        };
        $('cancelFiBtn').onclick = () => $('facilityItemForm').classList.remove('show');
        $('resetPresetBtn').onclick = () => {
            if (!selectedItem || selectedItem.type !== 'room') {
                return;
            }
            const room = selectedItem.data;
            const hasItems = Array.isArray(room.facility_items) && room.facility_items.length > 0;
            if (!hasItems || window.confirm(`Isi ulang interior "${room.name}" dengan preset default? Data sarana lama pada ruang ini akan diganti.`)) {
                applyRoomPreset(room, true);
            }
        };

        // Building actions
        $('editBuildingBtn').onclick = () => $('editBuildingForm').classList.toggle('show');
        $('cancelBuildingBtn').onclick = () => $('editBuildingForm').classList.remove('show');
        $('addRoomInBuildingBtn').onclick = () => {
            if (selectedItem && selectedItem.type === 'building') {
                openSarprasModal('rooms', { newRoomBuildingId: selectedItem.data.id });
            }
        };

        // Edit room submit
        $('editRoomForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            if (!selectedItem || selectedItem.type !== 'room') {
                return;
            }
            const room = selectedItem.data;
            const num = (id) => ($(id).value !== '' ? Number($(id).value) : null);
            try {
                const json = await apiJson(`${CFG.roomBase}/${room.id}`, {
                    method: 'PATCH',
                    body: {
                        name: $('fName').value.trim(),
                        category: $('fCategory').value,
                        department: $('fDept').value.trim() || null,
                        capacity: num('fCapacity'),
                        area_sqm: num('fArea'),
                        status: $('fStatus').value,
                        description: $('fDesc').value.trim() || null,
                    },
                });
                const updated = json.data;
                const idx = campusData.rooms.findIndex((r) => r.id === updated.id);
                if (idx !== -1) {
                    campusData.rooms[idx] = updated;
                }
                C.updateRoomPlate(built.plates[updated.id], updated);
                buildRoomVolumes();
                recomputeSummaryFromLocal();
                selectRoom(updated, false);
                toast('Data ruang berhasil disimpan ke database.');
            } catch (err) {
                toast(err.message, true);
            }
        });

        // Edit building submit
        $('editBuildingForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            if (!selectedItem || selectedItem.type !== 'building') {
                return;
            }
            const bld = selectedItem.data;
            try {
                const json = await apiJson(`${CFG.buildingsBase}/${bld.id}`, {
                    method: 'PATCH',
                    body: {
                        name: $('bName').value.trim(),
                        category: $('bCategory').value,
                        floors_count: Number($('bFloors').value) || 1,
                        status: $('bStatus').value,
                        description: $('bDesc').value.trim() || null,
                    },
                });
                const updated = json.data;
                const idx = campusData.buildings.findIndex((b) => b.id === updated.id);
                if (idx !== -1) {
                    campusData.buildings[idx] = updated;
                }
                built.proxies.forEach((p) => {
                    if (p.userData.building && p.userData.building.id === updated.id) {
                        p.userData.building = updated;
                    }
                });
                recomputeSummaryFromLocal();
                selectBuilding(updated);
                toast('Data prasarana gedung berhasil diperbarui.');
            } catch (err) {
                toast(err.message, true);
            }
        });

        // Room inline facility item form submit
        $('facilityItemForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const id = $('fiId').value;
            const roomId = $('fiRoomId').value ? Number($('fiRoomId').value) : null;
            const bldId = $('fiBuildingId').value ? Number($('fiBuildingId').value) : null;
            const payload = {
                room_id: roomId,
                building_id: bldId,
                item_type: $('fiItemType').value,
                name: $('fiName').value.trim(),
                category: $('fiCategory').value,
                brand: $('fiBrand').value.trim() || null,
                quantity: Number($('fiQty').value) || 1,
                unit: $('fiUnit').value.trim() || 'unit',
                condition: $('fiCondition').value,
                acquisition_year: $('fiYear').value !== '' ? Number($('fiYear').value) : null,
                render_in_3d: $('fiRender3d').checked,
                placement: {
                    zone: $('fiZone').value || 'auto',
                    offset_x: Number($('fiOffsetX').value) || 0,
                    offset_z: Number($('fiOffsetZ').value) || 0,
                    rotation_y: Number($('fiRotationY').value) || 0,
                },
                notes: $('fiNotes').value.trim() || null,
            };
            try {
                const json = await apiJson(
                    id ? `${CFG.facilityItemsUrl}/${id}` : CFG.facilityItemsUrl,
                    { method: id ? 'PATCH' : 'POST', body: payload },
                );
                syncRoomItemInMemory(json.data, id ? 'update' : 'create');
                $('facilityItemForm').classList.remove('show');
                renderSarprasTables();
                toast(id ? 'Sarana diperbarui & interior 3D disegarkan.' : 'Sarana ditambahkan ke interior 3D.');
            } catch (err) {
                toast(err.message, true);
            }
        });

        // Modal controls
        $('openSarprasBtn').onclick = () => openSarprasModal('items');
        $('closeSarprasBtn').onclick = () => $('sarprasModal').classList.remove('show');
        $('sarprasModal').addEventListener('click', (e) => {
            if (e.target === $('sarprasModal')) {
                $('sarprasModal').classList.remove('show');
            }
        });
        ['spSearch', 'spRoomFilter', 'spCategoryFilter', 'spConditionFilter'].forEach((id) => {
            $(id).addEventListener('input', renderSarprasTables);
            $(id).addEventListener('change', renderSarprasTables);
        });

        $('spNewItemBtn').onclick = () => {
            $('spItemForm').classList.toggle('show');
            $('spItemFormTitle').textContent = 'Input Sarana & Isi Interior Baru';
            $('spFiId').value = '';
            const meta = catalogOf($('spFiType').value);
            $('spFiName').value = meta ? meta.label : '';
            $('spFiCategory').value = meta ? meta.category : 'meubelair';
            $('spFiBrand').value = '';
            $('spFiQty').value = 1;
            $('spFiUnit').value = meta ? meta.unit : 'unit';
            $('spFiCondition').value = 'baik';
            $('spFiYear').value = new Date().getFullYear();
            $('spFiZone').value = 'auto';
            $('spFiNotes').value = '';
            $('spFiRender3d').checked = true;
        };
        $('cancelSpFiBtn').onclick = () => $('spItemForm').classList.remove('show');

        $('spItemForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const id = $('spFiId').value;
            const target = $('spFiTarget').value;
            const roomId = target.startsWith('room:') ? Number(target.slice(5)) : null;
            const bldId = target.startsWith('bld:') ? Number(target.slice(4)) : null;
            const payload = {
                room_id: roomId,
                building_id: bldId,
                item_type: $('spFiType').value,
                name: $('spFiName').value.trim(),
                category: $('spFiCategory').value,
                brand: $('spFiBrand').value.trim() || null,
                quantity: Number($('spFiQty').value) || 1,
                unit: $('spFiUnit').value.trim() || 'unit',
                condition: $('spFiCondition').value,
                acquisition_year: $('spFiYear').value !== '' ? Number($('spFiYear').value) : null,
                render_in_3d: $('spFiRender3d').checked,
                placement: {
                    zone: $('spFiZone').value || 'auto',
                    offset_x: 0,
                    offset_z: 0,
                    rotation_y: 0,
                },
                notes: $('spFiNotes').value.trim() || null,
            };
            try {
                const json = await apiJson(
                    id ? `${CFG.facilityItemsUrl}/${id}` : CFG.facilityItemsUrl,
                    { method: id ? 'PATCH' : 'POST', body: payload },
                );
                await refreshFacilityItems();
                syncRoomItemInMemory(json.data, id ? 'update' : 'create');
                $('spItemForm').classList.remove('show');
                renderSarprasTables();
                toast(id ? 'Data sarana berhasil diperbarui.' : 'Sarana baru berhasil ditambahkan & tampil di 3D.');
            } catch (err) {
                toast(err.message, true);
            }
        });

        $('spNewRoomBtn').onclick = () => $('spRoomForm').classList.toggle('show');
        $('cancelNrBtn').onclick = () => $('spRoomForm').classList.remove('show');
        $('spRoomForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const payload = {
                building_id: Number($('nrBuilding').value),
                code: $('nrCode').value.trim(),
                name: $('nrName').value.trim(),
                floor: Number($('nrFloor').value),
                category: $('nrCategory').value,
                department: $('nrDept').value.trim() || null,
                capacity: $('nrCapacity').value !== '' ? Number($('nrCapacity').value) : null,
                area_sqm: $('nrArea').value !== '' ? Number($('nrArea').value) : null,
                status: $('nrStatus').value,
                description: $('nrDesc').value.trim() || null,
                auto_furnish: $('nrAutoFurnish').checked,
            };
            try {
                const json = await apiJson(CFG.roomsUrl, { method: 'POST', body: payload });
                const newRoom = json.data;
                campusData.rooms.push(newRoom);
                C.ensureRoomPlate(built, newRoom);
                buildRoomVolumes();
                C.rebuildFloorInterior(built, newRoom.floor, campusData.rooms);
                await refreshFacilityItems();
                populateLocationSelectors();
                recomputeSummaryFromLocal();
                renderRoomList($('roomSearch').value);
                renderSarprasTables();
                $('spRoomForm').reset();
                $('nrAutoFurnish').checked = true;
                $('spRoomForm').classList.remove('show');
                $('sarprasModal').classList.remove('show');
                selectRoom(newRoom, false, 'interior');
                focusRoomInterior(newRoom);
                toast('Prasarana ruang baru & isi interior 3D berhasil dibuat.');
            } catch (err) {
                toast(err.message, true);
            }
        });
    }

    (async () => {
        try {
            await loadCampusData();
            initScene();
            bindUI();
            animate();
        } catch (err) {
            console.error(err);
            toast('Gagal memuat model 3D: ' + err.message, true);
        } finally {
            const l = $('loading');
            l.style.opacity = '0';
            setTimeout(() => {
                l.style.display = 'none';
            }, 320);
        }
    })();
})();
