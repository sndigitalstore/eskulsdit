@php
    $cfg = \App\Http\Controllers\LandingPageController::getConfig();
    $liveStudentCount = \App\Models\Student::activeYear()->active()->count();
    $liveEskulCount = \App\Models\Eskul::activeYear()->count();
    $ogImage = (!empty($cfg['hero_image']) && !str_starts_with($cfg['hero_image'], 'data:'))
        ? url($cfg['hero_image'])
        : asset('logo.png');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#065f46">
    <title>SDIT AN NADZIR — {{ $cfg['tagline'] }}</title>
    <meta name="description" content="{{ $cfg['hero_desc'] }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta property="og:title" content="SDIT AN NADZIR — {{ $cfg['tagline'] }}">
    <meta property="og:description" content="{{ $cfg['hero_desc'] }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --forest-950:  #0f2d1d;
            --forest-900:  #15422b;
            --forest-800:  #1b4d33;
            --lime-300:    #d9f99d;
            --lime-400:    #bef264;
            --emerald-600: #059669;
            --emerald-50:  #ecfdf5;
            --gold-500:    #f59e0b;
            --slate-900:   #0f172a;
            --slate-700:   #334155;
            --slate-500:   #64748b;
            --bg:          #f7f9f4;
        }

        * { box-sizing: border-box; -webkit-tap-highlight-color: transparent; }
        html { scroll-behavior: smooth; }
        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg);
            color: var(--slate-900);
            padding-bottom: 84px; /* space for mobile sticky bar */
            overflow-x: hidden;
        }

        /* Mobile-first container, centered nicely on desktop */
        .app-shell {
            max-width: 520px;
            margin: 0 auto;
            background: #ffffff;
            min-height: 100vh;
            box-shadow: 0 0 40px rgba(2, 44, 34, 0.08);
            position: relative;
        }
        @media (min-width: 768px) {
            body { background: #e2e8f0; padding-bottom: 0; }
            .app-shell {
                max-width: 960px;
                margin: 24px auto;
                border-radius: 28px;
                overflow: hidden;
            }
            .mobile-sticky-bar { display: none !important; }
        }

        /* Top Glass Navbar */
        .top-nav {
            position: sticky;
            top: 0;
            z-index: 50;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
            padding: 12px 18px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .brand-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }
        .brand-logo {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            object-fit: contain;
            background: var(--emerald-50);
            padding: 3px;
        }
        .brand-title {
            font-weight: 900;
            font-size: 0.95rem;
            color: var(--emerald-900);
            line-height: 1.15;
        }
        .brand-sub {
            font-size: 0.68rem;
            font-weight: 800;
            color: var(--emerald-600);
            letter-spacing: 0.6px;
            text-transform: uppercase;
        }
        .nav-login-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 9px 14px;
            border-radius: 12px;
            background: var(--emerald-50);
            color: var(--emerald-800);
            font-weight: 800;
            font-size: 0.78rem;
            text-decoration: none;
            border: 1px solid #a7f3d0;
            transition: transform 0.15s ease;
        }
        .nav-login-btn:active { transform: scale(0.96); }

        /* Hero Card (Floating Rounded Card with Photo + Forest Gradient) */
        .hero-wrap {
            padding: 12px 14px 16px;
        }
        .hero {
            background: linear-gradient(175deg, rgba(15, 45, 29, 0.94) 0%, rgba(21, 66, 43, 0.86) 55%, rgba(15, 45, 29, 0.72) 100%),
                        url('https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=900&q=80') center/cover no-repeat;
            color: white;
            padding: 26px 20px 22px;
            position: relative;
            overflow: hidden;
            border-radius: 28px;
            box-shadow: 0 18px 36px rgba(15, 45, 29, 0.22);
        }
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(8px);
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 0.7rem;
            font-weight: 800;
            letter-spacing: 0.6px;
            text-transform: uppercase;
            color: #e2e8f0;
            margin-bottom: 16px;
        }
        .hero-badge-dot {
            width: 8px; height: 8px; border-radius: 50%;
            background: var(--lime-400);
            box-shadow: 0 0 8px var(--lime-400);
        }
        .hero h1 {
            margin: 0 0 12px;
            font-size: 1.85rem;
            font-weight: 900;
            line-height: 1.15;
            letter-spacing: -0.6px;
        }
        .hero p {
            margin: 0 0 22px;
            font-size: 0.88rem;
            line-height: 1.55;
            color: rgba(255, 255, 255, 0.88);
        }
        .hero-cta-group {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 24px;
        }
        @media (min-width: 768px) {
            .hero-wrap { padding: 20px 40px; }
            .hero { padding: 44px 36px 32px; }
            .hero h1 { font-size: 2.35rem; }
            .hero-cta-group { flex-direction: row; }
        }
        .btn-cta-lime {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 40px;
            padding: 9px 18px;
            border-radius: 999px;
            background: var(--lime-300);
            color: var(--forest-950);
            font-weight: 800;
            font-size: 0.84rem;
            text-decoration: none;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.16);
            transition: transform 0.15s ease;
        }
        .btn-cta-lime:active { transform: scale(0.96); }
        .btn-cta-glass {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 46px;
            padding: 11px 20px;
            border-radius: 999px;
            background: rgba(15, 45, 29, 0.65);
            border: 1px solid rgba(255, 255, 255, 0.24);
            backdrop-filter: blur(8px);
            color: white;
            font-weight: 700;
            font-size: 0.86rem;
            text-decoration: none;
            transition: transform 0.15s ease;
        }
        .btn-cta-glass:active { transform: scale(0.96); }
        .hero-smile-pill {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: rgba(15, 45, 29, 0.78);
            border: 1px solid rgba(255, 255, 255, 0.18);
            backdrop-filter: blur(10px);
            padding: 8px 14px 8px 8px;
            border-radius: 16px;
            color: white;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.82rem;
            float: right;
        }
        .hero-smile-icon {
            width: 30px; height: 30px; border-radius: 10px;
            background: var(--lime-300); color: var(--forest-950);
            display: flex; align-items: center; justify-content: center;
            font-size: 0.9rem;
        }
        .stats-strip {
            margin: 0 14px 8px;
            background: white;
            border: 1px solid #e2e8f0;
            border-radius: 22px;
            padding: 14px 10px;
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            text-align: center;
            box-shadow: 0 6px 20px rgba(15, 23, 42, 0.04);
        }
        @media (min-width: 768px) {
            .stats-strip { margin: 0 40px 12px; padding: 18px 16px; }
        }
        .stat-item { border-right: 1px solid #f1f5f9; padding: 0 6px; }
        .stat-item:last-child { border-right: none; }
        .stat-ico {
            width: 32px; height: 32px; border-radius: 10px;
            background: #f1f5f9; color: var(--forest-900);
            display: inline-flex; align-items: center; justify-content: center;
            font-size: 0.85rem; margin-bottom: 6px;
        }
        .stat-val { font-weight: 900; font-size: 1.08rem; color: var(--slate-900); }
        .stat-lbl { font-size: 0.68rem; color: var(--slate-500); font-weight: 600; margin-top: 2px; }

        /* Section Base */
        .sec {
            padding: 28px 18px;
        }
        @media (min-width: 768px) {
            .sec { padding: 36px 40px; }
        }
        .sec-head {
            margin-bottom: 16px;
        }
        .sec-kicker {
            font-size: 0.72rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--emerald-600);
            margin-bottom: 4px;
        }
        .sec-title {
            margin: 0;
            font-size: 1.28rem;
            font-weight: 900;
            color: var(--slate-900);
            letter-spacing: -0.3px;
        }

        /* SMILE Jargon Cards */
        .smile-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 10px;
        }
        @media (min-width: 768px) {
            .smile-grid { grid-template-columns: repeat(5, 1fr); }
        }
        .smile-card {
            background: white;
            border: 1.5px solid #e2e8f0;
            border-radius: 18px;
            padding: 14px 16px;
            display: flex;
            align-items: center;
            gap: 14px;
            box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);
            transition: transform 0.2s ease, border-color 0.2s ease;
        }
        @media (min-width: 768px) {
            .smile-card { flex-direction: column; text-align: center; padding: 18px 12px; }
        }
        .smile-card:active { transform: scale(0.98); border-color: var(--emerald-500); }
        .smile-letter {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--forest-900), var(--emerald-600));
            color: #ffffff;
            font-size: 1.35rem;
            font-weight: 900;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 6px 14px rgba(21, 66, 43, 0.2);
        }
        .smile-word {
            font-weight: 800;
            font-size: 0.96rem;
            color: var(--slate-900);
        }
        .smile-desc {
            font-size: 0.76rem;
            color: var(--slate-500);
            margin-top: 2px;
            line-height: 1.35;
        }

        /* Horizontal Swipeable Carousel (Thumb-Friendly) */
        .h-scroll {
            display: flex;
            gap: 14px;
            overflow-x: auto;
            scroll-snap-type: x mandatory;
            padding-bottom: 8px;
            -webkit-overflow-scrolling: touch;
            scrollbar-width: none;
        }
        .h-scroll::-webkit-scrollbar { display: none; }

        /* Activity Photo Cards */
        .photo-card {
            flex: 0 0 78%;
            scroll-snap-align: start;
            border-radius: 20px;
            overflow: hidden;
            background: var(--slate-900);
            position: relative;
            aspect-ratio: 4 / 3;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.1);
            cursor: pointer;
        }
        .photo-card.portrait {
            flex: 0 0 56%;
            aspect-ratio: 3 / 4;
        }
        .video-card.portrait {
            flex: 0 0 54%;
            aspect-ratio: 9 / 16;
        }
        @media (min-width: 768px) {
            .photo-card { flex: 0 0 32%; }
            .photo-card.portrait { flex: 0 0 24%; }
            .video-card.portrait { flex: 0 0 25%; }
        }
        .photo-card img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.4s ease;
        }
        .photo-card:hover img { transform: scale(1.04); }
        .photo-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(to top, rgba(2, 44, 34, 0.88) 0%, transparent 55%);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 14px 16px;
            color: white;
        }
        .photo-tag {
            display: inline-block;
            align-self: flex-start;
            background: rgba(245, 158, 11, 0.9);
            color: white;
            font-size: 0.66rem;
            font-weight: 800;
            padding: 3px 9px;
            border-radius: 20px;
            margin-bottom: 5px;
            text-transform: uppercase;
        }
        .photo-caption {
            font-weight: 800;
            font-size: 0.9rem;
            line-height: 1.3;
        }

        /* Program Unggulan */
        .prog-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }
        @media (min-width: 768px) {
            .prog-grid { grid-template-columns: repeat(4, 1fr); }
        }
        .prog-card {
            background: var(--emerald-50);
            border: 1px solid #d1fae5;
            border-radius: 18px;
            padding: 16px 14px;
            text-align: left;
        }
        .prog-icon {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: white;
            color: var(--emerald-700, #047857);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            margin-bottom: 10px;
            box-shadow: 0 4px 10px rgba(5, 150, 105, 0.1);
        }
        .prog-title { font-weight: 800; font-size: 0.88rem; color: var(--emerald-900); margin-bottom: 3px; }
        .prog-desc { font-size: 0.74rem; color: var(--slate-700); line-height: 1.4; }

        /* Testimonials (Text & Video) */
        .testi-card {
            flex: 0 0 84%;
            scroll-snap-align: start;
            background: white;
            border: 1.5px solid #e2e8f0;
            border-radius: 20px;
            padding: 18px;
            box-shadow: 0 6px 18px rgba(15, 23, 42, 0.04);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        @media (min-width: 768px) {
            .testi-card { flex: 0 0 42%; }
        }
        .testi-stars { color: var(--gold-500); font-size: 0.82rem; margin-bottom: 8px; }
        .testi-quote { font-size: 0.84rem; color: var(--slate-700); line-height: 1.55; margin: 0 0 14px; font-style: italic; }
        .testi-author { display: flex; align-items: center; gap: 10px; }
        .testi-avatar {
            width: 38px; height: 38px; border-radius: 50%;
            background: var(--emerald-100, #d1fae5); color: var(--emerald-800);
            font-weight: 900; display: flex; align-items: center; justify-content: center;
        }

        .video-card {
            flex: 0 0 80%;
            scroll-snap-align: start;
            border-radius: 22px;
            overflow: hidden;
            background: var(--forest-950);
            border: 1.5px solid rgba(255, 255, 255, 0.14);
            position: relative;
            aspect-ratio: 16 / 10;
            cursor: pointer;
            box-shadow: 0 12px 26px rgba(15, 45, 29, 0.16);
        }
        @media (min-width: 768px) {
            .video-card { flex: 0 0 46%; }
        }
        @keyframes kenBurns {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.08); }
        }
        .video-card img {
            width: 100%; height: 100%; object-fit: cover; opacity: 1;
            transition: transform 0.3s ease;
        }
        .video-card:hover img { transform: scale(1.03); opacity: 1; }
        .video-badge-top {
            display: none;
        }
        .video-play-btn {
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            width: 64px; height: 64px;
            border-radius: 50%;
            background: rgba(15, 23, 42, 0.35);
            backdrop-filter: blur(8px);
            border: 2px solid rgba(255, 255, 255, 0.85);
            color: white;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.35rem;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.28);
            transition: transform 0.2s ease, background 0.2s ease;
        }
        .video-card:hover .video-play-btn {
            transform: translate(-50%, -50%) scale(1.08);
            background: rgba(5, 150, 105, 0.88);
            color: white;
        }
        .video-label {
            display: none;
        }
            line-height: 1.3;
        }

        /* CTA Banner */
        .cta-banner {
            margin: 10px 16px 24px;
            background: linear-gradient(145deg, var(--forest-950) 0%, var(--forest-900) 55%, var(--forest-800) 100%);
            border: 1px solid rgba(217, 249, 157, 0.25);
            border-radius: 26px;
            padding: 28px 20px;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
            box-shadow: 0 14px 32px rgba(15, 45, 29, 0.28);
        }
        .cta-banner::before {
            content: '';
            position: absolute;
            width: 180px; height: 180px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(217, 249, 157, 0.16) 0%, transparent 70%);
            top: -50px; right: -40px;
            pointer-events: none;
        }
        @media (min-width: 768px) {
            .cta-banner { margin: 10px 40px 24px; padding: 34px; }
            .site-footer { margin: 0 40px 32px !important; padding: 28px 34px !important; }
        }

        /* Sticky Mobile Bottom Nav (4 Tab Ramah Jempol) */
        .mobile-sticky-bar {
            position: fixed;
            bottom: 0; left: 0; right: 0;
            z-index: 60;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
            border-top: 1px solid #e2e8f0;
            padding: 8px 10px;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 6px;
            box-shadow: 0 -6px 20px rgba(15, 23, 42, 0.06);
        }
        .nav-tab-item {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 3px;
            padding: 6px 4px;
            border-radius: 12px;
            text-decoration: none;
            color: var(--slate-500);
            font-size: 0.7rem;
            font-weight: 700;
        }
        .nav-tab-item.active {
            background: var(--emerald-50);
            color: var(--forest-900);
            font-weight: 800;
        }
        .nav-tab-item i { font-size: 1rem; }

        /* Lively Keyframe Animations */
        @keyframes floatGentle {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-5px); }
        }
        @keyframes pulseGlow {
            0%, 100% { box-shadow: 0 0 0 0 rgba(190, 242, 100, 0.7); }
            50% { box-shadow: 0 0 0 6px rgba(190, 242, 100, 0); }
        }
        @keyframes shimmerSweep {
            0% { left: -100%; }
            100% { left: 200%; }
        }

        /* Smooth Scroll Reveal Animation (Spring Curve + Stagger) */
        .reveal {
            opacity: 0;
            transform: translateY(28px) scale(0.97);
            transition: opacity 0.85s cubic-bezier(0.16, 1, 0.3, 1), transform 0.85s cubic-bezier(0.16, 1, 0.3, 1);
            will-change: opacity, transform;
        }
        .reveal.visible {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
        .reveal .smile-card,
        .reveal .prog-card,
        .reveal .testi-card,
        .reveal details {
            opacity: 0;
            transform: translateY(18px);
            transition: opacity 0.65s cubic-bezier(0.16, 1, 0.3, 1), transform 0.65s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .reveal.visible .smile-card,
        .reveal.visible .prog-card,
        .reveal.visible .testi-card,
        .reveal.visible details {
            opacity: 1;
            transform: translateY(0);
        }
        .reveal.visible .smile-card:nth-child(1), .reveal.visible .prog-card:nth-child(1), .reveal.visible details:nth-child(1) { transition-delay: 0.06s; }
        .reveal.visible .smile-card:nth-child(2), .reveal.visible .prog-card:nth-child(2), .reveal.visible details:nth-child(2) { transition-delay: 0.14s; }
        .reveal.visible .smile-card:nth-child(3), .reveal.visible .prog-card:nth-child(3), .reveal.visible details:nth-child(3) { transition-delay: 0.22s; }
        .reveal.visible .smile-card:nth-child(4), .reveal.visible .prog-card:nth-child(4), .reveal.visible details:nth-child(4) { transition-delay: 0.30s; }
        .reveal.visible .smile-card:nth-child(5) { transition-delay: 0.38s; }
        .scroll-progress-bar {
            position: fixed;
            top: 0; left: 0;
            height: 3px;
            width: 0%;
            background: linear-gradient(90deg, var(--emerald-600), var(--lime-400));
            z-index: 9999;
            transition: width 0.08s linear;
        }
        .hero-badge-dot { animation: pulseGlow 2s infinite; }
        .hero-smile-pill { animation: floatGentle 3.6s ease-in-out infinite; }
        .btn-cta-lime { position: relative; overflow: hidden; }
        .btn-cta-lime::after {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 55%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.55), transparent);
            transform: skewX(-20deg);
            animation: shimmerSweep 3.2s infinite;
        }
        .smile-letter, .prog-icon, .stat-ico, .nav-tab-item i {
            transition: transform 0.25s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.25s ease;
        }
        .smile-card:hover .smile-letter, .smile-card:active .smile-letter,
        .prog-card:hover .prog-icon, .prog-card:active .prog-icon,
        .stat-item:hover .stat-ico {
            transform: scale(1.12) rotate(-5deg);
        }
        .prog-card {
            position: relative;
            overflow: hidden;
            background: linear-gradient(145deg, #ffffff 0%, #ecfdf5 100%) !important;
            box-shadow: 0 6px 18px rgba(5, 150, 105, 0.06);
        }
        .prog-card::after {
            content: '';
            position: absolute;
            width: 70px; height: 70px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.12) 0%, transparent 70%);
            bottom: -20px; right: -20px;
            pointer-events: none;
        }
        .sec-luxury {
            background: radial-gradient(circle at top right, rgba(217, 249, 157, 0.22), transparent 55%),
                        linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        }
        details[open] { border-color: var(--emerald-500) !important; box-shadow: 0 6px 16px rgba(5, 150, 105, 0.08); }
        details[open] summary i { transform: rotate(180deg); transition: transform 0.25s ease; }
    </style>
