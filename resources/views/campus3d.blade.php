<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SMKS NU Tasikmalaya — 3D Digital Twin</title>
    <style>
        :root {
            --bg-glass: rgba(13, 24, 36, 0.78);
            --bg-glass-strong: rgba(10, 20, 31, 0.90);
            --border-glass: rgba(148, 205, 224, 0.22);
            --accent: #18b9d2;
            --accent-blue: #0a8ec0;
            --accent-yellow: #f4df28;
            --ink: #eef7fb;
            --muted: #9eb8c8;
            --ok: #38d399;
            --warn: #facc15;
            --danger: #f87171;
        }
        * { box-sizing: border-box; }
        html, body {
            margin: 0;
            height: 100%;
            overflow: hidden;
            background: #7db4d4;
            color: var(--ink);
            font: 13px/1.4 Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }
        #viewport {
            position: fixed;
            inset: 0;
            overflow: hidden;
        }
        canvas {
            display: block;
            width: 100%;
            height: 100%;
            outline: none;
        }

        /* Top Header Overlay */
        .topbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 62px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 20px;
            background: linear-gradient(180deg, rgba(8, 19, 30, 0.86) 0%, rgba(8, 19, 30, 0.42) 72%, rgba(8, 19, 30, 0) 100%);
            z-index: 20;
            pointer-events: none;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            pointer-events: auto;
        }
        .logo-badge {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            background: linear-gradient(145deg, #1b8f3a, #0e6026);
            border: 2px solid #e9f5e6;
            display: grid;
            place-items: center;
            font-weight: 900;
            font-size: 12px;
            color: #f4df28;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.35);
            letter-spacing: 0.04em;
        }
        .brand-text b {
            display: block;
            font-size: 14px;
            letter-spacing: 0.05em;
            text-shadow: 0 1px 4px rgba(0, 0, 0, 0.5);
        }
        .brand-text small {
            display: block;
            font-size: 10px;
            color: #c7e0eb;
            letter-spacing: 0.06em;
            text-shadow: 0 1px 3px rgba(0, 0, 0, 0.45);
        }
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 10px;
            pointer-events: auto;
        }
        .stat-pill {
            background: var(--bg-glass);
            border: 1px solid var(--border-glass);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            padding: 6px 12px;
            border-radius: 999px;
            font-size: 11px;
            color: #d9eef6;
            display: flex;
            gap: 10px;
            align-items: center;
        }
        .stat-pill strong { color: #fff; }
        .db-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--ok);
            box-shadow: 0 0 8px var(--ok);
        }

        /* Glass panels */
        .glass-panel {
            position: fixed;
            z-index: 15;
            background: var(--bg-glass);
            border: 1px solid var(--border-glass);
            border-radius: 14px;
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.32);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
        }

        /* Left inspection panel */
        #inspectPanel {
            top: 74px;
            left: 18px;
            width: 248px;
            max-height: calc(100vh - 150px);
            overflow: auto;
            padding: 12px;
        }
        .panel-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 10px;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 0.08em;
            color: #cde3ee;
            text-transform: uppercase;
        }
        .icon-btn-sm {
            background: transparent;
            border: none;
            color: var(--muted);
            cursor: pointer;
            font-size: 14px;
            padding: 2px 5px;
            border-radius: 6px;
        }
        .icon-btn-sm:hover { color: #fff; background: rgba(255,255,255,0.08); }
        .quick-list {
            display: flex;
            flex-direction: column;
            gap: 6px;
            margin-bottom: 10px;
        }
        .quick-btn {
            width: 100%;
            text-align: left;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(158, 198, 218, 0.16);
            color: #dfeff7;
            padding: 8px 10px;
            border-radius: 9px;
            font-size: 11.5px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.15s ease;
        }
        .quick-btn:hover, .quick-btn.active {
            background: rgba(24, 185, 210, 0.2);
            border-color: rgba(56, 208, 232, 0.65);
            color: #fff;
        }
        .quick-icon {
            width: 18px;
            text-align: center;
            font-size: 12px;
        }
        .search-box {
            width: 100%;
            background: rgba(7, 15, 24, 0.65);
            border: 1px solid rgba(158, 198, 218, 0.24);
            border-radius: 8px;
            color: var(--ink);
            padding: 7px 10px;
            font-size: 11.5px;
            outline: none;
            margin-bottom: 8px;
        }
        .search-box:focus { border-color: var(--accent); }
        .room-results {
            display: flex;
            flex-direction: column;
            gap: 4px;
            max-height: 210px;
            overflow-y: auto;
            padding-right: 2px;
        }
        .room-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
            width: 100%;
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid transparent;
            border-radius: 7px;
            padding: 6px 8px;
            color: #cfe6f0;
            font-size: 11px;
            cursor: pointer;
            text-align: left;
        }
        .room-item:hover, .room-item.active {
            background: rgba(24, 185, 210, 0.18);
            border-color: rgba(24, 185, 210, 0.5);
            color: #fff;
        }
        .room-code {
            font-weight: 700;
            color: #5ee2f3;
            font-size: 10.5px;
            min-width: 40px;
        }
        .room-name {
            flex: 1;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .room-fl {
            font-size: 9.5px;
            color: var(--muted);
            background: rgba(255,255,255,0.08);
            padding: 1px 5px;
            border-radius: 4px;
        }

        /* Top-right tool buttons */
        #utilityBtns {
            position: fixed;
            top: 74px;
            right: 18px;
            z-index: 16;
            display: flex;
            flex-direction: column;
            gap: 7px;
        }
        .util-btn {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            background: var(--bg-glass);
            border: 1px solid var(--border-glass);
            color: #e4f4fa;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            cursor: pointer;
            display: grid;
            place-items: center;
            font-size: 14px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.25);
            transition: all 0.15s ease;
        }
        .util-btn:hover, .util-btn.active {
            background: rgba(24, 185, 210, 0.85);
            border-color: #6fe6f7;
            color: #032230;
        }

        /* Right inspector / editor panel */
        #detailPanel {
            top: 74px;
            right: 64px;
            width: 336px;
            max-height: calc(100vh - 150px);
            overflow: auto;
            padding: 14px;
            display: none;
        }
        #detailPanel.show { display: block; }
        .detail-tabs {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 5px;
            margin: 8px 0 10px;
            padding: 3px;
            border-radius: 9px;
            background: rgba(7, 15, 24, 0.58);
            border: 1px solid rgba(158, 198, 218, 0.16);
        }
        .detail-tab-btn {
            border: none;
            background: transparent;
            color: var(--muted);
            font-size: 11px;
            font-weight: 700;
            padding: 6px 8px;
            border-radius: 7px;
            cursor: pointer;
            transition: all 0.15s ease;
        }
        .detail-tab-btn.active {
            background: rgba(24, 185, 210, 0.28);
            color: #fff;
        }
        .tab-count {
            display: inline-block;
            margin-left: 4px;
            padding: 0 5px;
            font-size: 9.5px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.14);
            color: #e6fbff;
        }
        .topbar-btn {
            background: linear-gradient(135deg, rgba(24, 185, 210, 0.9), rgba(10, 142, 192, 0.9));
            border: 1px solid rgba(125, 232, 247, 0.55);
            color: #032230;
            font-weight: 700;
            font-size: 11.5px;
            padding: 7px 13px;
            border-radius: 999px;
            cursor: pointer;
            box-shadow: 0 4px 16px rgba(0, 0, 0, 0.28);
            transition: filter 0.15s ease, transform 0.15s ease;
            white-space: nowrap;
        }
        .topbar-btn:hover { filter: brightness(1.08); transform: translateY(-1px); }
        .item-card {
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(158, 198, 218, 0.16);
            border-radius: 9px;
            padding: 8px 9px;
            display: flex;
            flex-direction: column;
            gap: 5px;
        }
        .item-card-head {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 6px;
        }
        .item-card-title {
            font-size: 11.5px;
            font-weight: 700;
            color: #eef9fc;
            line-height: 1.3;
        }
        .item-card-meta {
            font-size: 10px;
            color: var(--muted);
        }
        .item-card-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
            margin-top: 2px;
        }
        .qty-stepper {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: rgba(7, 15, 24, 0.65);
            border: 1px solid rgba(158, 198, 218, 0.22);
            border-radius: 7px;
            padding: 2px 4px;
            font-size: 11px;
            font-weight: 700;
        }
        .qty-btn {
            width: 20px;
            height: 20px;
            border: none;
            border-radius: 5px;
            background: rgba(255, 255, 255, 0.09);
            color: #fff;
            cursor: pointer;
            font-weight: 700;
            line-height: 1;
        }
        .qty-btn:hover { background: rgba(24, 185, 210, 0.5); }
        .mini-btn {
            border: 1px solid rgba(158, 198, 218, 0.22);
            background: rgba(255, 255, 255, 0.06);
            color: #def1f8;
            border-radius: 6px;
            padding: 3px 7px;
            font-size: 10px;
            font-weight: 600;
            cursor: pointer;
        }
        .mini-btn:hover { background: rgba(24, 185, 210, 0.28); border-color: rgba(110, 224, 245, 0.5); color: #fff; }
        .mini-btn.danger:hover { background: rgba(248, 113, 113, 0.3); border-color: rgba(248, 113, 113, 0.6); }
        .mini-btn.on { background: rgba(56, 211, 153, 0.2); border-color: rgba(56, 211, 153, 0.45); color: #6ee7b7; }
        .items-scroll {
            display: flex;
            flex-direction: column;
            gap: 7px;
            max-height: 260px;
            overflow-y: auto;
            padding-right: 2px;
        }
        .checkbox-line {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 11px;
            color: #d6ebf3;
            cursor: pointer;
        }
        .form-box {
            margin-top: 8px;
            padding: 10px;
            border-radius: 10px;
            background: rgba(7, 15, 24, 0.65);
            border: 1px solid rgba(110, 218, 236, 0.28);
            display: none;
            flex-direction: column;
            gap: 7px;
        }
        .form-box.show { display: flex; }
        .empty-state {
            text-align: center;
            padding: 14px 10px;
            border-radius: 9px;
            background: rgba(255, 255, 255, 0.03);
            border: 1px dashed rgba(158, 198, 218, 0.24);
            color: var(--muted);
            font-size: 11px;
        }

        /* Sarpras Modal */
        .modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 40;
            background: rgba(4, 12, 20, 0.68);
            backdrop-filter: blur(6px);
            -webkit-backdrop-filter: blur(6px);
            display: none;
            align-items: center;
            justify-content: center;
            padding: 18px;
        }
        .modal-backdrop.show { display: flex; }
        .modal-card {
            width: min(1040px, 100%);
            max-height: calc(100vh - 36px);
            display: flex;
            flex-direction: column;
            background: var(--bg-glass-strong);
            border: 1px solid var(--border-glass);
            border-radius: 16px;
            box-shadow: 0 24px 64px rgba(0, 0, 0, 0.55);
            overflow: hidden;
        }
        .modal-head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 14px 18px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.09);
        }
        .modal-head h2 { margin: 0; font-size: 15px; color: #fff; }
        .modal-head small { display: block; font-size: 11px; color: var(--muted); }
        .modal-body {
            padding: 14px 18px 18px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 8px;
        }
        .kpi-card {
            padding: 9px 11px;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.04);
            border: 1px solid rgba(158, 198, 218, 0.16);
        }
        .kpi-card span { display: block; font-size: 10px; color: var(--muted); text-transform: uppercase; letter-spacing: 0.04em; }
        .kpi-card strong { font-size: 18px; color: #fff; }
        .kpi-card.ok strong { color: var(--ok); }
        .kpi-card.warn strong { color: var(--warn); }
        .modal-tabs {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            border-bottom: 1px solid rgba(255, 255, 255, 0.09);
            padding-bottom: 8px;
        }
        .modal-tab-btn {
            border: 1px solid rgba(158, 198, 218, 0.18);
            background: rgba(255, 255, 255, 0.04);
            color: #c5dde8;
            padding: 7px 12px;
            border-radius: 8px;
            font-size: 11.5px;
            font-weight: 700;
            cursor: pointer;
        }
        .modal-tab-btn.active {
            background: rgba(24, 185, 210, 0.28);
            border-color: rgba(65, 217, 240, 0.65);
            color: #fff;
        }
        .modal-pane { display: none; flex-direction: column; gap: 10px; }
        .modal-pane.show { display: flex; }
        .filter-bar {
            display: grid;
            grid-template-columns: 1.5fr 1.2fr 1fr 1fr auto;
            gap: 8px;
            align-items: center;
        }
        .data-table-wrap {
            overflow: auto;
            max-height: 360px;
            border: 1px solid rgba(158, 198, 218, 0.16);
            border-radius: 10px;
        }
        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 11.5px;
        }
        .data-table th, .data-table td {
            text-align: left;
            padding: 8px 10px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.06);
            vertical-align: middle;
        }
        .data-table th {
            position: sticky;
            top: 0;
            background: #0c1b29;
            color: #9ec4d6;
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            z-index: 1;
        }
        .data-table tr:hover td { background: rgba(24, 185, 210, 0.07); }
        .form-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 8px;
        }
        .badge-row {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            margin-bottom: 8px;
        }
        .badge {
            font-size: 10px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 999px;
            background: rgba(24, 185, 210, 0.2);
            color: #7ee8f7;
            border: 1px solid rgba(24, 185, 210, 0.35);
            text-transform: uppercase;
            letter-spacing: 0.04em;
        }
        .badge.warn { background: rgba(250, 204, 21, 0.16); color: #fde047; border-color: rgba(250, 204, 21, 0.35); }
        .badge.danger { background: rgba(248, 113, 113, 0.16); color: #fca5a5; border-color: rgba(248, 113, 113, 0.35); }
        .badge.ok { background: rgba(56, 211, 153, 0.16); color: #6ee7b7; border-color: rgba(56, 211, 153, 0.35); }
        #detailTitle {
            margin: 0 0 3px;
            font-size: 15px;
            color: #fff;
        }
        #detailSub {
            font-size: 11px;
            color: var(--muted);
            margin-bottom: 10px;
        }
        .kv {
            display: flex;
            justify-content: space-between;
            gap: 8px;
            padding: 6px 0;
            border-top: 1px solid rgba(255, 255, 255, 0.08);
            font-size: 11.5px;
        }
        .kv span { color: var(--muted); }
        .kv strong { color: #eef8fc; text-align: right; }
        #detailDesc {
            margin: 10px 0;
            padding: 9px;
            border-radius: 9px;
            background: rgba(255, 255, 255, 0.04);
            color: #d6ebf3;
            font-size: 11.5px;
            line-height: 1.45;
        }
        .edit-form {
            display: none;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            gap: 8px;
            flex-direction: column;
        }
        .edit-form.show { display: flex; }
        .form-label {
            display: block;
            font-size: 10px;
            color: var(--muted);
            margin-bottom: 3px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        .form-input, .form-select, .form-textarea {
            width: 100%;
            background: rgba(7, 15, 24, 0.72);
            border: 1px solid rgba(158, 198, 218, 0.25);
            border-radius: 7px;
            color: #fff;
            padding: 6px 8px;
            font: inherit;
            font-size: 11.5px;
            outline: none;
        }
        .form-input:focus, .form-select:focus, .form-textarea:focus {
            border-color: var(--accent);
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 8px;
        }
        .btn-primary, .btn-secondary {
            border: 1px solid transparent;
            border-radius: 8px;
            padding: 7px 11px;
            font-size: 11.5px;
            font-weight: 600;
            cursor: pointer;
        }
        .btn-primary {
            background: linear-gradient(135deg, #16b8d2, #0b88b8);
            color: #042230;
        }
        .btn-primary:hover { filter: brightness(1.08); }
        .btn-secondary {
            background: rgba(255, 255, 255, 0.07);
            border-color: rgba(255, 255, 255, 0.16);
            color: #e2f2f8;
        }
        .btn-secondary:hover { background: rgba(255, 255, 255, 0.12); }

        /* Bottom floor & view mode pills */
        .bottom-bar-left {
            position: fixed;
            left: 18px;
            bottom: 18px;
            z-index: 16;
            display: flex;
            align-items: center;
            gap: 4px;
            padding: 4px;
            background: var(--bg-glass);
            border: 1px solid var(--border-glass);
            border-radius: 12px;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.28);
        }
        .bottom-bar-right {
            position: fixed;
            right: 18px;
            bottom: 18px;
            z-index: 16;
            display: flex;
            align-items: center;
            gap: 4px;
            padding: 4px;
            background: var(--bg-glass);
            border: 1px solid var(--border-glass);
            border-radius: 12px;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.28);
        }
        .pill-btn {
            border: 1px solid transparent;
            background: transparent;
            color: #c5dde8;
            padding: 7px 12px;
            border-radius: 8px;
            font-size: 11.5px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.15s ease;
            white-space: nowrap;
        }
        .pill-btn:hover { color: #fff; background: rgba(255, 255, 255, 0.08); }
        .pill-btn.active {
            background: rgba(24, 185, 210, 0.26);
            border-color: rgba(65, 217, 240, 0.65);
            color: #fff;
        }
        .bar-divider {
            width: 1px;
            height: 22px;
            background: rgba(158, 198, 218, 0.22);
            margin: 0 3px;
        }
        .canopy-toggle {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 11px;
            border-radius: 8px;
            border: 1px solid transparent;
            color: #d6ebf3;
            font-size: 11.5px;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
            user-select: none;
            transition: all 0.15s ease;
        }
        .canopy-toggle:hover { color: #fff; background: rgba(255, 255, 255, 0.08); }
        .canopy-toggle.active {
            background: rgba(56, 211, 153, 0.22);
            border-color: rgba(56, 211, 153, 0.55);
            color: #fff;
        }
        .canopy-toggle input {
            accent-color: #18b9d2;
            margin: 0;
            cursor: pointer;
        }

        /* Toast */
        #toast {
            position: fixed;
            bottom: 68px;
            left: 50%;
            transform: translateX(-50%);
            background: rgba(8, 30, 44, 0.94);
            border: 1px solid rgba(56, 211, 153, 0.5);
            color: #d6fff0;
            padding: 8px 16px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 600;
            z-index: 30;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s ease;
        }
        #toast.show { opacity: 1; }
        #toast.error { border-color: rgba(248, 113, 113, 0.6); color: #fee2e2; }

        /* Loading */
        #loading {
            position: fixed;
            inset: 0;
            z-index: 50;
            display: grid;
            place-items: center;
            background: linear-gradient(180deg, #0b2235, #071624);
            color: #e6f7fc;
            text-align: center;
            transition: opacity 0.3s ease;
        }
        .spinner {
            width: 36px;
            height: 36px;
            border: 3px solid rgba(255,255,255,0.12);
            border-top-color: var(--accent);
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            margin: 0 auto 12px;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        @media (max-width: 780px) {
            .stat-pill { display: none; }
            #inspectPanel { width: 205px; max-height: 44vh; }
            #detailPanel {
                top: auto;
                bottom: 68px;
                right: 12px;
                left: 12px;
                width: auto;
                max-height: 52vh;
            }
            .kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .filter-bar { grid-template-columns: 1fr 1fr; }
            .form-grid-3 { grid-template-columns: 1fr; }
            .pill-btn { padding: 6px 9px; font-size: 10.5px; }
        }
    </style>
</head>
<body>
    <div id="viewport"></div>

    <div id="loading">
        <div>
            <div class="spinner"></div>
            <div style="font-weight:700;letter-spacing:0.04em;">Memuat Digital Twin 3D SMKS NU Tasikmalaya…</div>
            <div style="font-size:11px;color:#8cb0c2;margin-top:4px;">Menghubungkan data denah dari backend Laravel</div>
        </div>
    </div>

    <header class="topbar">
        <div class="brand">
            <div class="logo-badge">NU</div>
            <div class="brand-text">
                <b>SMKS NU TASIKMALAYA</b>
                <small>3D Digital Twin • Site Plan Scale 1:150</small>
            </div>
        </div>
        <div class="topbar-right">
            <a href="{{ route('home') }}" class="stat-pill" style="text-decoration:none;font-weight:700;cursor:pointer;" title="Kembali ke Halaman Utama">← Beranda</a>
            <div class="stat-pill">
                <span class="db-dot" title="Terhubung ke SQLite Laravel"></span>
                <span><strong id="statBuildings">{{ $summary['buildings_count'] }}</strong> Gedung</span>
                <span><strong id="statRooms">{{ $summary['rooms_count'] }}</strong> Ruang</span>
                <span><strong id="statCapacity">{{ $summary['total_capacity'] }}</strong> Kapasitas</span>
                <span><strong id="statSarpras">{{ $summary['facility_units_total'] ?? 0 }}</strong> Sarpras</span>
            </div>
            <button id="openSarprasBtn" class="topbar-btn" type="button">📦 Sarana &amp; Prasarana</button>
        </div>
    </header>

    <aside id="inspectPanel" class="glass-panel">
        <div class="panel-head">
            <span>Inspeksi Gerbang &amp; Siteplan</span>
            <button id="toggleInspectBtn" class="icon-btn-sm" title="Tutup panel">×</button>
        </div>
        <div class="quick-list">
            <button class="quick-btn active" data-cam="gate"><span class="quick-icon">⛩</span>Gerbang Utama (Jl. Argasari)</button>
            <button class="quick-btn" data-cam="front"><span class="quick-icon">🏥</span>UKS, Satpam &amp; BP/BK</button>
            <button class="quick-btn" data-cam="yard"><span class="quick-icon">🏟</span>Lapangan Parkir</button>
            <button class="quick-btn" data-cam="north"><span class="quick-icon">🏢</span>Sayap Utara (Lt. 1–2)</button>
            <button class="quick-btn" data-cam="west"><span class="quick-icon">📚</span>Sayap Barat (Lt. 1–3)</button>
            <button class="quick-btn" data-cam="east"><span class="quick-icon">💻</span>Sayap Timur (Lt. 1–3)</button>
        </div>
        <input id="roomSearch" class="search-box" type="search" placeholder="Cari ruang (mis. R.14, Labkom, RPL)…">
        <div id="roomResults" class="room-results"></div>
    </aside>

    <div id="utilityBtns">
        <button id="reopenInspectBtn" class="util-btn" title="Buka Panel Inspeksi" style="display:none;">☰</button>
        <button id="fullscreenBtn" class="util-btn" title="Layar Penuh">⛶</button>
        <button id="resetBtn" class="util-btn" title="Reset Kamera">↺</button>
        <button id="rotateBtn" class="util-btn" title="Putar Otomatis">⟳</button>
        <button id="labelBtn" class="util-btn active" title="Tampilkan/Sembunyikan Label">🏷</button>
    </div>

    <aside id="detailPanel" class="glass-panel">
        <div class="panel-head">
            <span id="detailHeader">Detail Ruang</span>
            <button id="closeDetailBtn" class="icon-btn-sm" title="Tutup detail">×</button>
        </div>
        <div id="detailBadges" class="badge-row"></div>
        <h3 id="detailTitle">—</h3>
        <div id="detailSub">—</div>

        <div id="roomDetailTabs" class="detail-tabs" style="display:none;">
            <button type="button" class="detail-tab-btn active" data-detail-tab="info">Info Prasarana</button>
            <button type="button" class="detail-tab-btn" data-detail-tab="interior">Isi Interior <span id="roomInteriorCount" class="tab-count">0</span></button>
        </div>

        <div id="detailTabInfo">
            <div id="detailMeta"></div>
            <div id="detailDesc">Pilih ruang atau gedung pada model 3D untuk melihat informasi lengkap dari database Laravel.</div>
            <div id="detailActions" style="display:none;gap:8px;margin-top:10px;">
                <button id="editRoomBtn" class="btn-secondary" style="flex:1;">Edit Data Ruang</button>
                <button id="focusObjBtn" class="btn-primary">Fokus</button>
            </div>
            <div id="buildingActions" style="display:none;gap:8px;margin-top:10px;">
                <button id="editBuildingBtn" class="btn-secondary" style="flex:1;">Edit Prasarana Gedung</button>
                <button id="addRoomInBuildingBtn" class="btn-primary">+ Ruang</button>
            </div>
            <form id="editRoomForm" class="edit-form">
                <div>
                    <label class="form-label" for="fName">Nama Ruang</label>
                    <input id="fName" class="form-input" type="text" required>
                </div>
                <div class="form-row">
                    <div>
                        <label class="form-label" for="fCategory">Kategori</label>
                        <select id="fCategory" class="form-select">
                            <option value="kelas">Kelas</option>
                            <option value="praktik">Praktik</option>
                            <option value="lab">Lab</option>
                            <option value="kantor">Kantor</option>
                            <option value="layanan">Layanan</option>
                            <option value="fasilitas">Fasilitas</option>
                            <option value="aula">Aula</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label" for="fDept">Jurusan</label>
                        <input id="fDept" class="form-input" type="text" placeholder="RPL / TSM / UMUM">
                    </div>
                </div>
                <div class="form-row">
                    <div>
                        <label class="form-label" for="fCapacity">Kapasitas</label>
                        <input id="fCapacity" class="form-input" type="number" min="0" max="500">
                    </div>
                    <div>
                        <label class="form-label" for="fArea">Luas (m²)</label>
                        <input id="fArea" class="form-input" type="number" step="0.1" min="0" max="2000">
                    </div>
                </div>
                <div>
                    <label class="form-label" for="fStatus">Status</label>
                    <select id="fStatus" class="form-select">
                        <option value="aktif">Aktif</option>
                        <option value="perlu_verifikasi">Perlu Verifikasi</option>
                        <option value="perbaikan">Perbaikan</option>
                        <option value="kosong">Kosong</option>
                    </select>
                </div>
                <div>
                    <label class="form-label" for="fDesc">Deskripsi</label>
                    <textarea id="fDesc" class="form-textarea" rows="3"></textarea>
                </div>
                <div style="display:flex;gap:8px;">
                    <button type="submit" class="btn-primary" style="flex:1;">Simpan ke Database</button>
                    <button type="button" id="cancelEditBtn" class="btn-secondary">Batal</button>
                </div>
            </form>
            <form id="editBuildingForm" class="edit-form">
                <div>
                    <label class="form-label" for="bName">Nama Gedung / Infrastruktur</label>
                    <input id="bName" class="form-input" type="text" required>
                </div>
                <div class="form-row">
                    <div>
                        <label class="form-label" for="bCategory">Kategori</label>
                        <select id="bCategory" class="form-select">
                            <option value="bangunan">Bangunan</option>
                            <option value="layanan">Layanan</option>
                            <option value="akses">Akses</option>
                            <option value="infrastruktur">Infrastruktur</option>
                            <option value="area_terbuka">Area Terbuka</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label" for="bFloors">Lantai</label>
                        <input id="bFloors" class="form-input" type="number" min="1" max="5">
                    </div>
                </div>
                <div>
                    <label class="form-label" for="bStatus">Status</label>
                    <select id="bStatus" class="form-select">
                        <option value="aktif">Aktif</option>
                        <option value="perlu_verifikasi">Perlu Verifikasi</option>
                        <option value="perbaikan">Perbaikan</option>
                        <option value="kosong">Kosong</option>
                    </select>
                </div>
                <div>
                    <label class="form-label" for="bDesc">Deskripsi</label>
                    <textarea id="bDesc" class="form-textarea" rows="3"></textarea>
                </div>
                <div style="display:flex;gap:8px;">
                    <button type="submit" class="btn-primary" style="flex:1;">Simpan Gedung</button>
                    <button type="button" id="cancelBuildingBtn" class="btn-secondary">Batal</button>
                </div>
            </form>
        </div>

        <div id="detailTabInterior" style="display:none;">
            <div style="display:flex;gap:6px;margin-bottom:8px;">
                <button type="button" id="peekInteriorBtn" class="btn-secondary" style="flex:1;padding:6px 8px;font-size:11px;">👁 Intip Interior 3D</button>
                <button type="button" id="addRoomItemBtn" class="btn-primary" style="padding:6px 10px;font-size:11px;">+ Input Isi</button>
            </div>
            <div id="roomItemsList" class="items-scroll"></div>
            <div id="roomPresetRow" style="margin-top:8px;display:flex;justify-content:flex-end;">
                <button type="button" id="resetPresetBtn" class="mini-btn">✨ Isi Otomatis Sesuai Fungsi Ruang</button>
            </div>
            <form id="facilityItemForm" class="form-box">
                <input id="fiId" type="hidden">
                <input id="fiRoomId" type="hidden">
                <input id="fiBuildingId" type="hidden">
                <div class="panel-head" style="margin-bottom:2px;">
                    <span id="fiFormTitle">Input Sarana / Interior Baru</span>
                </div>
                <div>
                    <label class="form-label" for="fiItemType">Jenis Objek 3D</label>
                    <select id="fiItemType" class="form-select" required></select>
                </div>
                <div>
                    <label class="form-label" for="fiName">Nama Sarana</label>
                    <input id="fiName" class="form-input" type="text" placeholder="mis. Meja & Kursi Siswa" required>
                </div>
                <div class="form-row">
                    <div>
                        <label class="form-label" for="fiCategory">Kategori</label>
                        <select id="fiCategory" class="form-select">
                            <option value="meubelair">Meubelair</option>
                            <option value="elektronik">Elektronik</option>
                            <option value="alat_praktik">Alat Praktik</option>
                            <option value="penunjang">Penunjang</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label" for="fiBrand">Merek / Tipe</label>
                        <input id="fiBrand" class="form-input" type="text" placeholder="Opsional">
                    </div>
                </div>
                <div class="form-row">
                    <div>
                        <label class="form-label" for="fiQty">Jumlah</label>
                        <input id="fiQty" class="form-input" type="number" min="1" max="500" value="1" required>
                    </div>
                    <div>
                        <label class="form-label" for="fiUnit">Satuan</label>
                        <input id="fiUnit" class="form-input" type="text" value="unit" maxlength="24">
                    </div>
                </div>
                <div class="form-row">
                    <div>
                        <label class="form-label" for="fiCondition">Kondisi</label>
                        <select id="fiCondition" class="form-select">
                            <option value="baik">Baik</option>
                            <option value="rusak_ringan">Rusak Ringan</option>
                            <option value="rusak_berat">Rusak Berat</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label" for="fiYear">Tahun</label>
                        <input id="fiYear" class="form-input" type="number" min="1990" max="2035" placeholder="2025">
                    </div>
                </div>
                <label class="checkbox-line">
                    <input id="fiRender3d" type="checkbox" checked>
                    <span>Tampilkan di model interior 3D</span>
                </label>
                <div class="form-row">
                    <div>
                        <label class="form-label" for="fiZone">Zona Ruang 3D</label>
                        <select id="fiZone" class="form-select">
                            <option value="auto">Otomatis</option>
                            <option value="front">Depan (Papan Tulis)</option>
                            <option value="center">Tengah</option>
                            <option value="back">Belakang (Pintu)</option>
                            <option value="left">Sisi Kiri</option>
                            <option value="right">Sisi Kanan</option>
                        </select>
                    </div>
                    <div>
                        <label class="form-label" for="fiRotationY">Rotasi (°)</label>
                        <input id="fiRotationY" class="form-input" type="number" min="-360" max="360" step="15" value="0">
                    </div>
                </div>
                <div class="form-row">
                    <div>
                        <label class="form-label" for="fiOffsetX">Geser X (m)</label>
                        <input id="fiOffsetX" class="form-input" type="number" min="-15" max="15" step="0.2" value="0">
                    </div>
                    <div>
                        <label class="form-label" for="fiOffsetZ">Geser Z (m)</label>
                        <input id="fiOffsetZ" class="form-input" type="number" min="-15" max="15" step="0.2" value="0">
                    </div>
                </div>
                <div>
                    <label class="form-label" for="fiNotes">Catatan</label>
                    <textarea id="fiNotes" class="form-textarea" rows="2" placeholder="Keterangan tambahan…"></textarea>
                </div>
                <div style="display:flex;gap:8px;">
                    <button type="submit" class="btn-primary" style="flex:1;">Simpan ke 3D &amp; DB</button>
                    <button type="button" id="cancelFiBtn" class="btn-secondary">Batal</button>
                </div>
            </form>
        </div>
    </aside>

    <!-- Modal Manajemen Sarana & Prasarana -->
    <div id="sarprasModal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="sarprasModalTitle">
        <div class="modal-card">
            <div class="modal-head">
                <div>
                    <h2 id="sarprasModalTitle">Manajemen Sarana &amp; Prasarana SMKS NU Tasikmalaya</h2>
                    <small>Input sarana, kelola isi interior 3D tiap ruang, serta tambah/perbarui prasarana gedung &amp; ruang.</small>
                </div>
                <button type="button" id="closeSarprasBtn" class="icon-btn-sm" style="font-size:20px;" title="Tutup">×</button>
            </div>
            <div class="modal-body">
                <div class="kpi-grid">
                    <div class="kpi-card"><span>Gedung / Layanan</span><strong id="kpiBuildings">—</strong></div>
                    <div class="kpi-card"><span>Total Ruang</span><strong id="kpiRooms">—</strong></div>
                    <div class="kpi-card"><span>Total Unit Sarana</span><strong id="kpiUnits">—</strong></div>
                    <div class="kpi-card ok"><span>Kondisi Baik</span><strong id="kpiGood">—</strong></div>
                    <div class="kpi-card warn"><span>Perlu Perbaikan</span><strong id="kpiDamaged">—</strong></div>
                </div>

                <div class="modal-tabs">
                    <button type="button" class="modal-tab-btn active" data-sarpras-tab="items">Inventaris Sarana &amp; Interior</button>
                    <button type="button" class="modal-tab-btn" data-sarpras-tab="rooms">Prasarana Ruang</button>
                    <button type="button" class="modal-tab-btn" data-sarpras-tab="buildings">Prasarana Gedung &amp; Infrastruktur</button>
                </div>

                <!-- Tab 1: Inventaris Sarana & Interior -->
                <div id="sarprasTabItems" class="modal-pane show">
                    <div class="filter-bar">
                        <input id="spSearch" class="form-input" type="search" placeholder="Cari kode, nama sarana, merek…">
                        <select id="spRoomFilter" class="form-select"><option value="">Semua Ruang / Gedung</option></select>
                        <select id="spCategoryFilter" class="form-select">
                            <option value="">Semua Kategori</option>
                            <option value="meubelair">Meubelair</option>
                            <option value="elektronik">Elektronik</option>
                            <option value="alat_praktik">Alat Praktik</option>
                            <option value="penunjang">Penunjang</option>
                        </select>
                        <select id="spConditionFilter" class="form-select">
                            <option value="">Semua Kondisi</option>
                            <option value="baik">Baik</option>
                            <option value="rusak_ringan">Rusak Ringan</option>
                            <option value="rusak_berat">Rusak Berat</option>
                        </select>
                        <button type="button" id="spNewItemBtn" class="btn-primary">+ Input Sarana Baru</button>
                    </div>

                    <form id="spItemForm" class="form-box">
                        <input id="spFiId" type="hidden">
                        <div class="panel-head" style="margin-bottom:2px;">
                            <span id="spItemFormTitle">Input Sarana &amp; Isi Interior Baru</span>
                        </div>
                        <div class="form-grid-3">
                            <div>
                                <label class="form-label" for="spFiTarget">Lokasi (Ruang / Gedung)</label>
                                <select id="spFiTarget" class="form-select" required></select>
                            </div>
                            <div>
                                <label class="form-label" for="spFiType">Jenis Objek 3D</label>
                                <select id="spFiType" class="form-select" required></select>
                            </div>
                            <div>
                                <label class="form-label" for="spFiName">Nama Sarana</label>
                                <input id="spFiName" class="form-input" type="text" required>
                            </div>
                            <div>
                                <label class="form-label" for="spFiCategory">Kategori</label>
                                <select id="spFiCategory" class="form-select">
                                    <option value="meubelair">Meubelair</option>
                                    <option value="elektronik">Elektronik</option>
                                    <option value="alat_praktik">Alat Praktik</option>
                                    <option value="penunjang">Penunjang</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label" for="spFiBrand">Merek / Tipe</label>
                                <input id="spFiBrand" class="form-input" type="text" placeholder="Opsional">
                            </div>
                            <div class="form-row">
                                <div>
                                    <label class="form-label" for="spFiQty">Jumlah</label>
                                    <input id="spFiQty" class="form-input" type="number" min="1" max="500" value="1" required>
                                </div>
                                <div>
                                    <label class="form-label" for="spFiUnit">Satuan</label>
                                    <input id="spFiUnit" class="form-input" type="text" value="unit" maxlength="24">
                                </div>
                            </div>
                            <div>
                                <label class="form-label" for="spFiCondition">Kondisi</label>
                                <select id="spFiCondition" class="form-select">
                                    <option value="baik">Baik</option>
                                    <option value="rusak_ringan">Rusak Ringan</option>
                                    <option value="rusak_berat">Rusak Berat</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label" for="spFiYear">Tahun Pengadaan</label>
                                <input id="spFiYear" class="form-input" type="number" min="1990" max="2035" value="2025">
                            </div>
                            <div>
                                <label class="form-label" for="spFiZone">Zona Penempatan 3D</label>
                                <select id="spFiZone" class="form-select">
                                    <option value="auto">Otomatis</option>
                                    <option value="front">Depan</option>
                                    <option value="center">Tengah</option>
                                    <option value="back">Belakang</option>
                                    <option value="left">Kiri</option>
                                    <option value="right">Kanan</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-row" style="align-items:center;">
                            <input id="spFiNotes" class="form-input" type="text" placeholder="Catatan / keterangan kondisi (opsional)">
                            <label class="checkbox-line">
                                <input id="spFiRender3d" type="checkbox" checked>
                                <span>Tampilkan di Interior 3D</span>
                            </label>
                        </div>
                        <div style="display:flex;gap:8px;justify-content:flex-end;">
                            <button type="button" id="cancelSpFiBtn" class="btn-secondary">Batal</button>
                            <button type="submit" class="btn-primary">Simpan Sarana</button>
                        </div>
                    </form>

                    <div class="data-table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Sarana / Objek 3D</th>
                                    <th>Lokasi</th>
                                    <th>Kategori</th>
                                    <th>Jumlah</th>
                                    <th>Kondisi</th>
                                    <th>3D</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="spItemsTable"></tbody>
                        </table>
                    </div>
                </div>

                <!-- Tab 2: Prasarana Ruang -->
                <div id="sarprasTabRooms" class="modal-pane">
                    <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;">
                        <small style="color:var(--muted);">Kelola daftar prasarana ruang atau tambahkan ruang baru lengkap dengan isi interior default 3D.</small>
                        <button type="button" id="spNewRoomBtn" class="btn-primary">+ Input Prasarana Ruang Baru</button>
                    </div>

                    <form id="spRoomForm" class="form-box">
                        <div class="panel-head" style="margin-bottom:2px;"><span>Input Prasarana Ruang Baru</span></div>
                        <div class="form-grid-3">
                            <div>
                                <label class="form-label" for="nrBuilding">Gedung Induk</label>
                                <select id="nrBuilding" class="form-select" required></select>
                            </div>
                            <div>
                                <label class="form-label" for="nrCode">Kode Ruang</label>
                                <input id="nrCode" class="form-input" type="text" placeholder="mis. R.29" required>
                            </div>
                            <div>
                                <label class="form-label" for="nrName">Nama Ruang</label>
                                <input id="nrName" class="form-input" type="text" placeholder="mis. Lab Jaringan" required>
                            </div>
                            <div>
                                <label class="form-label" for="nrFloor">Lantai</label>
                                <select id="nrFloor" class="form-select">
                                    <option value="1">Lantai 1</option>
                                    <option value="2">Lantai 2</option>
                                    <option value="3">Lantai 3</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label" for="nrCategory">Kategori</label>
                                <select id="nrCategory" class="form-select">
                                    <option value="kelas">Kelas</option>
                                    <option value="praktik">Praktik</option>
                                    <option value="lab">Lab</option>
                                    <option value="kantor">Kantor</option>
                                    <option value="layanan">Layanan</option>
                                    <option value="fasilitas">Fasilitas</option>
                                    <option value="aula">Aula</option>
                                </select>
                            </div>
                            <div>
                                <label class="form-label" for="nrDept">Jurusan</label>
                                <input id="nrDept" class="form-input" type="text" placeholder="RPL / TSM / UMUM">
                            </div>
                            <div>
                                <label class="form-label" for="nrCapacity">Kapasitas (siswa)</label>
                                <input id="nrCapacity" class="form-input" type="number" min="0" max="500" value="32">
                            </div>
                            <div>
                                <label class="form-label" for="nrArea">Luas (m²)</label>
                                <input id="nrArea" class="form-input" type="number" step="0.1" min="0" max="2000" value="64">
                            </div>
                            <div>
                                <label class="form-label" for="nrStatus">Status</label>
                                <select id="nrStatus" class="form-select">
                                    <option value="aktif">Aktif</option>
                                    <option value="perlu_verifikasi">Perlu Verifikasi</option>
                                    <option value="perbaikan">Perbaikan</option>
                                    <option value="kosong">Kosong</option>
                                </select>
                            </div>
                        </div>
                        <input id="nrDesc" class="form-input" type="text" placeholder="Deskripsi ruang (opsional)">
                        <label class="checkbox-line">
                            <input id="nrAutoFurnish" type="checkbox" checked>
                            <span>Isi otomatis perabot interior 3D sesuai fungsi ruang</span>
                        </label>
                        <div style="display:flex;gap:8px;justify-content:flex-end;">
                            <button type="button" id="cancelNrBtn" class="btn-secondary">Batal</button>
                            <button type="submit" class="btn-primary">Tambah Ruang</button>
                        </div>
                    </form>

                    <div class="data-table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Ruang</th>
                                    <th>Gedung</th>
                                    <th>Lt.</th>
                                    <th>Kategori</th>
                                    <th>Kapasitas</th>
                                    <th>Isi 3D</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="spRoomsTable"></tbody>
                        </table>
                    </div>
                </div>

                <!-- Tab 3: Prasarana Gedung -->
                <div id="sarprasTabBuildings" class="modal-pane">
                    <div class="data-table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Gedung / Infrastruktur</th>
                                    <th>Kategori</th>
                                    <th>Lantai</th>
                                    <th>Ruang</th>
                                    <th>Sarana</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="spBuildingsTable"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bottom-bar-left" role="tablist" aria-label="Filter lantai">
        <button class="pill-btn active" data-floor="all">Semua</button>
        <button class="pill-btn" data-floor="1">Lt. 1</button>
        <button class="pill-btn" data-floor="2">Lt. 2</button>
        <button class="pill-btn" data-floor="3">Lt. 3</button>
    </div>

    <div class="bottom-bar-right" role="tablist" aria-label="Mode tampilan">
        <button class="pill-btn active" data-mode="orbit">3D Orbit</button>
        <button class="pill-btn" data-mode="xray">X-Ray</button>
        <button class="pill-btn" data-mode="exploded">Exploded View</button>
        <span class="bar-divider" aria-hidden="true"></span>
        <label class="canopy-toggle" id="canopyToggleWrap" title="Pratinjau rencana pemasangan atap kanopi lapangan">
            <input id="canopyToggle" type="checkbox">
            <span>Pasang Kanopi</span>
        </label>
    </div>

    <div id="toast"></div>

    <script src="{{ asset('vendor/three/three.min.js') }}"></script>
    <script src="{{ asset('vendor/three/OrbitControls.js') }}"></script>
    <script>
        window.CAMPUS_CONFIG = {
            campusUrl: @json(route('api.campus')),
            roomsUrl: @json(route('api.rooms.index')),
            roomBase: @json(url('/api/rooms')),
            buildingsBase: @json(url('/api/buildings')),
            facilityItemsUrl: @json(route('api.facility-items.index')),
            csrf: @json(csrf_token()),
        };
    </script>
    @foreach (['core', 'architecture', 'interior', 'app'] as $module)
        <script src="{{ asset('js/campus3d/'.$module.'.js') }}?v={{ filemtime(public_path('js/campus3d/'.$module.'.js')) }}"></script>
    @endforeach
</body>
</html>
