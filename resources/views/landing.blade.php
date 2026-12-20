<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>{{ $school['name'] }} — Center of Excellence</title>
    <meta name="description" content="Website resmi {{ $school['name'] }} (NPSN {{ $school['npsn'] }}) — {{ $school['status'] }}, Akreditasi {{ $school['accreditation'] }}. Menjadi pusat pendidikan yang menghasilkan lulusan BAIK dan menjadi solusi teknologi di Kota Tasikmalaya pada Tahun 2028.">
    <link rel="preload" as="image" href="{{ asset('images/hero-smks-nu.webp') }}" type="image/webp" fetchpriority="high">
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

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            background: var(--surface);
            color: var(--ink);
            font: 15px/1.65 Inter, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            -webkit-font-smoothing: antialiased;
        }
        img { display: block; max-width: 100%; }
        a { color: inherit; text-decoration: none; }

        .container {
            width: min(1160px, calc(100% - 40px));
            margin: 0 auto;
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
        }
        .brand-sub {
            font-size: 11px;
            color: var(--muted);
            font-weight: 500;
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 22px;
            font-size: 13.5px;
            font-weight: 600;
            color: #2f465b;
        }
        .nav-links a:hover { color: var(--blue); }
        .nav-actions {
            display: flex;
            align-items: center;
            gap: 10px;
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
        .btn:hover { transform: translateY(-1px); }
        .btn-primary {
            background: linear-gradient(135deg, var(--blue-bright), var(--blue));
            color: #fff;
            box-shadow: 0 8px 22px rgba(10, 142, 192, 0.3);
        }
        .btn-primary:hover { filter: brightness(1.06); }
        .btn-green {
            background: linear-gradient(135deg, #1ea849, var(--green));
            color: #fff;
            box-shadow: 0 8px 22px rgba(22, 146, 58, 0.28);
        }
        .btn-green:hover { filter: brightness(1.06); }
        .btn-gold {
            background: var(--gold);
            color: var(--navy);
            box-shadow: 0 10px 24px rgba(246, 220, 42, 0.25);
        }
        .btn-gold:hover { filter: brightness(1.04); }
        .btn-ghost-light {
            background: rgba(255, 255, 255, 0.12);
            border-color: rgba(255, 255, 255, 0.28);
            color: #fff;
        }
        .btn-ghost-light:hover { background: rgba(255, 255, 255, 0.2); }
        .btn-outline {
            background: #fff;
            border-color: var(--border);
            color: var(--navy);
        }
        .btn-outline:hover { border-color: var(--blue); color: var(--blue); }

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
        .hero h1 span { color: var(--gold); }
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
        .hero-badge strong { display: block; color: var(--green); font-size: 12.5px; }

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
        .vision-card::before, .vision-card::after {
            position: absolute;
            font: 700 120px/1 Georgia, serif;
            color: rgba(246, 220, 42, 0.14);
        }
        .vision-card::before { content: '“'; top: 10px; left: 26px; }
        .vision-card::after { content: '”'; bottom: -26px; right: 26px; }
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
        .vision-quote strong { color: var(--gold); }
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
        .dept-card.red::before { background: var(--red); }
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
        .dept-card.red .dept-tag { color: var(--red); }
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
        .dept-meta strong { color: var(--navy); }
        .dept-vision {
            margin: 0 0 18px;
            color: var(--muted);
            font-size: 13.5px;
            font-style: italic;
            padding-left: 12px;
            border-left: 3px solid var(--blue-bright);
        }
        .dept-card.red .dept-vision { border-left-color: var(--red); }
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
        .chip-list:last-child { margin-bottom: 0; }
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
        .curr-item strong { font-size: 14px; color: var(--navy); }
        .curr-item span { font-size: 12px; color: var(--muted); }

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
        .principal-body .eyebrow { margin-bottom: 10px; }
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
        .staff-card.hidden { display: none; }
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
        .staff-card.group-tbsm .staff-role { color: var(--red); }
        .staff-card.group-tendik .staff-role { color: var(--green); }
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
        .contact-row span, .contact-row a {
            font-size: 13.5px;
            color: var(--muted);
        }
        .contact-row a:hover { color: var(--blue); text-decoration: underline; }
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
        .social-pill strong { color: var(--navy); }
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
        .footer-links a:hover { color: var(--gold); }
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
            .achievement-grid, .extra-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .staff-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); }
        }
        @media (max-width: 960px) {
            .hero-grid, .twin-banner, .contact-grid, .partner-grid, .principal-card { grid-template-columns: 1fr; }
            .principal-photo { max-width: 210px; }
            .stats-grid, .pillar-grid, .mission-grid, .ptk-stats { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .building-grid, .staff-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .hero { padding: 52px 0 74px; }
            .hero-badge { position: static; margin-top: 12px; display: inline-block; }
        }
        @media (max-width: 720px) {
            .nav-links, .nav-actions .btn-primary { display: none; }
            .menu-toggle { display: grid; place-items: center; }
            .nav-links.open {
                display: flex;
                flex-direction: column;
                align-items: flex-start;
                position: absolute;
                top: 74px;
                left: 0;
                right: 0;
                background: #fff;
                padding: 16px 20px 20px;
                border-bottom: 1px solid var(--border);
                box-shadow: var(--shadow);
                gap: 14px;
            }
            .dept-grid, .building-grid, .chip-list, .mission-grid, .identity-grid { grid-template-columns: 1fr; }
            .stats-grid, .pillar-grid, .achievement-grid, .extra-grid, .ptk-stats, .staff-grid { grid-template-columns: 1fr; }
            .vision-card { padding: 30px 22px; }
            .section { padding: 56px 0; }
        }
    </style>
</head>
<body>
    <header class="navbar">
        <div class="container nav-inner">
            <a href="{{ route('home') }}" class="brand">
                <div class="brand-logo">NU</div>
                <div>
                    <div class="brand-title">SMKS NU TASIKMALAYA</div>
                    <div class="brand-sub">Lembaga Pendidikan Ma'arif NU • NPSN {{ $school['npsn'] }}</div>
                </div>
            </a>

            <nav id="navLinks" class="nav-links" aria-label="Navigasi utama">
                <a href="#visi-misi">Visi &amp; Misi</a>
                <a href="#jurusan">Jurusan</a>
                <a href="#guru">Guru &amp; Tendik</a>
                <a href="#mitra">Mitra &amp; Prestasi</a>
                <a href="#fasilitas">Fasilitas</a>
                <a href="#kontak">Kontak</a>
            </nav>

            <div class="nav-actions">
                <a href="{{ route('campus.index') }}" class="btn btn-primary">Tur Kampus 3D</a>
                <button id="menuToggle" class="menu-toggle" type="button" aria-label="Buka menu">☰</button>
            </div>
        </div>
    </header>

    <main>
        <!-- Hero -->
        <section id="beranda" class="hero">
            <div class="container hero-grid">
                <div>
                    <span class="eyebrow">{{ $school['status'] }} • Akreditasi {{ $school['accreditation'] }}</span>
                    <h1>Mencetak Lulusan <span>BAIK</span> &amp; Solusi Teknologi Masa Depan</h1>
                    <p class="hero-desc">
                        Selamat datang di website resmi <strong>{{ $school['name'] }}</strong> (KSP Tahun Ajaran {{ $school['academic_year'] }}). Sekolah kejuruan di bawah naungan Lembaga Pendidikan Ma'arif NU yang mencetak generasi berkarakter Aswaja, terampil di bidang perangkat lunak dan otomotif sepeda motor.
                    </p>
                    <div class="hero-meta-pills">
                        <span class="hero-pill">NPSN: {{ $school['npsn'] }}</span>
                        <span class="hero-pill">Tahun Ajaran {{ $school['academic_year'] }}</span>
                        <span class="hero-pill">Berdiri {{ $school['founded'] }}</span>
                    </div>
                    <div class="hero-cta">
                        <a href="{{ route('campus.index') }}" class="btn btn-gold">Jelajahi Kampus 3D →</a>
                        <a href="#jurusan" class="btn btn-ghost-light">Program Keahlian</a>
                    </div>
                </div>

                <div class="hero-media">
                    <div class="hero-frame">
                        <picture>
                            <source srcset="{{ asset('images/hero-smks-nu.webp') }}" type="image/webp">
                            <img src="{{ asset('images/hero-smks-nu.jpg') }}" alt="Tampak depan gedung SMKS NU Tasikmalaya" width="1280" height="720" fetchpriority="high" decoding="async">
                        </picture>
                    </div>
                    <div class="hero-badge">
                        <strong>Kampus Utama • Luas Wakaf {{ $summary['land_area'] }}</strong>
                        {{ $school['address'] }}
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
                    <small>{{ number_format($summary['facility_units_total'], 0, ',', '.') }} Unit Sarana di {{ $summary['buildings_count'] }} Gedung</small>
                </div>
            </div>
            <div class="stats-foot">
                SK Pendirian {{ $school['sk'] }} • Kapasitas Total Ruang {{ number_format($summary['total_capacity'], 0, ',', '.') }} • Target Lulusan BMW (Bekerja, Melanjutkan, Wirausaha)
            </div>
        </div>

        <!-- Visi & Misi -->
        <section id="visi-misi" class="section">
            <div class="container">
                <div class="section-head">
                    <span class="section-kicker">Arah &amp; Komitmen Sekolah</span>
                    <h2>Visi, Nilai BAIK &amp; 10 Misi Sekolah</h2>
                    <p>Berdasarkan Kurikulum Satuan Pendidikan (KSP) Tahun Ajaran {{ $school['academic_year'] }} sebagai fondasi mutu pendidikan.</p>
                </div>

                <div class="vision-card">
                    <div class="vision-label">Visi SMKS NU Tasikmalaya</div>
                    <p class="vision-quote">
                        “Menjadi pusat pendidikan yang menghasilkan lulusan <strong>BAIK</strong> dan menjadi solusi teknologi di Kota Tasikmalaya pada Tahun <strong>2028</strong>”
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
                    <p>Dua bidang kejuruan terakreditasi yang didukung Teaching Factory (TeFA) dan kemitraan industri nasional.</p>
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
                        <strong>NUrasi &amp; SASTI Patas</strong>
                        <span>Platform Digital Hybrid Learning</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Kepala Sekolah, Guru & Tenaga Kependidikan -->
        <section id="guru" class="section">
            <div class="container">
                <div class="section-head">
                    <span class="section-kicker">Pendidik &amp; Tenaga Kependidikan</span>
                    <h2>Kepala Sekolah, Guru &amp; Tendik</h2>
                    <p>Profil publik pimpinan, dewan guru, dan tenaga kependidikan {{ $school['name'] }} berdasarkan KSP Tahun Ajaran {{ $school['academic_year'] }}.</p>
                </div>

                <article class="principal-card">
                    <div class="principal-photo">
                        <img src="{{ asset($principal['photo']) }}" alt="{{ $principal['name'] }} — {{ $principal['role'] }}" width="116" height="156" loading="lazy" decoding="async">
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
                        <span>Total Guru ({{ $ptkSummary['gty_total'] }} GTY • {{ $ptkSummary['gtt_total'] }} GTT)</span>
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
                    <button class="filter-btn active" type="button" data-filter="leadership">Pimpinan &amp; Kaprodi (8)</button>
                    <button class="filter-btn" type="button" data-filter="all">Semua ({{ count($staffDirectory) }})</button>
                    <button class="filter-btn" type="button" data-filter="pplg">Produktif PPLG (6)</button>
                    <button class="filter-btn" type="button" data-filter="tbsm">Produktif TBSM (4)</button>
                    <button class="filter-btn" type="button" data-filter="umum">Mapel Umum &amp; PAI (16)</button>
                    <button class="filter-btn" type="button" data-filter="tendik">Tendik ({{ $ptkSummary['staff_total'] }})</button>
                </div>

                <div id="staffGrid" class="staff-grid">
                    @foreach ($staffDirectory as $person)
                        @php($isPrincipal = $person['id'] === 1)
                        <article
                            class="staff-card group-{{ $person['group'] }} {{ $person['leadership'] && !$isPrincipal ? '' : 'hidden' }}"
                            data-group="{{ $person['group'] }}"
                            data-leadership="{{ $person['leadership'] && !$isPrincipal ? '1' : '0' }}"
                        >
                            <div class="staff-photo-wrap">
                                <img src="{{ asset($person['photo']) }}" alt="{{ $person['name'] }}" width="116" height="156" loading="lazy" decoding="async">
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
        <section id="mitra" class="section section-alt">
            <div class="container">
                <div class="section-head">
                    <span class="section-kicker">Link &amp; Match Industri</span>
                    <h2>Mitra Industri, TeFA &amp; Perguruan Tinggi</h2>
                    <p>Berkolaborasi dengan {{ $summary['partners_total'] }}+ mitra dunia usaha, industri, dan perguruan tinggi untuk penyelarasan kurikulum serta PKL.</p>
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

        <!-- Fasilitas & Digital Twin -->
        <section id="fasilitas" class="section">
            <div class="container">
                <div class="section-head">
                    <span class="section-kicker">Sarana &amp; Prasarana</span>
                    <h2>Gedung &amp; Fasilitas Kampus</h2>
                    <p>Data gedung, jumlah ruang, serta unit sarana diambil langsung dari sistem inventaris digital sekolah.</p>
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
                            Jelajahi seluruh gedung 3 lantai SMKS NU Tasikmalaya secara interaktif — mulai dari gerbang utama, Pos Satpam &amp; Ruang BP/BK, Ruang UKS, bengkel servis motor RPS TBSM, mural Visi Misi, hingga mode X-Ray, Exploded View, pratinjau kanopi, dan input sarana interior setiap ruangan.
                        </p>
                        <a href="{{ route('campus.index') }}" class="btn btn-gold">Buka Visualisasi 3D &amp; Sarpras →</a>
                    </div>
                    <picture>
                        <source srcset="{{ asset('images/campus-yard.webp') }}" type="image/webp">
                        <img src="{{ asset('images/campus-yard.jpg') }}" alt="Lapangan tengah dan sayap timur SMKS NU Tasikmalaya" width="1280" height="720" loading="lazy" decoding="async">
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
                                <span>{{ $school['phone'] }} • <a href="{{ $school['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer">{{ $school['whatsapp'] }}</a></span>
                            </div>
                        </div>
                        <div class="contact-row">
                            <div class="contact-icon">✉</div>
                            <div>
                                <strong>Email &amp; Website</strong>
                                <span>
                                    <a href="mailto:{{ $school['email'] }}">{{ $school['email'] }}</a> •
                                    <a href="https://{{ $school['website'] }}" target="_blank" rel="noopener noreferrer">{{ $school['website'] }}</a>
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
                                <span class="social-pill"><strong>{{ $social['label'] }}:</strong> {{ $social['handle'] }}</span>
                            @endforeach
                        </div>

                        <div class="contact-actions">
                            <a href="{{ $school['whatsapp_url'] }}" target="_blank" rel="noopener noreferrer" class="btn btn-green">Chat WhatsApp Resmi</a>
                            <a href="{{ route('campus.index') }}" class="btn btn-primary">Lihat Lokasi Ruang di 3D</a>
                        </div>
                    </div>

                    <div class="contact-media">
                        <picture>
                            <source srcset="{{ asset('images/campus-uks.webp') }}" type="image/webp">
                            <img src="{{ asset('images/campus-uks.jpg') }}" alt="Area layanan Ruang UKS dan Sayap Barat SMKS NU Tasikmalaya" width="1280" height="720" loading="lazy" decoding="async">
                        </picture>
                        <div class="contact-media-foot">
                            <div>
                                <strong style="display:block;font-size:14px;color:var(--navy);">Pratinjau Area Layanan &amp; Kampus</strong>
                                <span style="font-size:12.5px;color:var(--muted);">Denah 3 lantai lengkap dengan inventaris ruang</span>
                            </div>
                            <a href="{{ route('campus.index') }}" class="btn btn-outline" style="padding:8px 14px;font-size:12.5px;">Buka 3D</a>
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
                        <div class="brand-sub" style="color:#9eb8c8;">NPSN {{ $school['npsn'] }} • {{ $school['address'] }}</div>
                    </div>
                </a>
                <div class="footer-links">
                    <a href="#visi-misi">Visi &amp; Misi</a>
                    <a href="#jurusan">Jurusan</a>
                    <a href="#guru">Guru &amp; Tendik</a>
                    <a href="#mitra">Mitra &amp; Prestasi</a>
                    <a href="#fasilitas">Fasilitas</a>
                    <a href="#kontak">Kontak</a>
                    <a href="{{ route('campus.index') }}">Kampus 3D</a>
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
            btn.addEventListener('click', () => nav.classList.toggle('open'));
            nav.querySelectorAll('a').forEach((link) => {
                link.addEventListener('click', () => nav.classList.remove('open'));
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