</head>
<body>
<div class="scroll-progress-bar" id="scrollProgressBar"></div>

<div class="app-shell">

    {{-- Top Navbar --}}
    <header class="top-nav">
        <a href="/" class="brand-wrap">
            <img src="{{ asset('logo.png') }}" alt="Logo SDIT AN NADZIR" class="brand-logo" onerror="this.style.display='none'">
            <div>
                <div class="brand-title">SDIT AN NADZIR</div>
                <div class="brand-sub">ISLAMIC SCHOOL</div>
            </div>
        </a>
        @auth
            <a href="{{ route('dashboard') }}" class="nav-login-btn">
                <i class="fas fa-th-large"></i> Dashboard
            </a>
        @endauth
    </header>

    {{-- 1. HERO SECTION --}}
    <div id="beranda" class="hero-wrap">
        <section class="hero" style="background: linear-gradient(175deg, rgba(15, 45, 29, 0.94) 0%, rgba(21, 66, 43, 0.86) 55%, rgba(15, 45, 29, 0.72) 100%), url('{{ $cfg['hero_image'] ?? 'https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=900&q=80' }}') center/cover no-repeat;">
            <div class="hero-badge">
                <span class="hero-badge-dot"></span> {{ $cfg['hero_badge'] }}
            </div>
            <h1>{{ $cfg['tagline'] }}</h1>
            <p>{{ $cfg['hero_desc'] }}</p>
            <div class="hero-cta-group">
                <a href="{{ $cfg['admisi_url'] }}" target="_blank" class="btn-cta-lime">
                    Daftar Sekarang <i class="fas fa-arrow-right"></i>
                </a>
            </div>
            <div style="overflow:hidden;">
                <a href="#smile" class="hero-smile-pill">
                    <span class="hero-smile-icon"><i class="fas fa-star"></i></span>
                    <span>Tumbuh dengan SMILE</span>
                    <i class="fas fa-chevron-right" style="font-size:0.72rem; opacity:0.8;"></i>
                </a>
            </div>
        </section>
    </div>

    {{-- 1B. STATISTIK SINGKAT (REAL-TIME DB & FLEKSIBEL ON/OFF) --}}
    @php
        $showSt  = $cfg['show_students'] ?? true;
        $showAcc = $cfg['show_accreditation'] ?? true;
        $showEsk = $cfg['show_eskuls'] ?? true;
        $statCols = ($showSt ? 1 : 0) + ($showAcc ? 1 : 0) + ($showEsk ? 1 : 0);
    @endphp
    @if($statCols > 0)
    <div class="stats-strip reveal" style="grid-template-columns: repeat({{ $statCols }}, 1fr);">
        @if($showSt)
        <div class="stat-item">
            <div class="stat-ico"><i class="fas fa-users"></i></div>
            <div class="stat-val">{{ number_format($liveStudentCount, 0, ',', '.') }}</div>
            <div class="stat-lbl">Siswa Aktif</div>
        </div>
        @endif
        @if($showAcc)
        <div class="stat-item">
            <div class="stat-ico"><i class="fas fa-award"></i></div>
            <div class="stat-val">{{ $cfg['accreditation'] ?? 'A' }}</div>
            <div class="stat-lbl">Akreditasi</div>
        </div>
        @endif
        @if($showEsk)
        <div class="stat-item">
            <div class="stat-ico"><i class="fas fa-futbol"></i></div>
            <div class="stat-val">{{ $liveEskulCount }}</div>
            <div class="stat-lbl">Ekstrakurikuler</div>
        </div>
        @endif
    </div>
    @endif

    @php
        $defaultOrder = [
            'profile_video', 'smile', 'vision_mission', 'programs', 'fees',
            'achievements', 'photos', 'collage', 'activity_videos',
            'videos', 'testimonials', 'visit', 'faqs', 'cta'
        ];
        $renderOrder = $cfg['section_order'] ?? $defaultOrder;
        foreach ($defaultOrder as $dk) {
            if (!in_array($dk, $renderOrder, true)) {
                $renderOrder[] = $dk;
            }
        }
    @endphp

    @foreach($renderOrder as $secKey)
    @switch($secKey)

    @case('profile_video')
    {{-- 1C. VIDEO PROFIL SEKOLAH (YOUTUBE AUTO-PLAY STRATEGIS) --}}
    @if(!empty($cfg['profile_video_url']))
    <section class="sec reveal" style="padding-top: 10px; padding-bottom: 10px;">
        <div class="sec-head" style="margin-bottom: 12px;">
            <div class="sec-kicker">Mengenal Lebih Dekat</div>
            <h2 class="sec-title">{{ $cfg['profile_video_title'] ?? 'Video Profil SDIT AN NADZIR' }}</h2>
        </div>
        <div style="border-radius: 22px; overflow: hidden; background: #0f172a; box-shadow: 0 12px 28px rgba(15, 45, 29, 0.16); border: 1.5px solid #e2e8f0;">
            <iframe src="{{ $cfg['profile_video_url'] }}?autoplay=1&mute=1&playsinline=1&rel=0"
                    style="width: 100%; aspect-ratio: 16 / 9; border: none; display: block;"
                    allow="autoplay; encrypted-media; picture-in-picture"
                    allowfullscreen></iframe>
        </div>
    </section>
    @endif

    @break

    @case('smile')
    {{-- 2. S.M.I.L.E --}}
    <section id="smile" class="sec sec-luxury reveal">
        <div class="sec-head">
            <div class="sec-kicker">{{ $cfg['smile_kicker'] ?? 'Karakter Utama Siswa' }}</div>
            <h2 class="sec-title"><span style="color: var(--emerald-600);">{{ $cfg['smile_title'] ?? 'S.M.I.L.E' }}</span></h2>
        </div>

        <div class="smile-grid">
            @foreach(($cfg['smile_items'] ?? []) as $sItem)
            <div class="smile-card" style="flex-direction:column; align-items:stretch; gap:12px; padding:14px;">
                @if(!empty($sItem['image']))
                <div style="border-radius:14px; overflow:hidden; border:1px solid #e2e8f0; aspect-ratio:16/10; background:#f8fafc;">
                    <img src="{{ $sItem['image'] }}" alt="{{ $sItem['word'] ?? 'SMILE' }}" loading="lazy" style="width:100%; height:100%; object-fit:cover; display:block;">
                </div>
                @endif
                <div style="display:flex; align-items:center; gap:12px; text-align:left;">
                    <div class="smile-letter">{{ $sItem['letter'] ?? '' }}</div>
                    <div style="flex:1; min-width:0;">
                        <div class="smile-word">{{ $sItem['word'] ?? '' }}</div>
                        <div class="smile-desc">{{ $sItem['desc'] ?? '' }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    @break

    @case('vision_mission')
    {{-- 2B. VISI & MISI SEKOLAH --}}
    @if(!empty($cfg['vision']) || !empty($cfg['missions']))
    <section class="sec reveal" style="padding-top: 8px;">
        <div class="sec-head">
            <div class="sec-kicker">Arah &amp; Tujuan</div>
            <h2 class="sec-title">Visi &amp; Misi Sekolah</h2>
        </div>

        @if(!empty($cfg['vision']))
        <div style="background: linear-gradient(135deg, var(--forest-950) 0%, var(--forest-800) 100%); color: white; border-radius: 20px; padding: 18px 20px; margin-bottom: 12px; box-shadow: 0 10px 24px rgba(15, 45, 29, 0.16);">
            <div style="font-size: 0.72rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.8px; color: var(--lime-300); margin-bottom: 6px;">
                <i class="fas fa-eye"></i> Visi
            </div>
            <div style="font-size: 0.92rem; font-weight: 700; line-height: 1.55;">
                "{{ $cfg['vision'] }}"
            </div>
        </div>
        @endif

        @if(!empty($cfg['missions']))
        <div style="background: white; border: 1.5px solid #e2e8f0; border-radius: 20px; padding: 16px 18px; box-shadow: 0 4px 14px rgba(15, 23, 42, 0.03);">
            <div style="font-size: 0.72rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.8px; color: var(--emerald-600); margin-bottom: 10px;">
                <i class="fas fa-bullseye"></i> Misi
            </div>
            <div style="display: flex; flex-direction: column; gap: 8px;">
                @foreach($cfg['missions'] as $mIdx => $mText)
                <div style="display: flex; align-items: flex-start; gap: 10px; font-size: 0.84rem; color: var(--slate-700); line-height: 1.45;">
                    <span style="width: 22px; height: 22px; border-radius: 7px; background: var(--emerald-50); color: var(--forest-900); font-weight: 900; font-size: 0.74rem; display: flex; align-items: center; justify-content: center; flex-shrink: 0; margin-top: 1px;">
                        {{ $mIdx + 1 }}
                    </span>
                    <span>{{ $mText }}</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </section>
    @endif

    @break

    @case('programs')
    {{-- 3. PROGRAM UNGGULAN --}}
    <section id="program" class="sec reveal" style="padding-top: 8px;">
        <div class="sec-head">
            <div class="sec-kicker">{{ $cfg['program_kicker'] ?? 'Kurikulum & Pembinaan' }}</div>
            <h2 class="sec-title">{{ $cfg['program_title'] ?? 'Program Unggulan Sekolah' }}</h2>
        </div>
        <div class="prog-grid">
            @foreach(($cfg['program_items'] ?? []) as $pItem)
            <div class="prog-card">
                <div class="prog-icon"><i class="{{ $pItem['icon'] ?? 'fas fa-star' }}"></i></div>
                <div class="prog-title">{{ $pItem['title'] ?? '' }}</div>
                <div class="prog-desc">{{ $pItem['desc'] ?? '' }}</div>
            </div>
            @endforeach
        </div>
    </section>

    @break

    @case('fees')
    {{-- 3A. RINCIAN BIAYA PENDIDIKAN --}}
    @if(!empty($cfg['fees_items']) || !empty($cfg['fees_image']))
    <section id="biaya" class="sec reveal" style="padding-top: 8px;">
        <div class="sec-head">
            <div class="sec-kicker">{{ $cfg['fees_kicker'] ?? 'Informasi PPDB' }}</div>
            <h2 class="sec-title">{{ $cfg['fees_title'] ?? 'Rincian Biaya Pendidikan' }}</h2>
        </div>
        @if(!empty($cfg['fees_image']))
        <div style="margin-bottom:12px; border-radius:18px; overflow:hidden; border:1.5px solid #e2e8f0; box-shadow:0 6px 18px rgba(15,45,29,0.08); background:#f8fafc;">
            <img src="{{ $cfg['fees_image'] }}" alt="{{ $cfg['fees_title'] ?? 'Rincian Biaya' }}" loading="lazy" style="width:100%; max-height:360px; object-fit:cover; display:block;">
        </div>
        @endif
        @if(!empty($cfg['fees_items']))
        <div style="display:flex; flex-direction:column; gap:10px;">
            @foreach($cfg['fees_items'] as $fItem)
            <div style="background:#ffffff; border:1.5px solid #e2e8f0; border-radius:18px; padding:14px 16px; display:flex; align-items:center; justify-content:space-between; gap:12px; box-shadow:0 4px 12px rgba(15,45,29,0.04);">
                <div>
                    <div style="font-weight:800; font-size:0.9rem; color:var(--slate-900);">{{ $fItem['label'] ?? '' }}</div>
                    @if(!empty($fItem['note']))
                    <div style="font-size:0.75rem; color:var(--slate-500); margin-top:2px;">{{ $fItem['note'] }}</div>
                    @endif
                </div>
                <div style="background:var(--emerald-50); color:var(--emerald-700); border:1px solid var(--emerald-200); padding:6px 12px; border-radius:12px; font-weight:800; font-size:0.84rem; white-space:nowrap;">
                    {{ $fItem['amount'] ?? '' }}
                </div>
            </div>
            @endforeach
        </div>
        @endif
        @if(!empty($cfg['fees_note']))
        <div style="margin-top:10px; font-size:0.76rem; color:var(--slate-600); background:#f8fafc; border-left:3px solid var(--emerald-500); padding:8px 12px; border-radius:8px;">
            <i class="fas fa-info-circle" style="color:var(--emerald-600); margin-right:4px;"></i> {{ $cfg['fees_note'] }}
        </div>
        @endif
    </section>
    @endif
    @break

    @case('achievements')
    {{-- 3B. PRESTASI SEKOLAH & SISWA --}}
    @php
        $landingDbAchievements = collect();
        try {
            \App\Http\Controllers\AchievementController::ensureTableSchema();
            $landingDbAchievements = \App\Models\Achievement::where('show_on_landing', true)
                ->with('student')
                ->orderBy('date', 'desc')
                ->orderBy('id', 'desc')
                ->get()
                ->map(function ($item) {
                    return [
                        'title'     => $item->name,
                        'level'     => $item->level ?: 'Sekolah',
                        'year'      => $item->date ? \Carbon\Carbon::parse($item->date)->format('Y') : date('Y'),
                    ];
                });
        } catch (\Throwable $e) {
            $landingDbAchievements = collect();
        }

        $manualAchievements = collect($cfg['achievements'] ?? []);
        $allLandingAchievements = $landingDbAchievements->concat($manualAchievements);
    @endphp
    @if($allLandingAchievements->isNotEmpty())
    <section class="sec reveal" style="padding-top: 6px;">
        <div class="sec-head">
            <div class="sec-kicker">Capaian &amp; Kebanggaan</div>
            <h2 class="sec-title">Prestasi Siswa &amp; Sekolah</h2>
        </div>
        <div style="display:flex; flex-direction:column; gap:10px;">
            @foreach($allLandingAchievements as $ach)
            <div style="background: linear-gradient(135deg, #ffffff 0%, #fefce8 100%); border: 1.5px solid #fde68a; border-radius: 18px; padding: 14px 16px; display: flex; align-items: center; gap: 14px; box-shadow: 0 4px 14px rgba(217, 119, 6, 0.06);">
                <div style="width: 44px; height: 44px; border-radius: 14px; background: linear-gradient(135deg, #f59e0b, #d97706); color: white; display: flex; align-items: center; justify-content: center; font-size: 1.15rem; flex-shrink: 0; box-shadow: 0 4px 10px rgba(217, 119, 6, 0.25);">
                    <i class="fas fa-trophy"></i>
                </div>
                <div style="flex:1;">
                    <div style="font-weight: 800; font-size: 0.9rem; color: var(--slate-900); line-height: 1.3;">{{ $ach['title'] }}</div>
                    @if(!empty($ach['recipient']))
                    <div style="font-size: 0.78rem; font-weight: 700; color: #047857; margin-top: 2px;">
                        <i class="fas fa-user-graduate" style="font-size:0.7rem;"></i> {{ $ach['recipient'] }}
                    </div>
                    @endif
                    <div style="display: flex; align-items: center; gap: 8px; margin-top: 4px; font-size: 0.74rem; font-weight: 700;">
                        <span style="background: #fef3c7; color: #92400e; padding: 2px 9px; border-radius: 20px;">{{ $ach['level'] }}</span>
                        <span style="color: var(--slate-500);"><i class="far fa-calendar-alt"></i> {{ $ach['year'] }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    @break

    @case('photos')
    {{-- 4. GALERI FOTO KEGIATAN (SWIPEABLE) --}}
    <section id="kabar" class="sec reveal" style="background: #f8fafc;">
        <div class="sec-head" style="display:flex; justify-content:space-between; align-items:flex-end;">
            <div>
                <div class="sec-kicker">Momen Kebahagiaan Siswa</div>
                <h2 class="sec-title">Foto Kegiatan Sekolah</h2>
            </div>
            <span style="font-size:0.74rem; color:var(--slate-500); font-weight:700;"><i class="fas fa-hand-pointer"></i> Geser</span>
        </div>

        <div class="h-scroll" id="galleryTrack" style="scroll-snap-type: none;">
            @foreach($cfg['photos'] as $p)
            @php $mType = $p['media_type'] ?? 'image'; @endphp
            @if($mType === 'video')
                <div class="photo-card {{ ($p['orientation'] ?? 'landscape') === 'portrait' ? 'portrait' : '' }}" style="background:#0f172a;">
                    <video src="{{ $p['url'] }}" controls playsinline style="width:100%; height:100%; object-fit:cover;"></video>
                </div>
            @elseif($mType === 'document')
                <a href="{{ $p['url'] }}" target="_blank" class="photo-card" style="background:linear-gradient(145deg, var(--forest-950), var(--forest-800)); text-decoration:none; display:flex; flex-direction:column; align-items:center; justify-content:center; padding:18px; text-align:center; color:white;">
                    <i class="fas fa-file-pdf" style="font-size:2.4rem; color:var(--lime-300); margin-bottom:10px;"></i>
                    <span class="photo-tag" style="align-self:center;">{{ strtoupper($p['ext'] ?? 'DOKUMEN') }}</span>
                    <div class="photo-caption" style="margin-top:4px;">{{ $p['caption'] }}</div>
                    <span style="font-size:0.72rem; color:var(--lime-300); margin-top:8px; font-weight:700;">Tap untuk Buka / Unduh &rarr;</span>
                </a>
            @else
                <div class="photo-card {{ ($p['orientation'] ?? 'landscape') === 'portrait' ? 'portrait' : '' }}" onclick="openLightbox('{{ $p['url'] }}', '{{ addslashes($p['caption']) }}')">
                    <img src="{{ $p['url'] }}" alt="{{ $p['caption'] }}" loading="lazy">
                    <div class="photo-overlay">
                        <span class="photo-tag">{{ $p['tag'] }}</span>
                        <div class="photo-caption">{{ $p['caption'] }}</div>
                    </div>
                </div>
            @endif
            @endforeach
            @foreach($cfg['photos'] as $p)
            @php $mType = $p['media_type'] ?? 'image'; @endphp
            @if($mType === 'image')
                <div class="photo-card {{ ($p['orientation'] ?? 'landscape') === 'portrait' ? 'portrait' : '' }}" onclick="openLightbox('{{ $p['url'] }}', '{{ addslashes($p['caption']) }}')">
                    <img src="{{ $p['url'] }}" alt="{{ $p['caption'] }}" loading="lazy">
                    <div class="photo-overlay">
                        <span class="photo-tag">{{ $p['tag'] }}</span>
                        <div class="photo-caption">{{ $p['caption'] }}</div>
                    </div>
                </div>
            @endif
            @endforeach
        </div>
    </section>

    @break

    @case('collage')
    {{-- 4B. KOLASE FOTO SEKOLAH (TEMPLATE TERPISAH & RAPI) --}}
    @php
        $collageItems = !empty($cfg['collage'])
            ? $cfg['collage']
            : array_values(array_filter($cfg['photos'], fn($item) => ($item['media_type'] ?? 'image') === 'image'));
    @endphp
    @if(count($collageItems) >= 2)
    <section class="sec reveal" style="padding-top: 12px;">
        <div class="sec-head">
            <div class="sec-kicker">Galeri Pilihan</div>
            <h2 class="sec-title">Galeri Sekolah</h2>
        </div>
        <div style="display:grid; grid-template-columns:repeat(2, 1fr); gap:10px;">
            @foreach(array_slice($collageItems, 0, 4) as $cIdx => $col)
            <div onclick="openLightbox('{{ $col['url'] }}', '{{ addslashes($col['caption'] ?? 'Momen Sekolah') }}')"
                 style="border-radius:18px; overflow:hidden; position:relative; cursor:pointer; box-shadow:0 6px 16px rgba(15,45,29,0.08); {{ $cIdx === 0 && count($collageItems) >= 3 ? 'grid-row: span 2; height: 270px;' : 'height: 130px;' }}">
                <img src="{{ $col['url'] }}" alt="{{ $col['caption'] ?? '' }}" style="width:100%; height:100%; object-fit:cover; display:block;" loading="lazy">
            </div>
            @endforeach
        </div>
    </section>
    @endif

    @break

    @case('activity_videos')
    {{-- 4C. VIDEO KEGIATAN SEKOLAH (LINK YOUTUBE / TIKTOK / IG) --}}
    @if(!empty($cfg['activity_videos']))
    <section class="sec reveal" style="background: #f8fafc;">
        <div class="sec-head">
            <div class="sec-kicker">Dokumentasi Video</div>
            <h2 class="sec-title">Video Kegiatan Sekolah</h2>
        </div>
        <div style="display:flex; flex-direction:column; align-items:center; gap:16px;">
            @foreach($cfg['activity_videos'] as $av)
            @php
                $rawUrl = $av['video_url'] ?? '';
                $embedUrl = $rawUrl;
                if (preg_match('/(?:youtube\.com\/(?:watch\?v=|shorts\/|embed\/)|youtu\.be\/)([A-Za-z0-9_-]{6,})/', $rawUrl, $m)) {
                    $embedUrl = 'https://www.youtube.com/embed/' . $m[1] . '?autoplay=1';
                } elseif (preg_match('/tiktok\.com\/.*\/video\/(\d+)/', $rawUrl, $m)) {
                    $embedUrl = 'https://www.tiktok.com/embed/v2/' . $m[1];
                } elseif (preg_match('/instagram\.com\/(?:p|reel|tv)\/([A-Za-z0-9_-]+)/', $rawUrl, $m)) {
                    $embedUrl = 'https://www.instagram.com/p/' . $m[1] . '/embed/';
                }
            @endphp
            <div class="video-card {{ ($av['orientation'] ?? 'portrait') === 'portrait' ? 'portrait' : '' }}"
                 style="width:100%; max-width:420px; flex:none; border:none;"
                 onclick="openVideoModal('{{ $embedUrl }}', '{{ $av['orientation'] ?? 'portrait' }}', '{{ $rawUrl }}')">
                <img src="{{ $av['thumb'] }}" alt="{{ $av['title'] }}" loading="lazy">
                <div class="video-play-btn"><i class="fas fa-play" style="margin-left:3px;"></i></div>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    @break

    @case('videos')
    @break

    @case('testimonials')
    {{-- 5. TESTIMONI VIDEO & TULISAN --}}
    <section class="sec reveal">
        <div class="sec-head">
            <div class="sec-kicker">Kata Mereka Tentang Kami</div>
            <h2 class="sec-title">Testimoni Wali Murid</h2>
        </div>

        {{-- Video Testimoni --}}
        <div class="h-scroll" id="videoTrack" style="margin-bottom: 18px; scroll-snap-type: none;">
            @foreach($cfg['videos'] as $v)
            <div class="video-card {{ ($v['orientation'] ?? 'landscape') === 'portrait' ? 'portrait' : '' }}" onclick="openVideoModal('{{ $v['embed_url'] }}', '{{ $v['orientation'] ?? 'landscape' }}')">
                <img src="{{ $v['thumb'] }}" alt="{{ $v['title'] }}" loading="lazy">
                <span class="video-badge-top"><i class="fas fa-play-circle"></i> Video Testimoni</span>
                <div class="video-play-btn"><i class="fas fa-play" style="margin-left:3px;"></i></div>
                <div class="video-label">{{ $v['title'] }}</div>
            </div>
            @endforeach
            @if(count($cfg['videos']) > 1)
                @foreach($cfg['videos'] as $v)
                <div class="video-card {{ ($v['orientation'] ?? 'landscape') === 'portrait' ? 'portrait' : '' }}" onclick="openVideoModal('{{ $v['embed_url'] }}', '{{ $v['orientation'] ?? 'landscape' }}')">
                    <img src="{{ $v['thumb'] }}" alt="{{ $v['title'] }}" loading="lazy">
                    <span class="video-badge-top"><i class="fas fa-play-circle"></i> Video Testimoni</span>
                    <div class="video-play-btn"><i class="fas fa-play" style="margin-left:3px;"></i></div>
                    <div class="video-label">{{ $v['title'] }}</div>
                </div>
                @endforeach
            @endif
        </div>

        {{-- Testimoni Tulisan (Tampilan Ke Bawah) --}}
        <div class="testi-vertical-list" style="display:flex; flex-direction:column; gap:12px;">
            @foreach($cfg['testimonials'] as $t)
            <div class="testi-card" style="flex:none; width:100%;">
                <div>
                    <div class="testi-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="testi-quote">"{{ $t['quote'] }}"</p>
                </div>
                <div class="testi-author">
                    <div class="testi-avatar">{{ strtoupper(substr($t['name'], 0, 1)) }}</div>
                    <div>
                        <div style="font-weight:800; font-size:0.84rem;">{{ $t['name'] }}</div>
                        <div style="font-size:0.72rem; color:var(--slate-500);">{{ $t['role'] }}</div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>

    @break

    @case('visit')
    {{-- 5C. JADWALKAN KUNJUNGAN SEKOLAH --}}
    <section id="kunjungan" class="sec reveal" style="padding-top: 8px;">
        <div class="sec-head">
            <div class="sec-kicker">{{ $cfg['visit_kicker'] ?? 'Kunjungi Sekolah Kami' }}</div>
            <h2 class="sec-title">{{ $cfg['visit_title'] ?? 'Jadwalkan Kunjungan Sekolah' }}</h2>
        </div>
        <div style="background:linear-gradient(155deg, #ffffff 0%, #f0fdf4 100%); border:1.5px solid #bbf7d0; border-radius:22px; padding:18px 16px; box-shadow:0 8px 22px rgba(5,150,105,0.08);">
            @if(!empty($cfg['visit_desc']))
            <p style="margin:0 0 10px; font-size:0.84rem; color:var(--slate-700); line-height:1.55;">
                {{ $cfg['visit_desc'] }}
            </p>
            @endif
            @if(!empty($cfg['visit_hours']))
            <div style="display:inline-flex; align-items:center; gap:6px; background:#ecfdf5; color:#047857; border:1px solid #a7f3d0; padding:5px 12px; border-radius:999px; font-size:0.75rem; font-weight:700; margin-bottom:14px;">
                <i class="far fa-clock"></i> {{ $cfg['visit_hours'] }}
            </div>
            @endif

            <form onsubmit="return submitVisitSchedule(event)" style="display:flex; flex-direction:column; gap:10px;">
                <input type="text" id="visitParentName" required placeholder="Nama Orang Tua / Wali" style="width:100%; padding:11px 13px; border-radius:12px; border:1.5px solid #cbd5e1; font-size:0.85rem; background:white; box-sizing:border-box;">
                <input type="text" id="visitStudentName" required placeholder="Nama Calon Siswa" style="width:100%; padding:11px 13px; border-radius:12px; border:1.5px solid #cbd5e1; font-size:0.85rem; background:white; box-sizing:border-box;">
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:8px;">
                    <input type="date" id="visitDate" required min="{{ date('Y-m-d') }}" style="width:100%; padding:11px 12px; border-radius:12px; border:1.5px solid #cbd5e1; font-size:0.84rem; background:white; box-sizing:border-box;">
                    <select id="visitTime" required style="width:100%; padding:11px 12px; border-radius:12px; border:1.5px solid #cbd5e1; font-size:0.84rem; background:white; box-sizing:border-box;">
                        <option value="08.00 - 09.30 WIB">08.00 - 09.30 WIB</option>
                        <option value="09.30 - 11.00 WIB">09.30 - 11.00 WIB</option>
                        <option value="13.00 - 14.00 WIB">13.00 - 14.00 WIB</option>
                    </select>
                </div>
                <input type="text" id="visitNote" placeholder="Catatan / pertanyaan (opsional)" style="width:100%; padding:11px 13px; border-radius:12px; border:1.5px solid #cbd5e1; font-size:0.85rem; background:white; box-sizing:border-box;">
                <button type="submit" style="width:100%; padding:12px 16px; border-radius:999px; border:none; background:linear-gradient(135deg, var(--emerald-600), var(--forest-800)); color:white; font-weight:800; font-size:0.88rem; cursor:pointer; display:inline-flex; align-items:center; justify-content:center; gap:8px; box-shadow:0 6px 16px rgba(5,150,105,0.25);">
                    <i class="fab fa-whatsapp" style="font-size:1.05rem;"></i> Jadwalkan Kunjungan via WhatsApp
                </button>
            </form>
        </div>
    </section>
    <script>
        function submitVisitSchedule(e) {
            e.preventDefault();
            const parent = document.getElementById('visitParentName').value.trim();
            const student = document.getElementById('visitStudentName').value.trim();
            const dateVal = document.getElementById('visitDate').value;
            const timeVal = document.getElementById('visitTime').value;
            const noteVal = document.getElementById('visitNote').value.trim();
            const wa = "{{ preg_replace('/[^0-9]/', '', !empty($cfg['visit_whatsapp']) ? $cfg['visit_whatsapp'] : ($cfg['wa_number'] ?? '6281234567890')) }}";

            let msg = `Assalamu'alaikum Admin SDIT AN NADZIR,%0ASaya ingin menjadwalkan kunjungan sekolah:%0A` +
                      `- Nama Orang Tua/Wali: ${encodeURIComponent(parent)}%0A` +
                      `- Nama Calon Siswa: ${encodeURIComponent(student)}%0A` +
                      `- Tanggal Kunjungan: ${encodeURIComponent(dateVal)}%0A` +
                      `- Jam Kunjungan: ${encodeURIComponent(timeVal)}`;
            if (noteVal) {
                msg += `%0A- Catatan: ${encodeURIComponent(noteVal)}`;
            }
            window.open(`https://wa.me/${wa}?text=${msg}`, '_blank');
            return false;
        }
    </script>
    @break

    @case('faqs')
    {{-- 6. FAQ SINGKAT PPDB --}}
    @if(!empty($cfg['faqs']))
    <section class="sec reveal" style="padding-top: 8px;">
        <div class="sec-head">
            <div class="sec-kicker">Informasi Pendaftaran</div>
            <h2 class="sec-title">Pertanyaan Umum (FAQ)</h2>
        </div>
        <div style="display:flex; flex-direction:column; gap:8px;">
            @foreach($cfg['faqs'] as $faq)
            <details style="background:white; border:1.5px solid #e2e8f0; border-radius:16px; padding:12px 16px;">
                <summary style="font-weight:800; font-size:0.86rem; color:var(--slate-900); cursor:pointer; list-style:none; display:flex; justify-content:space-between; align-items:center;">
                    <span>{{ $faq['q'] }}</span>
                    <i class="fas fa-chevron-down" style="font-size:0.74rem; color:var(--emerald-600);"></i>
                </summary>
                <p style="margin:8px 0 0; font-size:0.8rem; color:var(--slate-700); line-height:1.5;">{{ $faq['a'] }}</p>
            </details>
            @endforeach
        </div>
    </section>
    @endif

    @break

    @case('cta')
    {{-- 7. CTA PENDAFTARAN & KONTAK --}}
    <section class="cta-banner reveal" style="background: linear-gradient(155deg, var(--forest-950) 0%, var(--forest-800) 100%); color: white; border-radius: 26px; padding: 28px 20px; margin: 12px 16px 20px; text-align: center; box-shadow: 0 14px 32px rgba(15, 45, 29, 0.2);">
        <h3 style="margin:0 0 8px; font-size:1.3rem; font-weight:900;">{{ $cfg['cta_title'] }}</h3>
        <p style="margin:0 0 18px; font-size:0.85rem; opacity:0.9;">{{ $cfg['cta_desc'] }}</p>
        <div style="display:flex; flex-direction:column; gap:10px; align-items:center;">
            <a href="{{ $cfg['admisi_url'] }}" target="_blank" class="btn-cta-lime" style="width:100%; max-width:340px;">
                Daftar di admisi.annadzir.sch.id <i class="fas fa-arrow-right"></i>
            </a>
            <div style="display:flex; gap:8px; flex-wrap:wrap; justify-content:center; width:100%; max-width:340px;">
                @if(!empty($cfg['wa_number']))
                <a href="https://wa.me/{{ $cfg['wa_number'] }}?text={{ urlencode('Assalamualaikum, saya ingin bertanya informasi PPDB SDIT AN NADZIR') }}" target="_blank"
                   style="flex:1; min-width:140px; display:inline-flex; align-items:center; justify-content:center; gap:6px; padding:10px 14px; border-radius:999px; background:#22c55e; color:white; font-weight:800; font-size:0.82rem; text-decoration:none;">
                    <i class="fab fa-whatsapp"></i> Chat PPDB
                </a>
                @endif
                @if(!empty($cfg['maps_url']))
                <a href="{{ $cfg['maps_url'] }}" target="_blank"
                   style="flex:1; min-width:140px; display:inline-flex; align-items:center; justify-content:center; gap:6px; padding:10px 14px; border-radius:999px; background:rgba(255,255,255,0.16); border:1px solid rgba(255,255,255,0.28); color:white; font-weight:700; font-size:0.82rem; text-decoration:none;">
                    <i class="fas fa-map-marker-alt"></i> Lokasi Sekolah
                </a>
                @endif
            </div>
            <a href="https://api.whatsapp.com/send?text={{ urlencode("Yuk kenali SDIT AN NADZIR — {$cfg['tagline']}! Info & pendaftaran PPDB: " . url('/')) }}" target="_blank"
               style="display:inline-flex; align-items:center; justify-content:center; gap:6px; padding:8px 16px; border-radius:999px; background:rgba(255,255,255,0.1); border:1px dashed rgba(217,249,157,0.45); color:var(--lime-300); font-weight:700; font-size:0.76rem; text-decoration:none;">
                <i class="fas fa-share-alt"></i> Bagikan Info PPDB ke WhatsApp
            </a>
        </div>
    </section>

    @break

    @endswitch
    @endforeach

    {{-- Footer Mewah --}}
    <footer class="site-footer" style="background: linear-gradient(160deg, var(--forest-950) 0%, var(--forest-900) 100%); color: rgba(255,255,255,0.88); padding: 24px 20px 20px; border-radius: 26px; margin: 0 16px 18px; box-shadow: 0 10px 26px rgba(15, 45, 29, 0.2);">
        <div style="display:flex; align-items:center; gap:12px; margin-bottom:14px;">
            <img src="{{ asset('logo.png') }}" alt="Logo" style="width:42px; height:42px; border-radius:12px; background:white; padding:3px; object-fit:contain;" onerror="this.style.display='none'">
            <div>
                <div style="font-weight:900; font-size:1rem; color:white;">SDIT AN NADZIR</div>
                <div style="font-size:0.7rem; font-weight:700; color:var(--lime-300); letter-spacing:0.6px;">ISLAMIC SCHOOL</div>
            </div>
        </div>

        <p style="margin:0 0 14px; font-size:0.8rem; line-height:1.55; color:rgba(255,255,255,0.8);">
            <i class="fas fa-map-marker-alt" style="color:var(--lime-300); margin-right:6px;"></i>
            Bendungan Karet Cisirih, Kp. Cukang RT.09/RW.02, Desa Kamasan, Kec. Cinangka, Kab. Serang, Banten 42167<br>
            <i class="fas fa-clock" style="color:var(--lime-300); margin-right:6px; margin-top:6px;"></i>
            Layanan Sekolah: Senin – Jum'at, 07.15 – 14.30 WIB
        </p>

        <div style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:16px;">
            <a href="{{ $cfg['admisi_url'] }}" target="_blank" style="padding:7px 12px; border-radius:999px; background:var(--lime-300); color:var(--forest-950); font-weight:800; font-size:0.75rem; text-decoration:none;">
                Daftar PPDB
            </a>
            @if(!empty($cfg['wa_number']))
            <a href="https://wa.me/{{ $cfg['wa_number'] }}" target="_blank" style="padding:7px 12px; border-radius:999px; background:rgba(255,255,255,0.12); color:white; font-weight:700; font-size:0.75rem; text-decoration:none;">
                <i class="fab fa-whatsapp"></i> WhatsApp
            </a>
            @endif
            @if(!empty($cfg['maps_url']))
            <a href="{{ $cfg['maps_url'] }}" target="_blank" style="padding:7px 12px; border-radius:999px; background:rgba(255,255,255,0.12); color:white; font-weight:700; font-size:0.75rem; text-decoration:none;">
                <i class="fas fa-location-arrow"></i> Maps
            </a>
            @endif
            <a href="{{ route('login') }}" style="padding:7px 12px; border-radius:999px; background:rgba(255,255,255,0.12); color:white; font-weight:700; font-size:0.75rem; text-decoration:none;">
                Portal Guru
            </a>
        </div>

        @if(!empty($cfg['instagram_url']) || !empty($cfg['youtube_url']) || !empty($cfg['tiktok_url']))
        <div style="display:flex; gap:10px; margin-bottom:16px;">
            @if(!empty($cfg['instagram_url']))
                <a href="{{ $cfg['instagram_url'] }}" target="_blank" style="width:36px; height:36px; border-radius:50%; background:rgba(255,255,255,0.14); color:white; display:inline-flex; align-items:center; justify-content:center; font-size:0.95rem; text-decoration:none;"><i class="fab fa-instagram"></i></a>
            @endif
            @if(!empty($cfg['youtube_url']))
                <a href="{{ $cfg['youtube_url'] }}" target="_blank" style="width:36px; height:36px; border-radius:50%; background:rgba(255,255,255,0.14); color:white; display:inline-flex; align-items:center; justify-content:center; font-size:0.95rem; text-decoration:none;"><i class="fab fa-youtube"></i></a>
            @endif
            @if(!empty($cfg['tiktok_url']))
                <a href="{{ $cfg['tiktok_url'] }}" target="_blank" style="width:36px; height:36px; border-radius:50%; background:rgba(255,255,255,0.14); color:white; display:inline-flex; align-items:center; justify-content:center; font-size:0.95rem; text-decoration:none;"><i class="fab fa-tiktok"></i></a>
            @endif
        </div>
        @endif

        <div style="border-top:1px solid rgba(255,255,255,0.14); padding-top:12px; text-align:center; font-size:0.72rem; color:rgba(255,255,255,0.65);">
            &copy; {{ date('Y') }} SDIT AN NADZIR &bull; ISLAMIC SCHOOL
        </div>
    </footer>

</div>

{{-- Sticky Bottom Bar Khusus HP (4 Tab Ramah Jempol) --}}
<div class="mobile-sticky-bar">
    <a href="#beranda" class="nav-tab-item active">
        <i class="fas fa-home"></i>
        <span>Beranda</span>
    </a>
    <a href="#program" class="nav-tab-item">
        <i class="fas fa-compass"></i>
        <span>Jelajahi</span>
    </a>
    <a href="#kabar" class="nav-tab-item">
        <i class="fas fa-images"></i>
        <span>Kabar</span>
    </a>
    <a href="{{ $cfg['admisi_url'] }}" target="_blank" class="nav-tab-item" style="background: var(--lime-300); color: var(--forest-950); font-weight: 800;">
        <i class="fas fa-calendar-check"></i>
        <span>Daftar</span>
    </a>
</div>

{{-- Modal Lightbox Foto --}}
<div id="photoLightbox" onclick="this.style.display='none'" style="display:none; position:fixed; inset:0; z-index:999; background:rgba(0,0,0,0.88); align-items:center; justify-content:center; padding:16px; flex-direction:column;">
    <img id="lbImg" src="" style="max-width:100%; max-height:78vh; border-radius:16px; object-fit:contain;">
    <div id="lbCap" style="color:white; font-weight:700; font-size:0.9rem; margin-top:12px; text-align:center;"></div>
</div>

{{-- Modal Video --}}
<div id="videoModal" onclick="closeVideoModal()" style="display:none; position:fixed; inset:0; z-index:999; background:rgba(0,0,0,0.88); align-items:center; justify-content:center; padding:16px;">
    <div id="videoBox" onclick="event.stopPropagation()" style="width:100%; max-width:560px; background:#000; border-radius:16px; overflow:hidden; position:relative;">
        <button onclick="closeVideoModal()" style="position:absolute; top:8px; right:8px; z-index:10; background:rgba(255,255,255,0.2); color:white; border:none; width:34px; height:34px; border-radius:50%; font-weight:800; cursor:pointer;">&times;</button>
        <iframe id="videoFrame" src="" style="width:100%; aspect-ratio:16/9; border:none; display:block;" allowfullscreen allow="autoplay; encrypted-media; picture-in-picture"></iframe>
        <video id="videoPlayer" controls autoplay playsinline style="width:100%; max-height:78vh; display:none; background:#000;"></video>
        <div id="videoFallbackWrap" style="display:none; padding:10px 14px; background:#0f172a; text-align:center; border-top:1px solid rgba(255,255,255,0.12);">
            <a id="videoFallbackLink" href="#" target="_blank" style="color:#a7f3d0; font-size:0.8rem; font-weight:700; text-decoration:none; display:inline-flex; align-items:center; gap:6px;">
                <i class="fas fa-external-link-alt"></i> Jika video tidak muncul, klik untuk buka di aplikasi
            </a>
        </div>
    </div>
</div>

<script>
// Smooth Scroll Reveal + Top Progress Bar
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            observer.unobserve(entry.target);
        }
    });
}, { threshold: 0.08, rootMargin: '0px 0px -30px 0px' });
document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

