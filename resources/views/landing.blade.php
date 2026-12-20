<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ $school['name'] }} — Center of Excellence</title>
    <meta name="description"
        content="Website resmi {{ $school['name'] }} (NPSN {{ $school['npsn'] }}) — {{ $school['status'] }}, Akreditasi {{ $school['accreditation'] }}. Menjadi pusat pendidikan yang menghasilkan lulusan BAIK dan menjadi solusi teknologi di Kota Tasikmalaya pada Tahun 2028.">
    <link rel="preload" as="image" href="{{ $hero['image_url'] }}" fetchpriority="high">
    <style>
        :root {
            --navy: #0a2238;
            --navy-soft: #10324f;
            --blue: #0a8ec0;
            --blue-bright: #1799cf;
            --green: #16923a;
            --gold: #f6dc2a;
            --red: #c81e1e;
            --ink: #12263a;
            --muted: #52677b;
            --surface: #ffffff;
            --surface-alt: #f3f7fa;
            --border: #dce6ee;
            --radius: 16px;
            --shadow: 0 14px 36px rgba(10, 34, 56, 0.08);
            --shadow-lg: 0 22px 54px rgba(10, 34, 56, 0.16);
        }

        * {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            background: var(--surface);
            color: var(--ink);
            font: 15px/1.65 Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        img {
            display: block;
            max-width: 100%;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .container {
            width: min(1160px, calc(100% - 40px));
            margin: 0 auto;
        }

        /* SPMB Top Headline Announcement */
        .spmb-topbar {
            background: linear-gradient(90deg, #0b4f27 0%, #0a2238 55%, #0c4d3e 100%);
            color: #fff;
            border-bottom: 2px solid rgba(246, 220, 42, 0.55);
            font-size: 13px;
        }
        .spmb-topbar-inner {
            min-height: 44px;
            padding: 7px 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 10px 18px;
            flex-wrap: wrap;
        }
        .spmb-topbar-msg {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
            line-height: 1.35;
        }
        .spmb-live-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 2px 9px;
            border-radius: 999px;
            background: var(--gold);
            color: var(--navy);
            font-size: 10.5px;
            font-weight: 900;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            white-space: nowrap;
        }
        .spmb-live-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--green);
            box-shadow: 0 0 0 0 rgba(22, 146, 58, 0.7);
            animation: spmbPulse 1.8s infinite;
        }
        @keyframes spmbPulse {
            0% { box-shadow: 0 0 0 0 rgba(22, 146, 58, 0.75); }
            70% { box-shadow: 0 0 0 7px rgba(22, 146, 58, 0); }
            100% { box-shadow: 0 0 0 0 rgba(22, 146, 58, 0); }
        }
        .spmb-topbar-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }
        .spmb-cta-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 5px 13px;
            border-radius: 999px;
            background: var(--gold);
            color: var(--navy);
            font-size: 12px;
            font-weight: 800;
            white-space: nowrap;
            transition: filter 0.15s ease;
        }
        .spmb-cta-btn:hover { filter: brightness(1.06); }
        .spmb-check-link {
            font-size: 12px;
            font-weight: 700;
            color: #dff4ea;
            text-decoration: underline;
            text-underline-offset: 3px;
            white-space: nowrap;
        }
        .spmb-check-link:hover { color: var(--gold); }
        @media (max-width: 720px) {
            .spmb-topbar-inner { justify-content: center; text-align: center; }
            .spmb-topbar-msg { justify-content: center; font-size: 12.5px; }
        }

        /* Navbar */
        .navbar {
            position: sticky;
            top: 0;
            z-index: 40;
            background: rgba(255, 255, 255, 0.94);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(10, 34, 56, 0.08);
        }

        .nav-inner {
            height: 74px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-logo {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: linear-gradient(145deg, #1b9f42, #0f6829);
            border: 2px solid var(--gold);
            color: var(--gold);
            font-weight: 900;
            font-size: 13px;
            display: grid;
            place-items: center;
            letter-spacing: 0.04em;
            box-shadow: 0 6px 16px rgba(22, 146, 58, 0.28);
            flex-shrink: 0;
        }

        .brand-title {
            font-size: 15px;
            font-weight: 800;
            color: var(--navy);
            line-height: 1.2;
            letter-spacing: 0.02em;
            white-space: nowrap;
        }

        .brand-sub {
            font-size: 11px;
            color: var(--muted);
            font-weight: 500;
            white-space: nowrap;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 22px;
            font-size: 13.5px;
            font-weight: 600;
            color: #2f465b;
        }

        .nav-links>a,
        .nav-drop-btn {
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 8px 2px;
        }

        .nav-links a:hover,
        .nav-drop-btn:hover {
            color: var(--blue);
        }

        .nav-drop {
            position: relative;
        }

        .nav-drop-btn {
            appearance: none;
            border: 0;
            background: transparent;
            color: inherit;
            font: inherit;
            font-weight: 600;
            cursor: pointer;
        }

        .nav-drop-btn .chev {
            font-size: 10px;
            transition: transform 0.16s ease;
        }

        .nav-drop.open .nav-drop-btn {
            color: var(--blue);
        }

        .nav-drop.open .nav-drop-btn .chev {
            transform: rotate(180deg);
        }

        .nav-drop-menu {
            display: none;
            position: absolute;
            top: calc(100% + 10px);
            left: 0;
            min-width: 220px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 8px;
            box-shadow: var(--shadow-lg);
            z-index: 60;
        }

        .nav-drop-menu::before {
            content: '';
            position: absolute;
            inset: -12px 0 auto 0;
            height: 12px;
        }

        .nav-drop.open .nav-drop-menu {
            display: grid;
            gap: 2px;
        }

        .nav-drop-menu a {
            display: flex;
            flex-direction: column;
            gap: 1px;
            padding: 9px 12px;
            border-radius: 10px;
            color: var(--navy);
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }

        .nav-drop-menu a small {
            font-size: 11px;
            font-weight: 500;
            color: var(--muted);
        }

        .nav-drop-menu a:hover {
            background: var(--surface-alt);
            color: var(--blue);
        }

        @media (hover: hover) and (min-width: 901px) {
            .nav-drop:hover .nav-drop-menu {
                display: grid;
                gap: 2px;
            }

            .nav-drop:hover .nav-drop-btn {
                color: var(--blue);
            }

            .nav-drop:hover .nav-drop-btn .chev {
                transform: rotate(180deg);
            }
        }

        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
            flex-shrink: 0;
        }

        .menu-toggle {
            display: none;
            width: 40px;
            height: 40px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: #fff;
            color: var(--navy);
            font-size: 18px;
            cursor: pointer;
        }

        /* Buttons */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 11px 20px;
            border-radius: 999px;
            font-size: 14px;
            font-weight: 700;
            border: 1px solid transparent;
            cursor: pointer;
            transition: transform 0.15s ease, filter 0.15s ease, background 0.15s ease;
            white-space: nowrap;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--blue-bright), var(--blue));
            color: #fff;
            box-shadow: 0 8px 22px rgba(10, 142, 192, 0.3);
        }

        .btn-primary:hover {
            filter: brightness(1.06);
        }

        .btn-green {
            background: linear-gradient(135deg, #1ea849, var(--green));
            color: #fff;
            box-shadow: 0 8px 22px rgba(22, 146, 58, 0.28);
        }

        .btn-green:hover {
            filter: brightness(1.06);
        }

        .btn-gold {
            background: var(--gold);
            color: var(--navy);
            box-shadow: 0 10px 24px rgba(246, 220, 42, 0.25);
        }

        .btn-gold:hover {
            filter: brightness(1.04);
        }

        .btn-ghost-light {
            background: rgba(255, 255, 255, 0.12);
            border-color: rgba(255, 255, 255, 0.28);
            color: #fff;
        }

        .btn-ghost-light:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .btn-outline {
            background: #fff;
            border-color: var(--border);
            color: var(--navy);
        }

        .btn-outline:hover {
            border-color: var(--blue);
            color: var(--blue);
        }

        /* Hero */
        .hero {
            position: relative;
            background: radial-gradient(circle at 80% 15%, rgba(23, 153, 207, 0.28), transparent 45%),
                linear-gradient(135deg, #071b2d 0%, #0d2f4b 58%, #0b3c39 100%);
            color: #fff;
            padding: 68px 0 88px;
            overflow: hidden;
        }

        .hero::after {
            content: '';
            position: absolute;
            inset: auto 0 0 0;
            height: 5px;
            background: linear-gradient(90deg, var(--green) 0%, var(--gold) 50%, var(--blue-bright) 100%);
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            gap: 44px;
            align-items: center;
        }

        .eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 13px;
            border-radius: 999px;
            background: rgba(22, 146, 58, 0.24);
            border: 1px solid rgba(246, 220, 42, 0.45);
            color: var(--gold);
            font-size: 11.5px;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            margin-bottom: 16px;
        }

        .hero h1 {
            margin: 0 0 16px;
            font-size: clamp(32px, 4.3vw, 48px);
            line-height: 1.15;
            letter-spacing: -0.02em;
            color: #fff;
        }

        .hero h1 span {
            color: var(--gold);
        }

        .hero-desc {
            margin: 0 0 18px;
            font-size: 15.5px;
            color: #d6e8f2;
            max-width: 550px;
        }

        .hero-meta-pills {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 26px;
        }

        .hero-pill {
            font-size: 12px;
            font-weight: 600;
            color: #eaf6ff;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 999px;
            padding: 5px 12px;
        }

        .hero-cta {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .hero-media {
            position: relative;
        }

        .hero-frame {
            border-radius: 20px;
            overflow: hidden;
            border: 3px solid rgba(255, 255, 255, 0.2);
            box-shadow: var(--shadow-lg);
            background: #0d2638;
        }

        .hero-frame img {
            width: 100%;
            aspect-ratio: 16 / 10;
            object-fit: cover;
        }

        .hero-badge {
            position: absolute;
            left: 16px;
            bottom: -20px;
            background: #fff;
            color: var(--navy);
            padding: 11px 16px;
            border-radius: 12px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
            font-size: 12px;
            line-height: 1.35;
            max-width: calc(100% - 32px);
        }

        .hero-badge strong {
            display: block;
            color: var(--green);
            font-size: 12.5px;
        }

        /* Stats ribbon */
        .stats-wrap {
            margin-top: -36px;
            position: relative;
            z-index: 5;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .stat-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px 22px;
            box-shadow: var(--shadow);
        }

        .stat-card strong {
            display: block;
            font-size: 30px;
            line-height: 1.1;
            color: var(--navy);
            margin-bottom: 4px;
        }

        .stat-card span {
            display: block;
            font-size: 13px;
            font-weight: 700;
            color: var(--navy-soft);
        }

        .stat-card small {
            display: block;
            font-size: 12px;
            color: var(--muted);
            margin-top: 2px;
        }

        .stats-foot {
            margin-top: 14px;
            text-align: center;
            font-size: 12.5px;
            color: var(--muted);
            font-weight: 500;
        }

        /* Sections */
        .section {
            padding: 74px 0;
        }

        .section-alt {
            background: var(--surface-alt);
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }

        .section-head {
            text-align: center;
            max-width: 700px;
            margin: 0 auto 42px;
        }

        .section-kicker {
            display: inline-block;
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--blue);
            margin-bottom: 8px;
        }

        .section-head h2 {
            margin: 0 0 10px;
            font-size: clamp(25px, 3vw, 34px);
            line-height: 1.2;
            color: var(--navy);
        }

        .section-head p {
            margin: 0;
            color: var(--muted);
            font-size: 15px;
        }

        .subsection-title {
            margin: 40px 0 18px;
            font-size: 19px;
            font-weight: 800;
            color: var(--navy);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .subsection-title::before {
            content: '';
            width: 5px;
            height: 20px;
            border-radius: 99px;
            background: linear-gradient(180deg, var(--green), var(--blue-bright));
        }

        /* Visi Misi */
        .vision-card {
            position: relative;
            background: linear-gradient(135deg, #0a2238 0%, #0e3852 62%, #0c4438 100%);
            color: #fff;
            border-radius: 22px;
            padding: 38px 44px;
            text-align: center;
            box-shadow: var(--shadow-lg);
            border: 2px solid rgba(246, 220, 42, 0.35);
            overflow: hidden;
            margin-bottom: 26px;
        }

        .vision-card::before,
        .vision-card::after {
            position: absolute;
            font: 700 120px/1 Georgia, serif;
            color: rgba(246, 220, 42, 0.14);
        }

        .vision-card::before {
            content: '“';
            top: 10px;
            left: 26px;
        }

        .vision-card::after {
            content: '”';
            bottom: -26px;
            right: 26px;
        }

        .vision-label {
            display: inline-block;
            color: var(--gold);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            margin-bottom: 14px;
        }

        .vision-quote {
            position: relative;
            margin: 0 auto;
            max-width: 780px;
            font-size: clamp(20px, 2.5vw, 27px);
            font-weight: 600;
            line-height: 1.48;
            color: #f4fafc;
        }

        .vision-quote strong {
            color: var(--gold);
        }

        .pillar-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .pillar-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 22px 20px;
            box-shadow: 0 6px 18px rgba(10, 34, 56, 0.04);
        }

        .pillar-letter {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--green), #0f6e2b);
            color: var(--gold);
            display: grid;
            place-items: center;
            font-size: 20px;
            font-weight: 900;
            margin-bottom: 12px;
            box-shadow: 0 6px 14px rgba(22, 146, 58, 0.22);
        }

        .pillar-card h3 {
            margin: 0 0 6px;
            font-size: 15.5px;
            color: var(--navy);
        }

        .pillar-card p {
            margin: 0;
            font-size: 13px;
            color: var(--muted);
        }

        .mission-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .mission-item {
            display: flex;
            gap: 14px;
            align-items: flex-start;
            background: var(--surface-alt);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 15px 18px;
        }

        .mission-num {
            width: 30px;
            height: 30px;
            border-radius: 9px;
            background: var(--navy);
            color: var(--gold);
            font-size: 12.5px;
            font-weight: 800;
            display: grid;
            place-items: center;
            flex-shrink: 0;
            margin-top: 2px;
        }

        .mission-item h4 {
            margin: 0 0 3px;
            font-size: 14.5px;
            color: var(--navy);
        }

        .mission-item p {
            margin: 0;
            font-size: 13px;
            color: var(--muted);
        }

        /* Departments */
        .dept-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 24px;
        }

        .dept-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 28px;
            box-shadow: var(--shadow);
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
        }

        .dept-card::before {
            content: '';
            position: absolute;
            inset: 0 0 auto 0;
            height: 5px;
            background: var(--blue-bright);
        }

        .dept-card.red::before {
            background: var(--red);
        }

        .dept-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            align-items: center;
            margin-bottom: 12px;
        }

        .dept-badge {
            display: inline-block;
            padding: 4px 11px;
            border-radius: 999px;
            font-size: 11.5px;
            font-weight: 800;
            letter-spacing: 0.04em;
            background: rgba(23, 153, 207, 0.12);
            color: var(--blue);
        }

        .dept-card.red .dept-badge {
            background: rgba(200, 30, 30, 0.12);
            color: var(--red);
        }

        .dept-badge-soft {
            background: rgba(22, 146, 58, 0.12);
            color: var(--green);
        }

        .dept-card h3 {
            margin: 0 0 4px;
            font-size: 22px;
            color: var(--navy);
        }

        .dept-tag {
            font-size: 13px;
            font-weight: 600;
            color: var(--blue);
            margin-bottom: 12px;
        }

        .dept-card.red .dept-tag {
            color: var(--red);
        }

        .dept-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 10px 18px;
            font-size: 12.5px;
            color: #31495e;
            background: var(--surface-alt);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 9px 12px;
            margin-bottom: 14px;
        }

        .dept-meta strong {
            color: var(--navy);
        }

        .dept-vision {
            margin: 0 0 18px;
            color: var(--muted);
            font-size: 13.5px;
            font-style: italic;
            padding-left: 12px;
            border-left: 3px solid var(--blue-bright);
        }

        .dept-card.red .dept-vision {
            border-left-color: var(--red);
        }

        .dept-sublabel {
            font-size: 11.5px;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: var(--navy);
            margin: 0 0 8px;
        }

        .chip-list {
            list-style: none;
            margin: 0 0 16px;
            padding: 0;
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 8px;
        }

        .chip-list:last-child {
            margin-bottom: 0;
        }

        .chip-list li {
            font-size: 12.5px;
            font-weight: 600;
            color: #294156;
            background: var(--surface-alt);
            border: 1px solid var(--border);
            border-radius: 9px;
            padding: 7px 10px;
        }

        .curriculum-strip {
            margin-top: 24px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 18px 22px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px 20px;
            box-shadow: 0 6px 20px rgba(10, 34, 56, 0.04);
        }

        .curr-item {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .curr-item strong {
            font-size: 14px;
            color: var(--navy);
        }

        .curr-item span {
            font-size: 12px;
            color: var(--muted);
        }

        /* Curriculum */
        .curr-highlight-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 24px;
        }

        .curr-stat-card {
            background: var(--surface-alt);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 16px 18px;
        }

        .curr-stat-card strong {
            display: block;
            font-size: 20px;
            line-height: 1.2;
            color: var(--navy);
            margin-bottom: 3px;
        }

        .curr-stat-card span {
            font-size: 12px;
            color: var(--muted);
            font-weight: 600;
        }

        .curr-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            justify-content: center;
            margin-bottom: 22px;
        }

        .curr-tab-btn {
            appearance: none;
            border: 1px solid var(--border);
            background: #fff;
            color: #2f465b;
            font: inherit;
            font-size: 13px;
            font-weight: 700;
            padding: 9px 17px;
            border-radius: 999px;
            cursor: pointer;
            transition: background 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }

        .curr-tab-btn:hover {
            border-color: var(--blue);
            color: var(--blue);
        }

        .curr-tab-btn.active {
            background: var(--blue);
            border-color: var(--blue);
            color: #fff;
        }

        .curr-panel {
            display: none;
        }

        .curr-panel.active {
            display: block;
        }

        .table-wrap {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow-x: auto;
            box-shadow: 0 8px 24px rgba(10, 34, 56, 0.05);
        }

        .curr-table {
            width: 100%;
            min-width: 640px;
            border-collapse: collapse;
            font-size: 13.5px;
        }

        .curr-table th,
        .curr-table td {
            padding: 11px 14px;
            border-bottom: 1px solid var(--border);
            text-align: left;
        }

        .curr-table th {
            background: var(--navy);
            color: #fff;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.03em;
        }

        .curr-table th.num,
        .curr-table td.num {
            text-align: center;
            white-space: nowrap;
        }

        .curr-table tr.group-row td {
            background: var(--surface-alt);
            color: var(--navy);
            font-weight: 800;
            font-size: 13px;
        }

        .curr-table tr.total-row td {
            background: #eef6fb;
            color: var(--navy);
            font-weight: 800;
            border-bottom: 0;
        }

        .elective-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .elective-card {
            background: var(--surface-alt);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 24px;
            border-top: 4px solid var(--blue-bright);
        }

        .elective-card.red {
            border-top-color: var(--red);
        }

        .elective-card h3 {
            margin: 0 0 14px;
            font-size: 17px;
            color: var(--navy);
        }

        .elective-item {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 14px 16px;
            margin-bottom: 10px;
        }

        .elective-item:last-child {
            margin-bottom: 0;
        }

        .elective-item strong {
            display: block;
            font-size: 14px;
            color: var(--navy);
            margin-bottom: 3px;
        }

        .elective-item p {
            margin: 0;
            font-size: 13px;
            color: var(--muted);
        }

        .pkl-grid {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 14px;
        }

        .pkl-step {
            background: var(--surface-alt);
            border: 1px solid var(--border);
            border-radius: 15px;
            padding: 18px 16px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .pkl-num {
            width: 30px;
            height: 30px;
            border-radius: 9px;
            background: var(--green);
            color: #fff;
            font-size: 13px;
            font-weight: 800;
            display: grid;
            place-items: center;
            margin-bottom: 2px;
        }

        .pkl-step h4 {
            margin: 0;
            font-size: 14px;
            color: var(--navy);
            line-height: 1.3;
        }

        .pkl-step p {
            margin: 0;
            font-size: 12.5px;
            color: var(--muted);
        }

        .assess-grid {
            display: grid;
            grid-template-columns: 1.15fr 0.85fr;
            gap: 20px;
        }

        .assess-card {
            background: var(--surface-alt);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 24px;
        }

        .assess-card h3 {
            margin: 0 0 14px;
            font-size: 17px;
            color: var(--navy);
        }

        .grade-row {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 13px 15px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .grade-row:last-child {
            margin-bottom: 0;
        }

        .grade-row strong {
            display: block;
            font-size: 13.5px;
            color: var(--navy);
        }

        .grade-row small {
            font-size: 12px;
            color: var(--muted);
        }

        .grade-pct {
            font-size: 20px;
            font-weight: 900;
            color: var(--blue);
            white-space: nowrap;
        }

        .cocurr-list {
            display: flex;
            flex-direction: column;
            gap: 9px;
            margin-bottom: 16px;
        }

        .cocurr-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 13px;
        }

        .cocurr-row strong {
            color: var(--navy);
        }

        .cocurr-row span {
            color: var(--green);
            font-weight: 700;
        }

        /* Portal NUrasi Shortcut Banner */
        .nurasi-banner {
            margin-top: 28px;
            background: linear-gradient(135deg, #0b3c2c 0%, #0d4b37 52%, #0a2e4a 100%);
            border: 2px solid rgba(246, 220, 42, 0.35);
            border-radius: 22px;
            padding: 28px;
            color: #fff;
            box-shadow: var(--shadow-lg);
            display: grid;
            grid-template-columns: 1fr 1.1fr;
            gap: 24px;
            align-items: center;
        }

        .nurasi-banner h3 {
            margin: 0 0 8px;
            font-size: clamp(21px, 2.5vw, 26px);
            line-height: 1.2;
            color: #fff;
        }

        .nurasi-banner p {
            margin: 0;
            font-size: 14px;
            color: #d9eee4;
        }

        .nurasi-cards {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
        }

        .nurasi-card {
            display: flex;
            flex-direction: column;
            gap: 6px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.22);
            border-radius: 16px;
            padding: 18px;
            color: #fff;
            transition: transform 0.15s ease, background 0.15s ease, border-color 0.15s ease;
        }

        .nurasi-card:hover {
            transform: translateY(-2px);
            background: rgba(255, 255, 255, 0.16);
            border-color: var(--gold);
        }

        .nurasi-card-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: rgba(246, 220, 42, 0.18);
            color: var(--gold);
            display: grid;
            place-items: center;
            font-size: 19px;
            margin-bottom: 2px;
        }

        .nurasi-card strong {
            font-size: 15.5px;
            color: #fff;
        }

        .nurasi-card small {
            font-size: 12.5px;
            line-height: 1.45;
            color: #d7ebf0;
            flex: 1;
        }

        .nurasi-card-cta {
            margin-top: 6px;
            font-size: 12.5px;
            font-weight: 800;
            color: var(--gold);
        }

        /* Principal, Teachers & Staff */
        .principal-card {
            display: grid;
            grid-template-columns: 220px 1fr;
            gap: 28px;
            align-items: center;
            background: linear-gradient(135deg, #0a2238 0%, #0f3854 65%, #0c4438 100%);
            color: #fff;
            border-radius: 22px;
            padding: 28px;
            box-shadow: var(--shadow-lg);
            border: 2px solid rgba(246, 220, 42, 0.35);
            margin-bottom: 24px;
        }

        .principal-photo {
            width: 100%;
            aspect-ratio: 3 / 4;
            border-radius: 16px;
            overflow: hidden;
            border: 3px solid var(--gold);
            box-shadow: 0 12px 28px rgba(0, 0, 0, 0.3);
            background: #9f1c1c;
        }

        .principal-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top center;
        }

        .principal-body .eyebrow {
            margin-bottom: 10px;
        }

        .principal-body h3 {
            margin: 0 0 6px;
            font-size: clamp(22px, 2.6vw, 28px);
            line-height: 1.2;
            color: #fff;
        }

        .principal-role {
            font-size: 14px;
            font-weight: 700;
            color: var(--gold);
            margin-bottom: 12px;
        }

        .principal-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 14px;
        }

        .principal-quote {
            margin: 0;
            font-size: 14.5px;
            line-height: 1.65;
            color: #e4f1f8;
            font-style: italic;
            padding-left: 14px;
            border-left: 3px solid var(--gold);
        }

        .ptk-stats {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 12px;
            margin-bottom: 22px;
        }

        .ptk-stat {
            background: var(--surface-alt);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 14px 16px;
            text-align: center;
        }

        .ptk-stat strong {
            display: block;
            font-size: 22px;
            line-height: 1.15;
            color: var(--navy);
        }

        .ptk-stat span {
            font-size: 12px;
            font-weight: 600;
            color: var(--muted);
        }

        .staff-filters {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            justify-content: center;
            margin-bottom: 22px;
        }

        .filter-btn {
            appearance: none;
            border: 1px solid var(--border);
            background: #fff;
            color: #2f465b;
            font: inherit;
            font-size: 13px;
            font-weight: 700;
            padding: 8px 16px;
            border-radius: 999px;
            cursor: pointer;
            transition: background 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }

        .filter-btn:hover {
            border-color: var(--blue);
            color: var(--blue);
        }

        .filter-btn.active {
            background: var(--navy);
            border-color: var(--navy);
            color: var(--gold);
        }

        .staff-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 16px;
        }

        .staff-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 6px 18px rgba(10, 34, 56, 0.05);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }

        .staff-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .staff-card.hidden {
            display: none;
        }

        .staff-photo-wrap {
            position: relative;
            aspect-ratio: 4 / 4.6;
            background: #eef3f7;
            overflow: hidden;
        }

        .staff-photo-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: top center;
        }

        .staff-status {
            position: absolute;
            top: 10px;
            right: 10px;
            font-size: 10.5px;
            font-weight: 800;
            letter-spacing: 0.04em;
            padding: 3px 8px;
            border-radius: 999px;
            background: rgba(10, 34, 56, 0.86);
            color: var(--gold);
        }

        .staff-body {
            padding: 13px 14px 14px;
            display: flex;
            flex-direction: column;
            gap: 4px;
            flex: 1;
        }

        .staff-name {
            margin: 0;
            font-size: 13.5px;
            font-weight: 800;
            line-height: 1.3;
            color: var(--navy);
        }

        .staff-role {
            font-size: 12px;
            font-weight: 700;
            color: var(--blue);
        }

        .staff-card.group-tbsm .staff-role {
            color: var(--red);
        }

        .staff-card.group-tendik .staff-role {
            color: var(--green);
        }

        .staff-extra {
            font-size: 11.5px;
            font-weight: 600;
            color: #2f465b;
            background: var(--surface-alt);
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 4px 8px;
            margin-top: 3px;
            line-height: 1.35;
        }

        .staff-edu {
            margin-top: auto;
            padding-top: 8px;
            border-top: 1px solid var(--border);
            font-size: 11.5px;
            color: var(--muted);
            font-weight: 500;
        }

        /* Partners & Achievements */
        .partner-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 20px;
        }

        .partner-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 22px;
            box-shadow: 0 8px 22px rgba(10, 34, 56, 0.05);
        }

        .partner-card h3 {
            margin: 0 0 14px;
            font-size: 15.5px;
            color: var(--navy);
        }

        .pill-wrap {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
        }

        .partner-pill {
            font-size: 12.5px;
            font-weight: 600;
            color: #1f3c52;
            background: var(--surface-alt);
            border: 1px solid var(--border);
            border-radius: 999px;
            padding: 6px 13px;
        }

        .achievement-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }

        .ach-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 18px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            box-shadow: 0 6px 18px rgba(10, 34, 56, 0.04);
        }

        .ach-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .ach-year {
            font-size: 11.5px;
            font-weight: 800;
            color: var(--navy);
            background: var(--gold);
            border-radius: 999px;
            padding: 2px 9px;
        }

        .ach-award {
            font-size: 11px;
            font-weight: 800;
            color: var(--green);
            text-align: right;
        }

        .ach-card h4 {
            margin: 0;
            font-size: 13.5px;
            line-height: 1.35;
            color: var(--navy);
            flex: 1;
        }

        .ach-winner {
            font-size: 12px;
            color: var(--muted);
            font-weight: 600;
            padding-top: 8px;
            border-top: 1px solid var(--border);
        }

        .extra-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }

        .extra-card {
            background: var(--surface-alt);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 16px;
        }

        .extra-card h4 {
            margin: 0 0 10px;
            font-size: 13.5px;
            color: var(--navy);
        }

        .habit-box {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 18px 20px;
        }

        .habit-box strong {
            display: block;
            font-size: 13.5px;
            color: var(--navy);
            margin-bottom: 10px;
        }

        .habit-pill {
            font-size: 12.5px;
            font-weight: 600;
            color: #145b2b;
            background: rgba(22, 146, 58, 0.09);
            border: 1px solid rgba(22, 146, 58, 0.22);
            border-radius: 999px;
            padding: 6px 13px;
        }

        /* Latest News */
        .news-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
            margin-bottom: 26px;
        }
        .news-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 18px;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            box-shadow: 0 8px 22px rgba(10, 34, 56, 0.05);
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .news-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }
        .news-thumb {
            aspect-ratio: 16 / 10;
            background: linear-gradient(135deg, #0d2f4b, #145b2b);
            overflow: hidden;
            display: grid;
            place-items: center;
            color: var(--gold);
            font-size: 12.5px;
            font-weight: 800;
        }
        .news-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .news-body {
            padding: 18px 20px 20px;
            display: flex;
            flex-direction: column;
            gap: 8px;
            flex: 1;
        }
        .news-meta {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            font-size: 11.5px;
            color: var(--muted);
        }
        .news-badge {
            padding: 3px 10px;
            border-radius: 999px;
            font-size: 11px;
            font-weight: 800;
            background: rgba(10, 142, 192, 0.12);
            color: var(--blue);
        }
        .news-card h3 {
            margin: 0;
            font-size: 16.5px;
            line-height: 1.35;
            color: var(--navy);
        }
        .news-card p {
            margin: 0;
            font-size: 13px;
            color: var(--muted);
            flex: 1;
        }
        .news-more {
            font-size: 13px;
            font-weight: 800;
            color: var(--green);
            margin-top: 4px;
        }
        @media (max-width: 960px) {
            .news-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 720px) {
            .news-grid { grid-template-columns: 1fr; }
        }

        /* Facilities & Digital Twin Banner */
        .building-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 18px;
            margin-bottom: 34px;
        }

        .building-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 22px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            box-shadow: 0 8px 22px rgba(10, 34, 56, 0.05);
        }

        .building-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }

        .code-pill {
            font-size: 11px;
            font-weight: 800;
            padding: 3px 9px;
            border-radius: 999px;
            background: rgba(10, 34, 56, 0.07);
            color: var(--navy);
        }

        .floor-pill {
            font-size: 11px;
            font-weight: 700;
            color: var(--green);
        }

        .building-card h3 {
            margin: 0;
            font-size: 16.5px;
            color: var(--navy);
            line-height: 1.3;
        }

        .building-card p {
            margin: 0;
            font-size: 13px;
            color: var(--muted);
            flex: 1;
        }

        .building-meta {
            display: flex;
            gap: 14px;
            padding-top: 10px;
            border-top: 1px solid var(--border);
            font-size: 12px;
            font-weight: 700;
            color: #2f465b;
        }

        .twin-banner {
            display: grid;
            grid-template-columns: 1.05fr 0.95fr;
            gap: 30px;
            align-items: center;
            background: linear-gradient(135deg, #0b2238 0%, #104061 100%);
            color: #fff;
            border-radius: 22px;
            padding: 28px;
            box-shadow: var(--shadow-lg);
        }

        .twin-banner img {
            width: 100%;
            border-radius: 14px;
            aspect-ratio: 16 / 10;
            object-fit: cover;
            border: 2px solid rgba(255, 255, 255, 0.16);
        }

        .twin-banner h3 {
            margin: 0 0 10px;
            font-size: 26px;
            line-height: 1.25;
        }

        .twin-banner p {
            margin: 0 0 22px;
            color: #d2e6f2;
            font-size: 14.5px;
        }

        /* Contact */
        .contact-grid {
            display: grid;
            grid-template-columns: 1.1fr 0.9fr;
            gap: 28px;
            align-items: stretch;
        }

        .contact-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 28px;
            display: flex;
            flex-direction: column;
            gap: 15px;
            box-shadow: var(--shadow);
        }

        .identity-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 10px;
            padding: 14px;
            border-radius: 14px;
            background: var(--surface-alt);
            border: 1px solid var(--border);
        }

        .identity-item small {
            display: block;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--muted);
        }

        .identity-item strong {
            font-size: 13px;
            color: var(--navy);
        }

        .contact-row {
            display: flex;
            gap: 12px;
            align-items: flex-start;
        }

        .contact-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            background: var(--surface-alt);
            border: 1px solid var(--border);
            display: grid;
            place-items: center;
            font-size: 17px;
            flex-shrink: 0;
        }

        .contact-row strong {
            display: block;
            font-size: 13.5px;
            color: var(--navy);
        }

        .contact-row span,
        .contact-row a {
            font-size: 13.5px;
            color: var(--muted);
        }

        .contact-row a:hover {
            color: var(--blue);
            text-decoration: underline;
        }

        .social-row {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            padding-top: 8px;
            border-top: 1px solid var(--border);
        }

        .social-pill {
            font-size: 12px;
            font-weight: 600;
            color: var(--navy-soft);
            background: var(--surface-alt);
            border: 1px solid var(--border);
            border-radius: 999px;
            padding: 5px 11px;
        }

        .social-pill strong {
            color: var(--navy);
        }

        .contact-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 4px;
        }

        .contact-media {
            border-radius: 20px;
            overflow: hidden;
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
            display: flex;
            flex-direction: column;
            background: #fff;
        }

        .contact-media img {
            width: 100%;
            flex: 1;
            min-height: 240px;
            object-fit: cover;
        }

        .contact-media-foot {
            padding: 16px 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        /* Footer */
        footer {
            background: var(--navy);
            color: #c8dce8;
            padding: 36px 0 28px;
            border-top: 4px solid var(--green);
        }

        .footer-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 18px;
        }

        .footer-links {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            font-size: 13.5px;
        }

        .footer-links a:hover {
            color: var(--gold);
        }

        .footer-copy {
            margin-top: 18px;
            padding-top: 18px;
            border-top: 1px solid rgba(255, 255, 255, 0.12);
            font-size: 12.5px;
            color: #93b0c4;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
        }

        @media (max-width: 1024px) {

            .achievement-grid,
            .extra-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .staff-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .pkl-grid {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }
        }

        @media (max-width: 960px) {

            .hero-grid,
            .twin-banner,
            .contact-grid,
            .partner-grid,
            .principal-card,
            .elective-grid,
            .assess-grid,
            .nurasi-banner {
                grid-template-columns: 1fr;
            }

            .principal-photo {
                max-width: 210px;
            }

            .stats-grid,
            .pillar-grid,
            .mission-grid,
            .ptk-stats,
            .curr-highlight-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .building-grid,
            .staff-grid,
            .pkl-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .hero {
                padding: 52px 0 74px;
            }

            .hero-badge {
                position: static;
                margin-top: 12px;
                display: inline-block;
            }
        }

        @media (max-width: 900px) {

            .nav-links,
            .nav-actions .btn {
                display: none;
            }

            .menu-toggle {
                display: grid;
                place-items: center;
            }

            .nav-links.open {
                display: flex;
                flex-direction: column;
                align-items: stretch;
                position: absolute;
                top: 74px;
                left: 0;
                right: 0;
                background: #fff;
                padding: 14px 20px 20px;
                border-bottom: 1px solid var(--border);
                box-shadow: var(--shadow);
                gap: 4px;
            }

            .nav-links.open>a,
            .nav-links.open .nav-drop-btn {
                width: 100%;
                justify-content: space-between;
                padding: 10px 4px;
            }

            .nav-drop-menu {
                position: static;
                box-shadow: none;
                border: 0;
                background: var(--surface-alt);
                margin-bottom: 6px;
                padding: 6px;
            }

            .nav-drop-menu::before {
                display: none;
            }
        }

        @media (max-width: 720px) {

            .dept-grid,
            .building-grid,
            .chip-list,
            .mission-grid,
            .identity-grid,
            .nurasi-cards {
                grid-template-columns: 1fr;
            }

            .stats-grid,
            .pillar-grid,
            .achievement-grid,
            .extra-grid,
            .ptk-stats,
            .staff-grid,
            .curr-highlight-grid,
            .pkl-grid {
                grid-template-columns: 1fr;
            }

            .vision-card {
                padding: 30px 22px;
            }

            .section {
                padding: 56px 0;
            }
        }
    </style>
