<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <meta name="theme-color" content="#065f46">
    <title>SDIT AN NADZIR — Sekolah Bahagia dengan Mimpi Luar Biasa</title>
    <link rel="icon" type="image/png" href="{{ asset('logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --emerald-950: #022c22;
            --emerald-900: #064e3b;
            --emerald-800: #065f46;
            --emerald-600: #059669;
            --emerald-500: #10b981;
            --emerald-50:  #ecfdf5;
            --gold-600:    #d97706;
            --gold-500:    #f59e0b;
            --gold-100:    #fef3c7;
            --slate-900:   #0f172a;
            --slate-700:   #334155;
            --slate-500:   #64748b;
            --bg:          #f8fafc;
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
            font-weight: 700;
            color: var(--gold-600);
            letter-spacing: 0.4px;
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

        /* Hero Section */
        .hero {
            background: linear-gradient(155deg, var(--emerald-950) 0%, var(--emerald-800) 58%, #0d9488 100%);
            color: white;
            padding: 34px 20px 40px;
            position: relative;
            overflow: hidden;
            border-bottom-left-radius: 28px;
            border-bottom-right-radius: 28px;
        }
        .hero::before {
            content: '';
            position: absolute;
            width: 240px;
            height: 240px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(245, 158, 11, 0.22) 0%, transparent 70%);
            top: -60px;
            right: -60px;
            pointer-events: none;
        }
        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.22);
            backdrop-filter: blur(6px);
            padding: 6px 14px;
            border-radius: 30px;
            font-size: 0.72rem;
            font-weight: 800;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            color: #fef08a;
            margin-bottom: 14px;
        }
        .hero h1 {
            margin: 0 0 10px;
            font-size: 1.78rem;
            font-weight: 900;
            line-height: 1.2;
            letter-spacing: -0.5px;
        }
        .hero h1 span {
            color: #fcd34d;
        }
        .hero p {
            margin: 0 0 22px;
            font-size: 0.9rem;
            line-height: 1.6;
            color: rgba(255, 255, 255, 0.9);
        }
        .hero-cta-group {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        @media (min-width: 768px) {
            .hero { padding: 48px 40px; }
            .hero h1 { font-size: 2.3rem; }
            .hero-cta-group { flex-direction: row; }
        }
        .btn-cta-gold {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-height: 50px;
            padding: 13px 22px;
            border-radius: 16px;
            background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
            color: white;
            font-weight: 800;
            font-size: 0.95rem;
            text-decoration: none;
            box-shadow: 0 10px 24px rgba(217, 119, 6, 0.35);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }
        .btn-cta-gold:active { transform: scale(0.97); }
        .btn-cta-glass {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-height: 48px;
            padding: 12px 20px;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.28);
            color: white;
            font-weight: 700;
            font-size: 0.88rem;
            text-decoration: none;
            transition: transform 0.18s ease;
        }
        .btn-cta-glass:active { transform: scale(0.97); }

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
            background: linear-gradient(135deg, var(--emerald-800), var(--emerald-600));
            color: #fef08a;
            font-size: 1.35rem;
            font-weight: 900;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            box-shadow: 0 6px 14px rgba(5, 150, 105, 0.22);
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
        @media (min-width: 768px) {
            .photo-card { flex: 0 0 32%; }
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
            flex: 0 0 78%;
            scroll-snap-align: start;
            border-radius: 20px;
            overflow: hidden;
            background: #0f172a;
            position: relative;
            aspect-ratio: 16 / 10;
            cursor: pointer;
            box-shadow: 0 8px 20px rgba(15, 23, 42, 0.14);
        }
        @media (min-width: 768px) {
            .video-card { flex: 0 0 46%; }
        }
        .video-card img { width: 100%; height: 100%; object-fit: cover; opacity: 0.78; }
        .video-play-btn {
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            width: 56px; height: 56px;
            border-radius: 50%;
            background: rgba(245, 158, 11, 0.95);
            color: white;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.3rem;
            box-shadow: 0 0 0 8px rgba(245, 158, 11, 0.25);
        }
        .video-label {
            position: absolute;
            bottom: 0; left: 0; right: 0;
            padding: 12px 14px;
            background: linear-gradient(to top, rgba(0,0,0,0.85), transparent);
            color: white;
            font-size: 0.82rem;
            font-weight: 800;
        }

        /* CTA Banner */
        .cta-banner {
            margin: 10px 18px 28px;
            background: linear-gradient(135deg, var(--emerald-900), var(--emerald-800));
            border-radius: 24px;
            padding: 26px 20px;
            text-align: center;
            color: white;
            box-shadow: 0 12px 28px rgba(6, 95, 70, 0.25);
        }
        @media (min-width: 768px) {
            .cta-banner { margin: 10px 40px 36px; padding: 34px; }
        }

        /* Sticky Mobile Bottom Bar (Thumb Zone) */
        .mobile-sticky-bar {
            position: fixed;
            bottom: 0; left: 0; right: 0;
            z-index: 60;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(12px);
            border-top: 1px solid #e2e8f0;
            padding: 10px 14px;
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 10px;
            box-shadow: 0 -6px 20px rgba(15, 23, 42, 0.08);
        }
        .sticky-btn-register {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            min-height: 46px; border-radius: 14px;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: white; font-weight: 800; font-size: 0.88rem; text-decoration: none;
            box-shadow: 0 4px 12px rgba(217, 119, 6, 0.3);
        }
        .sticky-btn-login {
            display: flex; align-items: center; justify-content: center; gap: 6px;
            min-height: 46px; border-radius: 14px;
            background: var(--emerald-50); color: var(--emerald-800);
            border: 1.5px solid #a7f3d0;
            font-weight: 800; font-size: 0.84rem; text-decoration: none;
        }

        /* Smooth Scroll Reveal Animation */
        .reveal {
            opacity: 0;
            transform: translateY(18px);
            transition: opacity 0.55s cubic-bezier(0.22, 1, 0.36, 1), transform 0.55s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }
    </style>