window.addEventListener('scroll', () => {
    const bar = document.getElementById('scrollProgressBar');
    if (!bar) return;
    const h = document.documentElement.scrollHeight - window.innerHeight;
    const pct = h > 0 ? Math.min(100, (window.scrollY / h) * 100) : 0;
    bar.style.width = pct + '%';
}, { passive: true });

function openLightbox(src, cap) {
    document.getElementById('lbImg').src = src;
    document.getElementById('lbCap').innerText = cap;
    document.getElementById('photoLightbox').style.display = 'flex';
}
function openVideoModal(url, orientation, rawUrl) {
    const box = document.getElementById('videoBox');
    const frame = document.getElementById('videoFrame');
    const player = document.getElementById('videoPlayer');
    const fallbackWrap = document.getElementById('videoFallbackWrap');
    const fallbackLink = document.getElementById('videoFallbackLink');

    if (orientation === 'portrait') {
        box.style.maxWidth = '360px';
        frame.style.aspectRatio = '9 / 16';
    } else {
        box.style.maxWidth = '560px';
        frame.style.aspectRatio = '16 / 9';
    }

    const isDirectVideo = /\.(mp4|webm|mov|ogg)(\?|$)/i.test(url);
    if (isDirectVideo) {
        frame.style.display = 'none';
        frame.src = '';
        player.src = url;
        player.style.display = 'block';
        fallbackWrap.style.display = 'none';
    } else {
        player.pause();
        player.src = '';
        player.style.display = 'none';

        let finalUrl = url;
        if (finalUrl.includes('youtube.com/embed/') && !finalUrl.includes('autoplay=')) {
            finalUrl += (finalUrl.includes('?') ? '&' : '?') + 'autoplay=1';
        }
        frame.src = finalUrl;
        frame.style.display = 'block';

        fallbackLink.href = rawUrl || url;
        fallbackWrap.style.display = 'block';
    }

    document.getElementById('videoModal').style.display = 'flex';
}
function closeVideoModal() {
    const frame = document.getElementById('videoFrame');
    const player = document.getElementById('videoPlayer');
    frame.src = '';
    player.pause();
    player.src = '';
    document.getElementById('videoModal').style.display = 'none';
}

// Auto-scroll lembut ke kiri untuk Galeri Foto & Video Testimoni (jeda saat disentuh/hover)
function initAutoScroll(trackId, speed) {
    const track = document.getElementById(trackId);
    if (!track) return;
    let paused = false;
    let pos = 0;

    track.addEventListener('mouseenter', () => { paused = true; });
    track.addEventListener('mouseleave', () => { paused = false; pos = track.scrollLeft; });
    track.addEventListener('touchstart', () => { paused = true; }, { passive: true });
    track.addEventListener('touchend', () => {
        setTimeout(() => { pos = track.scrollLeft; paused = false; }, 1200);
    }, { passive: true });

    function step() {
        if (!paused && track.scrollWidth > track.clientWidth) {
            pos += speed;
            const half = track.scrollWidth / 2;
            if (pos >= half) pos = 0;
            track.scrollLeft = pos;
        }
        requestAnimationFrame(step);
    }
    requestAnimationFrame(step);
}
initAutoScroll('galleryTrack', 0.45);
initAutoScroll('videoTrack', 0.35);
</script>
</body>
</html>