</head>

<body>
    <div class="spmb-topbar" role="region" aria-label="Pengumuman pendaftaran SPMB">
        <div class="container spmb-topbar-inner">
            <div class="spmb-topbar-msg">
                <span class="spmb-live-pill"><span class="spmb-live-dot" aria-hidden="true"></span>Dibuka</span>
                <span><strong>SPMB {{ \App\Models\Admission::DEFAULT_ACADEMIC_YEAR }}:</strong> SMKS NU Tasikmalaya sudah mulai menerima pendaftaran murid baru (PPLG &amp; TBSM)!</span>
            </div>
            <div class="spmb-topbar-actions">
                <a href="{{ route('spmb.index') }}" class="spmb-cta-btn">Daftar Sekarang →</a>
                <a href="{{ route('spmb.check') }}" class="spmb-check-link">Cek Status</a>
            </div>
        </div>
    </div>

    <header class="navbar">
        <div class="container nav-inner">
            <a href="{{ route('home') }}" class="brand">
                <div class="brand-logo">NU</div>
                <div>
                    <div class="brand-title">SMKS NU TASIKMALAYA</div>
                    <div class="brand-sub">LP Ma'arif NU • NPSN {{ $school['npsn'] }}</div>
                </div>
            </a>

            <nav id="navLinks" class="nav-links" aria-label="Navigasi utama">
                <div class="nav-drop">
                    <button class="nav-drop-btn" type="button" aria-expanded="false">
                        Profil <span class="chev">▾</span>
                    </button>
                    <div class="nav-drop-menu">
                        <a href="#visi-misi">Visi &amp; Misi<small>Nilai BAIK &amp; 10 misi sekolah</small></a>
                        <a href="#guru">Guru &amp; Tendik<small>Kepala sekolah &amp; 33 PTK</small></a>
                        <a href="#mitra">Mitra &amp; Prestasi<small>DUDI, lomba &amp; ekskul</small></a>
                    </div>
                </div>

                <div class="nav-drop">
                    <button class="nav-drop-btn" type="button" aria-expanded="false">
                        Akademik <span class="chev">▾</span>
                    </button>
                    <div class="nav-drop-menu">
                        <a href="#jurusan">Program Keahlian<small>PPLG (RPL) &amp; TO (TBSM)</small></a>
                        <a href="#kurikulum">Kurikulum {{ $school['academic_year'] }}<small>Struktur JP, PKL &amp;
                                asesmen</small></a>
                        <a href="{{ route('spmb.index') }}">Pendaftaran SPMB<small>Formulir murid baru online</small></a>
                        <a href="{{ route('spmb.check') }}">Cek Status SPMB<small>Pantau verifikasi berkas</small></a>
                        <a href="{{ $school['nurasi_url'] }}" target="_blank" rel="noopener noreferrer">Portal NUrasi
                            ↗<small>Login siswa &amp; guru</small></a>
                    </div>
                </div>

                <a href="{{ route('news.index') }}">Berita</a>
                <a href="#fasilitas">Fasilitas</a>
                <a href="#kontak">Kontak</a>
            </nav>

            <div class="nav-actions">
                <a href="{{ $school['nurasi_url'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline"
                    style="padding:9px 15px;font-size:13px;">Portal NUrasi</a>
                <a href="{{ route('campus.index') }}" class="btn btn-primary"
                    style="padding:9px 16px;font-size:13px;">Tur Kampus 3D</a>
                <button id="menuToggle" class="menu-toggle" type="button" aria-label="Buka menu">☰</button>
            </div>
        </div>
    </header>

    <main>
        <!-- Hero -->
        <section id="beranda" class="hero">
            <div class="container hero-grid">
                <div>
                    <span class="eyebrow">{{ $hero['eyebrow'] }}</span>
                    <h1>{!! $hero['title_html'] !!}</h1>
                    <p class="hero-desc">{{ $hero['description'] }}</p>
                    <div class="hero-meta-pills">
                        <span class="hero-pill">NPSN: {{ $school['npsn'] }}</span>
                        <span class="hero-pill">Tahun Ajaran {{ $school['academic_year'] }}</span>
                        <span class="hero-pill">Berdiri {{ $school['founded'] }}</span>
                    </div>
                    <div class="hero-cta">
                        <a href="{{ route('spmb.index') }}" class="btn btn-gold">Daftar SPMB →</a>
                        <a href="{{ route('campus.index') }}" class="btn btn-green">Jelajahi Kampus 3D</a>
                        <a href="{{ $school['nurasi_url'] }}" target="_blank" rel="noopener noreferrer"
                            class="btn btn-ghost-light">Login NUrasi ↗</a>
                    </div>
                </div>

                <div class="hero-media">
                    <div class="hero-frame">
                        @if ($hero['is_custom_image'])
                            <img src="{{ $hero['image_url'] }}" alt="{{ $hero['title'] }}" width="1280" height="720"
                                fetchpriority="high" decoding="async">
                        @else
                            <picture>
                                <source srcset="{{ asset('images/hero-smks-nu.webp') }}" type="image/webp">
                                <img src="{{ asset('images/hero-smks-nu.jpg') }}"
                                    alt="Tampak depan gedung SMKS NU Tasikmalaya" width="1280" height="720"
                                    fetchpriority="high" decoding="async">
                            </picture>
                        @endif
                    </div>
                    <div class="hero-badge">
                        <strong>{{ $hero['badge_title'] }}</strong>
                        {{ $hero['badge_subtitle'] }}
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats Ribbon -->
        <div class="container stats-wrap">
            <div class="stats-grid">
                <div class="stat-card">
                    <strong>{{ $summary['students_total'] }}</strong>
                    <span>Siswa Aktif</span>
                    <small>{{ $summary['rombel_total'] }} Rombel • TA {{ $school['academic_year'] }}</small>
                </div>
                <div class="stat-card">
                    <strong>{{ $summary['teachers_total'] }}</strong>
                    <span>Guru &amp; {{ $summary['staff_total'] }} Tendik</span>
                    <small>Pendidik &amp; Tenaga Kependidikan</small>
                </div>
                <div class="stat-card">
                    <strong>{{ $summary['partners_total'] }}+</strong>
                    <span>Mitra DUDI &amp; PKL</span>
                    <small>Industri, TeFA &amp; Perguruan Tinggi</small>
                </div>
                <div class="stat-card">
                    <strong>{{ $summary['rooms_count'] }}</strong>
                    <span>Ruang Terdata</span>
                    <small>{{ number_format($summary['facility_units_total'], 0, ',', '.') }} Unit Sarana di
                        {{ $summary['buildings_count'] }} Gedung</small>
                </div>
            </div>
            <div class="stats-foot">
                SK Pendirian {{ $school['sk'] }} • Kapasitas Total Ruang
                {{ number_format($summary['total_capacity'], 0, ',', '.') }} • Target Lulusan BMW (Bekerja, Melanjutkan,
                Wirausaha)
            </div>
        </div>

        <!-- Visi & Misi -->
        <section id="visi-misi" class="section">
            <div class="container">
                <div class="section-head">
                    <span class="section-kicker">Arah &amp; Komitmen Sekolah</span>
                    <h2>Visi, Nilai BAIK &amp; 10 Misi Sekolah</h2>
                    <p>Berdasarkan Kurikulum Satuan Pendidikan (KSP) Tahun Ajaran {{ $school['academic_year'] }} sebagai
                        fondasi mutu pendidikan.</p>
                </div>

                <div class="vision-card">
                    <div class="vision-label">Visi SMKS NU Tasikmalaya</div>
                    <p class="vision-quote">
                        “Menjadi pusat pendidikan yang menghasilkan lulusan <strong>BAIK</strong> dan menjadi solusi
                        teknologi di Kota Tasikmalaya pada Tahun <strong>2028</strong>”
                    </p>
                </div>

                <div class="pillar-grid">
                    @foreach ($baikPillars as $pillar)
                        <article class="pillar-card">
                            <div class="pillar-letter">{{ $pillar['letter'] }}</div>
                            <h3>{{ $pillar['title'] }}</h3>
                            <p>{{ $pillar['desc'] }}</p>
                        </article>
                    @endforeach
                </div>

                <h3 class="subsection-title">10 Misi Sekolah</h3>
                <div class="mission-grid">
                    @foreach ($missions as $index => $mission)
                        <div class="mission-item">
                            <div class="mission-num">{{ $index + 1 }}</div>
                            <div>
                                <h4>{{ $mission['title'] }}</h4>
                                <p>{{ $mission['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Program Keahlian -->
        <section id="jurusan" class="section section-alt">
            <div class="container">
                <div class="section-head">
                    <span class="section-kicker">Kompetensi Keahlian</span>
                    <h2>Program Keahlian Unggulan</h2>
                    <p>Dua bidang kejuruan terakreditasi yang didukung Teaching Factory (TeFA) dan kemitraan industri
                        nasional.</p>
                </div>

                <div class="dept-grid">
                    @foreach ($departments as $dept)
                        <article class="dept-card {{ $dept['accent'] }}">
                            <div class="dept-badges">
                                <span class="dept-badge">{{ $dept['code'] }}</span>
                                <span class="dept-badge dept-badge-soft">{{ $dept['accreditation'] }}</span>
                            </div>
                            <h3>{{ $dept['name'] }}</h3>
                            <div class="dept-tag">{{ $dept['tagline'] }}</div>

                            <div class="dept-meta">
                                <span><strong>Siswa:</strong> {{ $dept['students'] }}</span>
                                <span><strong>Kaprodi:</strong> {{ $dept['head'] }}</span>
                            </div>

                            <p class="dept-vision">“{{ $dept['vision'] }}”</p>

                            <p class="dept-sublabel">Prospek Karier Lulusan</p>
                            <ul class="chip-list">
                                @foreach ($dept['careers'] as $career)
                                    <li>→ {{ $career }}</li>
                                @endforeach
                            </ul>

                            <p class="dept-sublabel">Fasilitas &amp; TeFA</p>
                            <ul class="chip-list">
                                @foreach ($dept['facilities'] as $facility)
                                    <li>✓ {{ $facility }}</li>
                                @endforeach
                            </ul>
                        </article>
                    @endforeach
                </div>

                <div class="curriculum-strip">
                    <div class="curr-item">
                        <strong>70% Praktik / 30% Umum</strong>
                        <span>Proporsi Kurikulum Kejuruan</span>
                    </div>
                    <div class="curr-item">
                        <strong>Sistem Blok</strong>
                        <span>Pembelajaran Fokus &amp; Efektif</span>
                    </div>
                    <div class="curr-item">
                        <strong>PKL 18 Minggu (792 JP)</strong>
                        <span>Praktik Kerja Lapangan Kelas XII</span>
                    </div>
                    <div class="curr-item">
                        <strong>Lulusan BMW</strong>
                        <span>Bekerja • Melanjutkan • Wirausaha</span>
                    </div>
                    <div class="curr-item">
                        <strong>NUrasi &amp;</strong>
                        <span>Platform Digital Hybrid Learning</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Kurikulum Merdeka -->
        <section id="kurikulum" class="section">
            <div class="container">
                <div class="section-head">
                    <span class="section-kicker">Kurikulum Satuan Pendidikan (KSP)</span>
                    <h2>Struktur Kurikulum {{ $school['academic_year'] }}</h2>
                    <p>{{ $curriculum['overview']['regulation'] }} — terintegrasi dengan budaya Aswaja An-Nahdliyah dan
                        kebutuhan dunia industri.</p>
                </div>

                <div class="curr-highlight-grid">
                    <div class="curr-stat-card">
                        <strong>{{ $curriculum['overview']['total_jp'] }}</strong>
                        <span>Total Beban Studi ({{ $curriculum['overview']['intra_jp'] }} Intra +
                            {{ $curriculum['overview']['p5_jp'] }} P5)</span>
                    </div>
                    <div class="curr-stat-card">
                        <strong>{{ $curriculum['overview']['practice_ratio'] }}</strong>
                        <span>Proporsi Pembelajaran Kejuruan</span>
                    </div>
                    <div class="curr-stat-card">
                        <strong>792 JP (18 Minggu)</strong>
                        <span>PKL Sistem Blok Tuntas Kelas XII</span>
                    </div>
                    <div class="curr-stat-card">
                        <strong>53% / 20% / 27%</strong>
                        <span>Bobot Formatif / PSTS / PSAS-PSAT</span>
                    </div>
                </div>

                <div class="curr-tabs" role="tablist" aria-label="Informasi kurikulum">
                    <button class="curr-tab-btn active" type="button" data-curr-tab="struktur">Struktur Jam
                        (JP)</button>
                    <button class="curr-tab-btn" type="button" data-curr-tab="pilihan">Mapel Pilihan (216 JP)</button>
                    <button class="curr-tab-btn" type="button" data-curr-tab="pkl">PKL &amp; Sertifikasi</button>
                    <button class="curr-tab-btn" type="button" data-curr-tab="asesmen">Kokurikuler, Asesmen &amp;
                        Kalender</button>
                </div>

                <div id="curr-panel-struktur" class="curr-panel active">
                    <div class="table-wrap">
                        <table class="curr-table">
                            <thead>
                                <tr>
                                    <th>Mata Pelajaran</th>
                                    <th class="num">Kelas X</th>
                                    <th class="num">Kelas XI</th>
                                    <th class="num">Kelas XII (Sem 5 / 6)</th>
                                    <th class="num">Total JP</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($curriculum['structure'] as $group)
                                    <tr class="group-row">
                                        <td colspan="5">{{ $group['group'] }}</td>
                                    </tr>
                                    @foreach ($group['rows'] as $row)
                                        <tr>
                                            <td>{{ $row['subject'] }}</td>
                                            <td class="num">{{ $row['x'] }}</td>
                                            <td class="num">{{ $row['xi'] }}</td>
                                            <td class="num">{{ $row['xii'] }}</td>
                                            <td class="num">{{ $row['total_jp'] }}</td>
                                        </tr>
                                    @endforeach
                                @endforeach
                                <tr class="total-row">
                                    <td>TOTAL JAM PER MINGGU / KESELURUHAN</td>
                                    <td class="num">{{ $curriculum['overview']['weekly_totals']['x'] }}</td>
                                    <td class="num">{{ $curriculum['overview']['weekly_totals']['xi'] }}</td>
                                    <td class="num">{{ $curriculum['overview']['weekly_totals']['xii'] }}</td>
                                    <td class="num">{{ $curriculum['overview']['total_jp'] }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div id="curr-panel-pilihan" class="curr-panel">
                    <div class="elective-grid">
                        @foreach ($curriculum['electives'] as $elective)
                            <article class="elective-card {{ $elective['accent'] }}">
                                <h3>{{ $elective['department'] }}</h3>
                                @foreach ($elective['subjects'] as $subject)
                                    <div class="elective-item">
                                        <strong>{{ $subject['name'] }}</strong>
                                        <p>{{ $subject['desc'] }}</p>
                                    </div>
                                @endforeach
                            </article>
                        @endforeach
                    </div>
                </div>

                <div id="curr-panel-pkl" class="curr-panel">
                    <div class="pkl-grid">
                        @foreach ($curriculum['pklSteps'] as $index => $step)
                            <article class="pkl-step">
                                <div class="pkl-num">{{ $index + 1 }}</div>
                                <h4>{{ $step['title'] }}</h4>
                                <p>{{ $step['desc'] }}</p>
                            </article>
                        @endforeach
                    </div>
                </div>

                <div id="curr-panel-asesmen" class="curr-panel">
                    <div class="assess-grid">
                        <div class="assess-card">
                            <h3>Formulasi Nilai Akhir Rapor</h3>
                            @foreach ($curriculum['assessment']['grading'] as $item)
                                <div class="grade-row">
                                    <div>
                                        <strong>{{ $item['label'] }}</strong>
                                        <small>{{ $item['note'] }}</small>
                                    </div>
                                    <div class="grade-pct">{{ $item['percent'] }}</div>
                                </div>
                            @endforeach
                        </div>
                        <div class="assess-card">
                            <h3>Kokurikuler Literasi &amp; Numerasi</h3>
                            <p style="margin:0 0 12px;font-size:13px;color:var(--muted);">
                                Dilaksanakan melalui Sistem Blok Pekan Kokurikuler bertema <em>“Smart Solution for
                                    Industry”</em> dan Gerakan 7 KAIH (Gemar Belajar).
                            </p>
                            <div class="cocurr-list">
                                @foreach ($curriculum['assessment']['cocurricular'] as $cocurr)
                                    <div class="cocurr-row">
                                        <strong>{{ $cocurr['level'] }}</strong>
                                        <span>{{ $cocurr['hours'] }}</span>
                                    </div>
                                @endforeach
                            </div>
                            <a href="{{ $curriculum['overview']['calendar_url'] }}" target="_blank"
                                rel="noopener noreferrer" class="btn btn-primary" style="width:100%;">
                                Lihat Kalender Pendidikan {{ $school['academic_year'] }} →
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Portal Akademik NUrasi -->
                <div id="portal-nurasi" class="nurasi-banner">
                    <div>
                        <span class="eyebrow" style="margin-bottom:10px;">Portal Akademik Digital</span>
                        <h3>Akses Sistem Akademik NUrasi</h3>
                        <p>
                            Masuk langsung ke platform pembelajaran dan administrasi akademik resmi
                            {{ $school['name'] }} di <strong>nurasi.com</strong> — mendukung pembelajaran hybrid bagi
                            seluruh siswa dan guru.
                        </p>
                    </div>
                    <div class="nurasi-cards">
                        <a href="{{ $school['nurasi_url'] }}" target="_blank" rel="noopener noreferrer"
                            class="nurasi-card">
                            <span class="nurasi-card-icon">🎓</span>
                            <strong>Masuk Siswa</strong>
                            <small>Akses jadwal pelajaran, materi belajar, tugas, presensi, dan nilai akademik.</small>
                            <span class="nurasi-card-cta">Buka nurasi.com →</span>
                        </a>
                        <a href="{{ $school['nurasi_url'] }}" target="_blank" rel="noopener noreferrer"
                            class="nurasi-card">
                            <span class="nurasi-card-icon">👩‍🏫</span>
                            <strong>Masuk Guru &amp; PTK</strong>
                            <small>Kelola pembelajaran hybrid, jurnal mengajar, presensi, serta asesmen siswa.</small>
                            <span class="nurasi-card-cta">Buka nurasi.com →</span>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Kepala Sekolah, Guru & Tenaga Kependidikan -->
        <section id="guru" class="section section-alt">
            <div class="container">
                <div class="section-head">
                    <span class="section-kicker">Pendidik &amp; Tenaga Kependidikan</span>
                    <h2>Kepala Sekolah, Guru &amp; Tendik</h2>
                    <p>Profil publik pimpinan, dewan guru, dan tenaga kependidikan {{ $school['name'] }} berdasarkan KSP
                        Tahun Ajaran {{ $school['academic_year'] }}.</p>
                </div>

                <article class="principal-card">
                    <div class="principal-photo">
                        <img src="{{ asset($principal['photo']) }}"
                            alt="{{ $principal['name'] }} — {{ $principal['role'] }}" width="116" height="156"
                            loading="lazy" decoding="async">
                    </div>
                    <div class="principal-body">
                        <span class="eyebrow">Pimpinan Sekolah • {{ $principal['role'] }}</span>
                        <h3>{{ $principal['name'] }}</h3>
                        <div class="principal-role">{{ $principal['education'] }}</div>
                        <div class="principal-meta">
                            <span class="hero-pill">{{ $principal['status'] }}</span>
                            <span class="hero-pill">{{ $principal['tenure'] }}</span>
                            <span class="hero-pill">TMT Kepala Sekolah: {{ $principal['tmt'] }}</span>
                        </div>
                        <p class="principal-quote">“{{ $principal['greeting'] }}”</p>
                    </div>
                </article>

                <div class="ptk-stats">
                    <div class="ptk-stat">
                        <strong>{{ $ptkSummary['teachers_total'] }}</strong>
                        <span>Total Guru ({{ $ptkSummary['gty_total'] }} GTY • {{ $ptkSummary['gtt_total'] }}
                            GTT)</span>
                    </div>
                    <div class="ptk-stat">
                        <strong>{{ $ptkSummary['certified_teachers'] }}</strong>
                        <span>Guru Bersertifikat Pendidik</span>
                    </div>
                    <div class="ptk-stat">
                        <strong>{{ $ptkSummary['productive_teachers'] }}</strong>
                        <span>Guru Produktif Kejuruan</span>
                    </div>
                    <div class="ptk-stat">
                        <strong>{{ $ptkSummary['staff_total'] }}</strong>
                        <span>Tenaga Kependidikan (Tendik)</span>
                    </div>
                </div>

                <div class="staff-filters" role="tablist" aria-label="Filter guru dan tenaga kependidikan">
                    <button class="filter-btn active" type="button" data-filter="leadership">Pimpinan &amp; Kaprodi
                        (8)</button>
                    <button class="filter-btn" type="button" data-filter="all">Semua
                        ({{ count($staffDirectory) }})</button>
                    <button class="filter-btn" type="button" data-filter="pplg">Produktif PPLG (6)</button>
                    <button class="filter-btn" type="button" data-filter="tbsm">Produktif TBSM (4)</button>
                    <button class="filter-btn" type="button" data-filter="umum">Mapel Umum &amp; PAI (16)</button>
                    <button class="filter-btn" type="button" data-filter="tendik">Tendik
                        ({{ $ptkSummary['staff_total'] }})</button>
                </div>

                <div id="staffGrid" class="staff-grid">
                    @foreach ($staffDirectory as $person)
                    @php($isPrincipal = $person['id'] === 1)
                    <article
                        class="staff-card group-{{ $person['group'] }} {{ $person['leadership'] && !$isPrincipal ? '' : 'hidden' }}"
                        data-group="{{ $person['group'] }}"
                        data-leadership="{{ $person['leadership'] && !$isPrincipal ? '1' : '0' }}">
                        <div class="staff-photo-wrap">
                            <img src="{{ asset($person['photo']) }}" alt="{{ $person['name'] }}" width="116"
                                height="156" loading="lazy" decoding="async">
                            <span class="staff-status">{{ $person['status'] }}</span>
                        </div>
                        <div class="staff-body">
                            <h4 class="staff-name">{{ $person['name'] }}</h4>
                            <div class="staff-role">{{ $person['role'] }}</div>
                            @if (!empty($person['extra']))
                                <div class="staff-extra">{{ $person['extra'] }}</div>
                            @endif
                            <div class="staff-edu">{{ $person['education'] }}</div>
                        </div>
                    </article>
                    @endforeach
                </div>
            </div>
        </section>

        <!-- Mitra, Prestasi & Ekstrakurikuler -->
        <section id="mitra" class="section">
            <div class="container">
                <div class="section-head">
                    <span class="section-kicker">Link &amp; Match Industri</span>
                    <h2>Mitra Industri, TeFA &amp; Perguruan Tinggi</h2>
                    <p>Berkolaborasi dengan {{ $summary['partners_total'] }}+ mitra dunia usaha, industri, dan perguruan
                        tinggi untuk penyelarasan kurikulum serta PKL.</p>
                </div>

                <div class="partner-grid">
                    @foreach ($partners as $partnerGroup)
                        <div class="partner-card">
                            <h3>{{ $partnerGroup['group'] }}</h3>
                            <div class="pill-wrap">
                                @foreach ($partnerGroup['items'] as $partner)
                                    <span class="partner-pill">{{ $partner }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>

                <div id="prestasi" style="padding-top:16px;">
                    <h3 class="subsection-title">Prestasi Siswa (2021–2026)</h3>
                    <div class="achievement-grid">
                        @foreach ($achievements as $achievement)
                            <article class="ach-card">
                                <div class="ach-top">
                                    <span class="ach-year">{{ $achievement['year'] }}</span>
                                    <span class="ach-award">{{ $achievement['award'] }}</span>
                                </div>
                                <h4>{{ $achievement['event'] }}</h4>
                                <div class="ach-winner">{{ $achievement['winner'] }}</div>
                            </article>
                        @endforeach
                    </div>
                </div>

                <h3 class="subsection-title">Ekstrakurikuler &amp; Pembiasaan Ke-NU-an</h3>
                <div class="extra-grid">
                    @foreach ($extracurriculars as $extra)
                        <div class="extra-card">
                            <h4>{{ $extra['group'] }}</h4>
                            <div class="pill-wrap">
                                @foreach ($extra['items'] as $item)
                                    <span class="partner-pill">{{ $item }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="habit-box">
                    <strong>Budaya Sekolah &amp; Pembiasaan Karakter</strong>
                    <div class="pill-wrap">
                        @foreach ($habits as $habit)
                            <span class="habit-pill">✓ {{ $habit }}</span>
                        @endforeach
                    </div>
                </div>
            </div>
        </section>

        <!-- Berita & Pengumuman Terbaru -->
        <section id="berita" class="section section-alt">
            <div class="container">
                <div class="section-head">
                    <span class="section-kicker">Kabar &amp; Pengumuman</span>
                    <h2>Berita Sekolah Terbaru</h2>
                    <p>Informasi resmi kegiatan, prestasi siswa, dan agenda akademik {{ $school['name'] }}.</p>
                </div>

                @if ($latestArticles->isEmpty())
                    <div style="background:#fff;border:1px dashed var(--border);border-radius:18px;padding:32px;text-align:center;color:var(--muted);">
                        Belum ada berita yang dipublikasikan. Admin dapat menulis berita melalui <a href="{{ route('admin.login') }}" style="color:var(--blue);font-weight:700;">Panel Admin Berita</a>.
                    </div>
                @else
                    <div class="news-grid">
                        @foreach ($latestArticles as $article)
                            <article class="news-card">
                                <a href="{{ route('news.show', $article) }}" class="news-thumb">
                                    @if ($article->imageUrl())
                                        <img src="{{ $article->imageUrl() }}" alt="{{ $article->title }}" loading="lazy" decoding="async">
                                    @else
                                        SMKS NU TASIKMALAYA
                                    @endif
                                </a>
                                <div class="news-body">
                                    <div class="news-meta">
                                        <span class="news-badge">{{ $article->categoryLabel() }}</span>
                                        <span>{{ optional($article->published_at)->translatedFormat('d M Y') }}</span>
                                    </div>
                                    <h3><a href="{{ route('news.show', $article) }}">{{ $article->title }}</a></h3>
                                    <p>{{ $article->excerpt }}</p>
                                    <a href="{{ route('news.show', $article) }}" class="news-more">Baca selengkapnya →</a>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div style="text-align:center;display:flex;justify-content:center;gap:12px;flex-wrap:wrap;">
                        <a href="{{ route('news.index') }}" class="btn btn-primary">Lihat Semua Berita →</a>
                        <a href="{{ route('admin.login') }}" class="btn btn-outline">Kelola Berita (Admin)</a>
                    </div>
                @endif
            </div>
        </section>

        <!-- Fasilitas & Digital Twin -->
        <section id="fasilitas" class="section">
            <div class="container">
                <div class="section-head">
                    <span class="section-kicker">Sarana &amp; Prasarana</span>
                    <h2>Gedung &amp; Fasilitas Kampus</h2>
                    <p>Data gedung, jumlah ruang, serta unit sarana diambil langsung dari sistem inventaris digital
                        sekolah.</p>
                </div>

                <div class="building-grid">
                    @foreach ($buildings as $building)
                        <article class="building-card">
                            <div class="building-top">
                                <span class="code-pill">{{ $building->code }}</span>
                                <span class="floor-pill">{{ $building->floors_count }} Lantai</span>
                            </div>
                            <h3>{{ $building->name }}</h3>
                            <p>{{ $building->description }}</p>
                            <div class="building-meta">
                                <span>{{ $building->rooms_count }} Ruang</span>
                                <span>{{ $building->facility_items_count }} Jenis Sarana</span>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="twin-banner">
                    <div>
                        <span class="eyebrow" style="margin-bottom:12px;">Inovasi Digital Sekolah</span>
                        <h3>Digital Twin 3D &amp; Manajemen Sarpras</h3>
                        <p>
                            Jelajahi seluruh gedung 3 lantai SMKS NU Tasikmalaya secara interaktif — mulai dari gerbang
                            utama, Pos Satpam &amp; Ruang BP/BK, Ruang UKS, bengkel servis motor RPS TBSM, mural Visi
                            Misi, hingga mode X-Ray, Exploded View, pratinjau kanopi, dan input sarana interior setiap
                            ruangan.
                        </p>
                        <a href="{{ route('campus.index') }}" class="btn btn-gold">Buka Visualisasi 3D &amp; Sarpras
                            →</a>
                    </div>
                    <picture>
                        <source srcset="{{ asset('images/campus-yard.webp') }}" type="image/webp">
                        <img src="{{ asset('images/campus-yard.jpg') }}"
                            alt="Lapangan tengah dan sayap timur SMKS NU Tasikmalaya" width="1280" height="720"
                            loading="lazy" decoding="async">
                    </picture>
                </div>
            </div>
        </section>

        <!-- Kontak & Identitas Resmi -->
        <section id="kontak" class="section section-alt">
            <div class="container">
                <div class="section-head">
                    <span class="section-kicker">Informasi &amp; Identitas Resmi</span>
                    <h2>Hubungi &amp; Kunjungi Kampus</h2>
                    <p>Informasi resmi sekolah berdasarkan KSP Tahun Ajaran {{ $school['academic_year'] }}.</p>
                </div>

                <div class="contact-grid">
                    <div class="contact-card">
                        <div class="identity-grid">
                            <div class="identity-item">
                                <small>NPSN</small>
                                <strong>{{ $school['npsn'] }}</strong>
                            </div>
                            <div class="identity-item">
                                <small>Akreditasi</small>
                                <strong>{{ $school['accreditation'] }}</strong>
                            </div>
                            <div class="identity-item">
                                <small>Berdiri &amp; SK</small>
                                <strong>{{ $school['founded'] }} • {{ $school['sk'] }}</strong>
                            </div>
                            <div class="identity-item">
                                <small>Luas Tanah Wakaf</small>
                                <strong>{{ $summary['land_area'] }}</strong>
                            </div>
                            <div class="identity-item">
                                <small>Kepala Sekolah</small>
                                <strong>{{ $school['principal'] }}</strong>
                            </div>
                            <div class="identity-item">
                                <small>Ketua Komite</small>
                                <strong>{{ $school['committee_chair'] }}</strong>
                            </div>
                        </div>

                        <div class="contact-row">
                            <div class="contact-icon">📍</div>
                            <div>
                                <strong>Alamat Kampus</strong>
                                <span>{{ $school['address'] }}</span>
                            </div>
                        </div>
                        <div class="contact-row">
                            <div class="contact-icon">☎</div>
                            <div>
                                <strong>Telepon &amp; WhatsApp Resmi</strong>
                                <span>{{ $school['phone'] }} • <a href="{{ $school['whatsapp_url'] }}" target="_blank"
                                        rel="noopener noreferrer">{{ $school['whatsapp'] }}</a></span>
                            </div>
                        </div>
                        <div class="contact-row">
                            <div class="contact-icon">✉</div>
                            <div>
                                <strong>Email &amp; Website</strong>
                                <span>
                                    <a href="mailto:{{ $school['email'] }}">{{ $school['email'] }}</a> •
                                    <a href="https://{{ $school['website'] }}" target="_blank"
                                        rel="noopener noreferrer">{{ $school['website'] }}</a>
                                </span>
                            </div>
                        </div>
                        <div class="contact-row">
                            <div class="contact-icon">🏍</div>
                            <div>
                                <strong>Layanan Servis Motor Masyarakat</strong>
                                <span>Melalui gerbang khusus RPS TBSM (R.06) di sisi Jalan Argasari.</span>
                            </div>
                        </div>

                        <div class="social-row">
                            @foreach ($school['socials'] as $social)
                                <span class="social-pill"><strong>{{ $social['label'] }}:</strong>
                                    {{ $social['handle'] }}</span>
                            @endforeach
                        </div>

                        <div class="contact-actions">
                            <a href="{{ $school['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer"
                                class="btn btn-green">Chat WhatsApp Resmi</a>
                            <a href="{{ route('campus.index') }}" class="btn btn-primary">Lihat Lokasi Ruang di 3D</a>
                        </div>
                    </div>

                    <div class="contact-media">
                        <picture>
                            <source srcset="{{ asset('images/campus-uks.webp') }}" type="image/webp">
                            <img src="{{ asset('images/campus-uks.jpg') }}"
                                alt="Area layanan Ruang UKS dan Sayap Barat SMKS NU Tasikmalaya" width="1280"
                                height="720" loading="lazy" decoding="async">
                        </picture>
                        <div class="contact-media-foot">
                            <div>
                                <strong style="display:block;font-size:14px;color:var(--navy);">Pratinjau Area Layanan
                                    &amp; Kampus</strong>
                                <span style="font-size:12.5px;color:var(--muted);">Denah 3 lantai lengkap dengan
                                    inventaris ruang</span>
                            </div>
                            <a href="{{ route('campus.index') }}" class="btn btn-outline"
                                style="padding:8px 14px;font-size:12.5px;">Buka 3D</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="container">
            <div class="footer-inner">
                <a href="{{ route('home') }}" class="brand">
                    <div class="brand-logo">NU</div>
                    <div>
                        <div class="brand-title" style="color:#fff;">SMKS NU TASIKMALAYA</div>
                        <div class="brand-sub" style="color:#9eb8c8;">NPSN {{ $school['npsn'] }} •
                            {{ $school['address'] }}</div>
                    </div>
                </a>
                <div class="footer-links">
                    <a href="#visi-misi">Visi &amp; Misi</a>
                    <a href="#jurusan">Jurusan</a>
                    <a href="#kurikulum">Kurikulum</a>
                    <a href="#guru">Guru &amp; Tendik</a>
                    <a href="#mitra">Mitra &amp; Prestasi</a>
                    <a href="{{ route('news.index') }}">Berita</a>
                    <a href="{{ route('spmb.index') }}">SPMB</a>
                    <a href="#fasilitas">Fasilitas</a>
                    <a href="{{ $school['nurasi_url'] }}" target="_blank" rel="noopener noreferrer">Portal NUrasi</a>
                    <a href="#kontak">Kontak</a>
                    <a href="{{ route('campus.index') }}">Kampus 3D</a>
                    <a href="{{ route('admin.login') }}">Login Admin</a>
                </div>
            </div>
            <div class="footer-copy">
                <span>© {{ date('Y') }} {{ $school['name'] }}. Seluruh hak cipta dilindungi.</span>
                <span>Lembaga Pendidikan Ma'arif NU • Tahun Ajaran {{ $school['academic_year'] }}</span>
            </div>
        </div>
    </footer>

    <script>
        (function () {
            const btn = document.getElementById('menuToggle');
            const nav = document.getElementById('navLinks');
            if (!btn || !nav) {
                return;
            }
            const navDrops = document.querySelectorAll('.nav-drop');
            const closeAllDrops = (except) => {
                navDrops.forEach((drop) => {
                    if (drop !== except) {
                        drop.classList.remove('open');
                        const toggle = drop.querySelector('.nav-drop-btn');
                        if (toggle) {
                            toggle.setAttribute('aria-expanded', 'false');
                        }
                    }
                });
            };
            navDrops.forEach((drop) => {
                const toggle = drop.querySelector('.nav-drop-btn');
                if (!toggle) {
                    return;
                }
                toggle.addEventListener('click', (event) => {
                    event.stopPropagation();
                    const willOpen = !drop.classList.contains('open');
                    closeAllDrops(drop);
                    drop.classList.toggle('open', willOpen);
                    toggle.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
                });
            });
            document.addEventListener('click', () => closeAllDrops(null));
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    closeAllDrops(null);
                    nav.classList.remove('open');
                }
            });

            btn.addEventListener('click', () => nav.classList.toggle('open'));
            nav.querySelectorAll('a').forEach((link) => {
                link.addEventListener('click', () => {
                    closeAllDrops(null);
                    nav.classList.remove('open');
                });
            });

            const currTabButtons = document.querySelectorAll('.curr-tab-btn');
            const currPanels = document.querySelectorAll('.curr-panel');
            currTabButtons.forEach((tabBtn) => {
                tabBtn.addEventListener('click', () => {
                    const target = tabBtn.getAttribute('data-curr-tab');
                    currTabButtons.forEach((b) => b.classList.toggle('active', b === tabBtn));
                    currPanels.forEach((panel) => {
                        panel.classList.toggle('active', panel.id === 'curr-panel-' + target);
                    });
                });
            });

            const filterButtons = document.querySelectorAll('.filter-btn');
            const staffCards = document.querySelectorAll('#staffGrid .staff-card');
            filterButtons.forEach((filterBtn) => {
                filterBtn.addEventListener('click', () => {
                    const filter = filterBtn.getAttribute('data-filter');
                    filterButtons.forEach((b) => b.classList.toggle('active', b === filterBtn));
                    staffCards.forEach((card) => {
                        const group = card.getAttribute('data-group');
                        const isLeadership = card.getAttribute('data-leadership') === '1';
                        const show =
                            filter === 'all' ||
                            (filter === 'leadership' && isLeadership) ||
                            group === filter;
                        card.classList.toggle('hidden', !show);
                    });
                });
            });
        })();
    </script>
</body>

</html>