</head>
<body>

<div class="app-shell">

    {{-- Top Navbar --}}
    <header class="top-nav">
        <a href="/" class="brand-wrap">
            <img src="{{ asset('logo.png') }}" alt="Logo SDIT AN NADZIR" class="brand-logo" onerror="this.style.display='none'">
            <div>
                <div class="brand-title">SDIT AN NADZIR</div>
                <div class="brand-sub">An Nadzir Islamic School</div>
            </div>
        </a>
        @auth
            <a href="{{ route('dashboard') }}" class="nav-login-btn">
                <i class="fas fa-th-large"></i> Dashboard
            </a>
        @else
            <a href="{{ route('login') }}" class="nav-login-btn">
                <i class="fas fa-sign-in-alt"></i> Portal Guru
            </a>
        @endauth
    </header>

    {{-- 1. HERO SECTION --}}
    <section class="hero">
        <div class="hero-badge">
            <i class="fas fa-sparkles"></i> Penerimaan Peserta Didik Baru
        </div>
        <h1>Sekolah Bahagia dengan <span>Mimpi Luar Biasa</span></h1>
        <p>
            Membentuk generasi Qur'ani yang berakhlak mulia, cerdas, berjiwa pemimpin, dan peduli lingkungan bersama <strong>SDIT AN NADZIR</strong>.
        </p>
        <div class="hero-cta-group">
            <a href="https://admisi.annadzir.sch.id" target="_blank" class="btn-cta-gold">
                <i class="fas fa-user-plus"></i> Daftar Sekarang (PPDB Online)
            </a>
            <a href="#program" class="btn-cta-glass">
                <i class="fas fa-compass"></i> Jelajahi Program Kami
            </a>
        </div>
    </section>

    {{-- 2. JARGON SMILE --}}
    <section class="sec reveal">
        <div class="sec-head">
            <div class="sec-kicker">Karakter Utama Siswa</div>
            <h2 class="sec-title">Jargon Kami: <span style="color: var(--emerald-600);">S.M.I.L.E</span></h2>
        </div>

        <div class="smile-grid">
            <div class="smile-card">
                <div class="smile-letter">S</div>
                <div>
                    <div class="smile-word">Sholeh</div>
                    <div class="smile-desc">Taat beribadah, berakhlak karimah, dan mencintai Al-Qur'an.</div>
                </div>
            </div>
            <div class="smile-card">
                <div class="smile-letter">M</div>
                <div>
                    <div class="smile-word">Muslih</div>
                    <div class="smile-desc">Menjadi pribadi pembawa kebaikan dan teladan bagi sesama.</div>
                </div>
            </div>
            <div class="smile-card">
                <div class="smile-letter">I</div>
                <div>
                    <div class="smile-word">Intellectual Curiosity</div>
                    <div class="smile-desc">Rasa ingin tahu tinggi, kritis, kreatif, dan gemar belajar.</div>
                </div>
            </div>
            <div class="smile-card">
                <div class="smile-letter">L</div>
                <div>
                    <div class="smile-word">Leadership</div>
                    <div class="smile-desc">Mandiri, bertanggung jawab, dan siap menjadi pemimpin masa depan.</div>
                </div>
            </div>
            <div class="smile-card">
                <div class="smile-letter">E</div>
                <div>
                    <div class="smile-word">Environmentally</div>
                    <div class="smile-desc">Peduli, bersih, dan menjaga kelestarian lingkungan sekitar.</div>
                </div>
            </div>
        </div>
    </section>

    {{-- 3. PROGRAM UNGGULAN --}}
    <section id="program" class="sec reveal" style="padding-top: 8px;">
        <div class="sec-head">
            <div class="sec-kicker">Kurikulum &amp; Pembinaan</div>
            <h2 class="sec-title">Program Unggulan Sekolah</h2>
        </div>
        <div class="prog-grid">
            <div class="prog-card">
                <div class="prog-icon"><i class="fas fa-quran"></i></div>
                <div class="prog-title">Tahfidz &amp; Tilawati</div>
                <div class="prog-desc">Pembinaan bacaan Al-Qur'an bersanad &amp; target hafalan terukur.</div>
            </div>
            <div class="prog-card">
                <div class="prog-icon"><i class="fas fa-book-open"></i></div>
                <div class="prog-title">Akademik &amp; Calistung</div>
                <div class="prog-desc">Pendampingan literasi &amp; numerasi menyenangkan sejak kelas 1.</div>
            </div>
            <div class="prog-card">
                <div class="prog-icon"><i class="fas fa-futbol"></i></div>
                <div class="prog-title">Ekstrakurikuler</div>
                <div class="prog-desc">Futsal, Karate, Panahan, Pramuka, TIK, dan pengembangan bakat.</div>
            </div>
            <div class="prog-card">
                <div class="prog-icon"><i class="fas fa-heart"></i></div>
                <div class="prog-title">Full Day &amp; Boarding</div>
                <div class="prog-desc">Lingkungan belajar aman, nyaman, dan terpantau digital.</div>
            </div>
        </div>
    </section>

    {{-- 4. GALERI FOTO KEGIATAN (SWIPEABLE) --}}
    <section class="sec reveal" style="background: #f8fafc;">
        <div class="sec-head" style="display:flex; justify-content:space-between; align-items:flex-end;">
            <div>
                <div class="sec-kicker">Momen Kebahagiaan Siswa</div>
                <h2 class="sec-title">Foto Kegiatan Sekolah</h2>
            </div>
            <span style="font-size:0.74rem; color:var(--slate-500); font-weight:700;"><i class="fas fa-hand-pointer"></i> Geser</span>
        </div>

        <div class="h-scroll">
            <div class="photo-card" onclick="openLightbox('https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=900&q=80', 'Pembelajaran Aktif & Menyenangkan di Kelas')">
                <img src="https://images.unsplash.com/photo-1588072432836-e10032774350?auto=format&fit=crop&w=700&q=80" alt="Kegiatan Belajar" loading="lazy">
                <div class="photo-overlay">
                    <span class="photo-tag">Akademik</span>
                    <div class="photo-caption">Pembelajaran Aktif &amp; Menyenangkan</div>
                </div>
            </div>
            <div class="photo-card" onclick="openLightbox('https://images.unsplash.com/photo-1609599006353-e629aaabfeae?auto=format&fit=crop&w=900&q=80', 'Halaqah Tilawati & Tahfidz Al-Qur\'an')">
                <img src="https://images.unsplash.com/photo-1609599006353-e629aaabfeae?auto=format&fit=crop&w=700&q=80" alt="Halaqah Quran" loading="lazy">
                <div class="photo-overlay">
                    <span class="photo-tag">Qur'an</span>
                    <div class="photo-caption">Halaqah Tilawati &amp; Tahfidz</div>
                </div>
            </div>
            <div class="photo-card" onclick="openLightbox('https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=900&q=80', 'Ekstrakurikuler & Pengembangan Bakat')">
                <img src="https://images.unsplash.com/photo-1577896851231-70ef18881754?auto=format&fit=crop&w=700&q=80" alt="Ekstrakurikuler" loading="lazy">
                <div class="photo-overlay">
                    <span class="photo-tag">Eskul</span>
                    <div class="photo-caption">Ekstrakurikuler &amp; Karakter Pemimpin</div>
                </div>
            </div>
            <div class="photo-card" onclick="openLightbox('https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=900&q=80', 'Kegiatan Peduli Lingkungan & Outdoor')">
                <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=700&q=80" alt="Outdoor" loading="lazy">
                <div class="photo-overlay">
                    <span class="photo-tag">SMILE</span>
                    <div class="photo-caption">Eksplorasi &amp; Peduli Lingkungan</div>
                </div>
            </div>
        </div>
    </section>

    {{-- 5. TESTIMONI VIDEO & TULISAN --}}
    <section class="sec reveal">
        <div class="sec-head">
            <div class="sec-kicker">Kata Mereka Tentang Kami</div>
            <h2 class="sec-title">Testimoni Wali Murid</h2>
        </div>

        {{-- Video Testimoni --}}
        <div class="h-scroll" style="margin-bottom: 18px;">
            <div class="video-card" onclick="openVideoModal('https://www.youtube.com/embed/dQw4w9WgXcQ')">
                <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=700&q=80" alt="Video Testimoni 1" loading="lazy">
                <div class="video-play-btn"><i class="fas fa-play" style="margin-left:3px;"></i></div>
                <div class="video-label"><i class="fas fa-video" style="color:#fcd34d;"></i> Kesan Wali Murid Kelas 1 SDIT AN NADZIR</div>
            </div>
            <div class="video-card" onclick="openVideoModal('https://www.youtube.com/embed/dQw4w9WgXcQ')">
                <img src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=700&q=80" alt="Video Testimoni 2" loading="lazy">
                <div class="video-play-btn"><i class="fas fa-play" style="margin-left:3px;"></i></div>
                <div class="video-label"><i class="fas fa-video" style="color:#fcd34d;"></i> Perkembangan Hafalan &amp; Karakter Anak</div>
            </div>
        </div>

        {{-- Testimoni Tulisan --}}
        <div class="h-scroll">
            <div class="testi-card">
                <div>
                    <div class="testi-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="testi-quote">"Alhamdulillah anak saya senang sekali berangkat ke sekolah setiap pagi. Guru-gurunya sabar, hafalan Qur'annya berkembang pesat, dan adabnya di rumah jauh lebih baik."</p>
                </div>
                <div class="testi-author">
                    <div class="testi-avatar">B</div>
                    <div>
                        <div style="font-weight:800; font-size:0.84rem;">Bunda Aisyah</div>
                        <div style="font-size:0.72rem; color:var(--slate-500);">Wali Murid Kelas 2</div>
                    </div>
                </div>
            </div>
            <div class="testi-card">
                <div>
                    <div class="testi-stars"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
                    <p class="testi-quote">"Program SMILE benar-benar terasa. Anak jadi lebih mandiri, berani tampil, dan laporan perkembangan Tilawati &amp; Tahfidz-nya sangat jelas."</p>
                </div>
                <div class="testi-author">
                    <div class="testi-avatar">A</div>
                    <div>
                        <div style="font-weight:800; font-size:0.84rem;">Ayah Muhammad</div>
                        <div style="font-size:0.72rem; color:var(--slate-500);">Wali Murid Kelas 4</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 6. CTA PENDAFTARAN --}}
    <section class="cta-banner reveal">
        <h3 style="margin:0 0 8px; font-size:1.3rem; font-weight:900;">Siap Bergabung Bersama Keluarga Besar SDIT AN NADZIR?</h3>
        <p style="margin:0 0 18px; font-size:0.85rem; opacity:0.9;">Kuota terbatas! Daftarkan putra-putri Anda secara online sekarang.</p>
        <a href="https://admisi.annadzir.sch.id" target="_blank" class="btn-cta-gold" style="width:100%; max-width:340px;">
            <i class="fas fa-rocket"></i> Daftar di admisi.annadzir.sch.id
        </a>
    </section>

    {{-- Footer --}}
    <footer style="padding: 18px; text-align: center; font-size: 0.76rem; color: var(--slate-500); border-top: 1px solid #f1f5f9;">
        <strong>SDIT AN NADZIR</strong> &bull; Cinangka, Kab. Serang, Banten<br>
        &copy; {{ date('Y') }} An Nadzir Islamic School
    </footer>

</div>

{{-- Sticky Bottom Bar Khusus HP (Ramah Jempol) --}}
<div class="mobile-sticky-bar">
    <a href="https://admisi.annadzir.sch.id" target="_blank" class="sticky-btn-register">
        <i class="fas fa-user-plus"></i> Daftar Sekarang
    </a>
    @auth
        <a href="{{ route('dashboard') }}" class="sticky-btn-login">
            <i class="fas fa-th-large"></i> Dashboard
        </a>
    @else
        <a href="{{ route('login') }}" class="sticky-btn-login">
            <i class="fas fa-sign-in-alt"></i> Login
        </a>
    @endauth
</div>

{{-- Modal Lightbox Foto --}}
<div id="photoLightbox" onclick="this.style.display='none'" style="display:none; position:fixed; inset:0; z-index:999; background:rgba(0,0,0,0.88); align-items:center; justify-content:center; padding:16px; flex-direction:column;">
    <img id="lbImg" src="" style="max-width:100%; max-height:78vh; border-radius:16px; object-fit:contain;">
    <div id="lbCap" style="color:white; font-weight:700; font-size:0.9rem; margin-top:12px; text-align:center;"></div>
</div>

{{-- Modal Video --}}
<div id="videoModal" onclick="closeVideoModal()" style="display:none; position:fixed; inset:0; z-index:999; background:rgba(0,0,0,0.88); align-items:center; justify-content:center; padding:16px;">
    <div onclick="event.stopPropagation()" style="width:100%; max-width:560px; background:#000; border-radius:16px; overflow:hidden; position:relative;">
        <button onclick="closeVideoModal()" style="position:absolute; top:8px; right:8px; z-index:10; background:rgba(255,255,255,0.2); color:white; border:none; width:34px; height:34px; border-radius:50%; font-weight:800; cursor:pointer;">&times;</button>
        <iframe id="videoFrame" src="" style="width:100%; aspect-ratio:16/9; border:none;" allowfullscreen></iframe>
    </div>
</div>

<script>
// Smooth Scroll Reveal
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('visible');
            observer.unobserve(entry.target);
        }
    });
}, { threshold: 0.12 });
document.querySelectorAll('.reveal').forEach(el => observer.observe(el));

function openLightbox(src, cap) {
    document.getElementById('lbImg').src = src;
    document.getElementById('lbCap').innerText = cap;
    document.getElementById('photoLightbox').style.display = 'flex';
}
function openVideoModal(url) {
    document.getElementById('videoFrame').src = url + '?autoplay=1';
    document.getElementById('videoModal').style.display = 'flex';
}
function closeVideoModal() {
    document.getElementById('videoFrame').src = '';
    document.getElementById('videoModal').style.display = 'none';
}
</script>
</body>
</html>
