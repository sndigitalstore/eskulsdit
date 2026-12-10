@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

@if(Auth::user()->role === 'teacher' && !empty($missingDates))
    <!-- Overlay Lock Dashboard -->
    <div id="attendanceLockOverlay" style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.95); z-index: 99999; display: flex; justify-content: center; align-items: center; backdrop-filter: blur(12px); padding: 20px;">
        <div style="background: white; padding: 3rem 2.5rem; border-radius: 24px; max-width: 550px; width: 100%; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25); border: 1px solid #f1f5f9; text-align: center; border-top: 5px solid #ef4444;">
            <div style="width: 80px; height: 80px; background: #fee2e2; color: #ef4444; border-radius: 50%; display: flex; justify-content: center; align-items: center; margin: 0 auto 1.5rem; font-size: 2.5rem; box-shadow: 0 10px 20px -5px rgba(239, 68, 68, 0.2); animation: pulse 2s infinite;">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h2 style="font-size: 1.5rem; font-weight: 800; color: #1e293b; margin-bottom: 12px; letter-spacing: -0.5px;">Kewajiban Absensi Tertunda!</h2>
            <p style="color: #64748b; font-size: 0.95rem; line-height: 1.6; margin-bottom: 2rem;">
                Anda memiliki <strong>{{ count($missingDates) }} sesi absensi</strong> untuk eskul <strong>{{ $teacherEskul->name ?? '-' }}</strong> yang belum diisi dalam 30 hari terakhir. Silakan isi terlebih dahulu untuk membuka akses penuh ke dasbor Anda.
            </p>
            <div style="max-height: 220px; overflow-y: auto; margin-bottom: 2rem; border: 1px solid #e2e8f0; border-radius: 12px; background: #f8fafc; padding: 10px;">
                <table style="width: 100%; border-collapse: collapse; font-size: 0.9rem;">
                    <thead>
                        <tr style="border-bottom: 2px solid #cbd5e1;">
                            <th style="padding: 8px; color: #475569; font-weight: 700; text-align: left;">Tanggal</th>
                            <th style="padding: 8px; text-align: right; color: #475569; font-weight: 700;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($missingDates as $date)
                            <tr style="border-bottom: 1px solid #e2e8f0;">
                                <td style="padding: 10px; color: #334155; font-weight: 600; text-align: left;">
                                    <i class="far fa-calendar-alt" style="margin-right: 6px; color: #64748b;"></i>
                                    {{ \Carbon\Carbon::parse($date)->isoFormat('D MMMM Y') }}
                                </td>
                                <td style="padding: 10px; text-align: right;">
                                    <a href="/attendance/create?eskul_id={{ $teacherEskul->id }}&date={{ $date }}" class="btn-submit" style="padding: 6px 14px; font-size: 0.8rem; border-radius: 8px; box-shadow: 0 4px 10px rgba(16, 185, 129, 0.2); text-decoration: none; display: inline-block;">
                                        Isi Absen
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <p style="font-size: 0.8rem; color: #94a3b8; font-weight: 500; display: flex; justify-content: center; align-items: center; gap: 6px;">
                <i class="fas fa-lock"></i> Sistem Penguncian Otomatis - SIMUTQIN
            </p>
        </div>
    </div>
@endif

<!-- STYLES KHUSUS DASHBOARD RESPONSIVE & ESTETIKA MOBILE -->
<style>
.hero-mobile-bar {
    display: none;
}
.hero-body-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    width: 100%;
}
.hero-desktop-clock {
    display: block;
    text-align: right;
    z-index: 2;
}

@media (max-width: 768px) {
    /* 1. HERO SECTION MOBILE (RAPI & ESTETIK) */
    .dashboard-hero {
        padding: 16px 18px !important;
        border-radius: 20px !important;
        margin-bottom: 16px !important;
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 60%, #f1f5f9 100%) !important;
        box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.05) !important;
        display: block !important;
        text-align: left !important;
    }
    .hero-mobile-bar {
        display: flex !important;
        justify-content: space-between !important;
        align-items: center !important;
        margin-bottom: 12px !important;
        padding-bottom: 10px !important;
        border-bottom: 1px dashed #e2e8f0 !important;
    }
    .hero-mobile-date {
        font-size: 0.78rem !important;
        font-weight: 600 !important;
        color: #64748b !important;
        display: flex !important;
        align-items: center !important;
        gap: 6px !important;
    }
    .hero-mobile-clock-pill {
        background: #ecfdf5 !important;
        color: #059669 !important;
        border: 1px solid #a7f3d0 !important;
        padding: 3px 10px !important;
        border-radius: 20px !important;
        font-weight: 800 !important;
        font-size: 0.82rem !important;
        display: inline-flex !important;
        align-items: center !important;
        gap: 6px !important;
        box-shadow: 0 2px 6px rgba(16, 185, 129, 0.12) !important;
    }
    .live-pulse-dot {
        width: 7px;
        height: 7px;
        background: #10b981;
        border-radius: 50%;
        display: inline-block;
        animation: pulseGreen 1.8s infinite;
    }
    @keyframes pulseGreen {
        0% { transform: scale(0.9); opacity: 0.8; box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.7); }
        70% { transform: scale(1.1); opacity: 1; box-shadow: 0 0 0 5px rgba(16, 185, 129, 0); }
        100% { transform: scale(0.9); opacity: 0.8; box-shadow: 0 0 0 0 rgba(16, 185, 129, 0); }
    }
    .hero-body-row {
        display: block !important;
        text-align: left !important;
    }
    .hero-main-info {
        text-align: left !important;
        width: 100% !important;
    }
    .hero-greeting {
        font-size: 1.35rem !important;
        font-weight: 800 !important;
        color: #0f172a !important;
        line-height: 1.3 !important;
        margin-bottom: 6px !important;
        text-align: left !important;
    }
    .hero-subinfo {
        flex-direction: column !important;
        align-items: flex-start !important;
        gap: 8px !important;
        text-align: left !important;
    }
    .hero-academic-term {
        font-size: 0.82rem !important;
        color: #64748b !important;
        margin-bottom: 4px !important;
    }
    .hero-badges-wrap {
        display: flex !important;
        flex-wrap: wrap !important;
        gap: 6px !important;
        justify-content: flex-start !important;
    }
    .hero-badges-wrap span {
        font-size: 0.72rem !important;
        padding: 3px 9px !important;
        border-radius: 10px !important;
        font-weight: 700 !important;
    }
    .hero-desktop-clock {
        display: none !important;
    }

    /* 2. FOKUS PENUGASAN (DUTY SWITCHER) MOBILE */
    .duty-switcher-container {
        padding: 12px 14px !important;
        border-radius: 18px !important;
        margin-bottom: 16px !important;
        display: flex !important;
        flex-direction: column !important;
        align-items: stretch !important;
        gap: 10px !important;
    }
    .duty-subtext {
        display: none !important;
    }
    .duty-switcher-buttons {
        display: flex !important;
        gap: 8px !important;
        overflow-x: auto !important;
        -webkit-overflow-scrolling: touch !important;
        padding: 2px 2px 6px 2px !important;
        scrollbar-width: none !important;
        flex-wrap: nowrap !important;
        width: 100% !important;
    }
    .duty-switcher-buttons::-webkit-scrollbar {
        display: none !important;
    }
    .duty-switcher-btn {
        white-space: nowrap !important;
        flex-shrink: 0 !important;
        padding: 7px 14px !important;
        font-size: 0.8rem !important;
        border-radius: 12px !important;
    }
}

@media (max-width: 640px) {
    /* 3. STATS GRID (2 KOLOM SIMETRIS RAPI DI MOBILE) */
    .stats-grid-container {
        grid-template-columns: repeat(2, 1fr) !important;
        gap: 10px !important;
        margin-bottom: 18px !important;
    }
    .stats-grid-container .card {
        min-height: 105px !important;
        padding: 12px 12px 10px 12px !important;
        border-radius: 16px !important;
        margin-bottom: 0 !important;
    }
    .stats-grid-container .card h3 {
        font-size: 1.5rem !important;
        margin-bottom: 2px !important;
        line-height: 1.15 !important;
    }
    .stats-grid-container .card.card-schedule h3 {
        font-size: 0.92rem !important;
        line-height: 1.25 !important;
        margin-top: 3px !important;
        margin-bottom: 4px !important;
        word-break: normal !important;
    }
    .stats-grid-container .card p {
        font-size: 0.74rem !important;
        line-height: 1.25 !important;
        margin-bottom: 3px !important;
    }
    .stats-grid-container .card .stat-icon-wrapper {
        width: 32px !important;
        height: 32px !important;
        border-radius: 9px !important;
    }
    .stats-grid-container .card .stat-icon-wrapper i {
        font-size: 0.92rem !important;
    }
    .stats-grid-container .card svg {
        height: 22px !important;
        bottom: 4px !important;
        opacity: 0.65 !important;
    }

    /* 4. ESKUL ACTION BUTTONS (2x2 GRID RAPI) */
    .eskul-action-btns {
        display: grid !important;
        grid-template-columns: 1fr 1fr !important;
        gap: 8px !important;
        width: 100% !important;
    }
    .eskul-action-btns .btn {
        width: 100% !important;
        justify-content: center !important;
        font-size: 0.78rem !important;
        padding: 8px 10px !important;
    }
}
</style>

<!-- Hero Section -->
<div class="dashboard-hero" style="background: linear-gradient(135deg, #ffffff 0%, #f8fafc 50%, #f1f5f9 100%); padding: 26px 30px; border-radius: 22px; border: 1px solid rgba(226, 232, 240, 0.9); box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.04); margin-bottom: 24px; position: relative; overflow: hidden;">
    <!-- Mobile-Only Status Bar (Date + Live Clock Pill) -->
    <div class="hero-mobile-bar">
        <div class="hero-mobile-date">
            <i class="far fa-calendar-alt"></i> {{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y') }}
        </div>
        <div class="hero-mobile-clock-pill">
            <span class="live-pulse-dot"></span>
            <span class="live-clock-text">{{ \Carbon\Carbon::now()->format('H:i') }}</span>
        </div>
    </div>

    <div class="hero-body-row">
        <div class="hero-main-info" style="z-index: 2;">
            <h2 class="hero-greeting" style="font-size: 1.85rem; font-weight: 800; color: #0f172a; margin-bottom: 6px; letter-spacing: -0.5px;">
                <span id="greeting">Selamat Datang</span>, {{ Auth::user()->name }}! 👋
            </h2>
            <div class="hero-subinfo" style="display: flex; gap: 8px; align-items: center; margin-bottom: 8px; flex-wrap: wrap;">
                <p class="hero-academic-term" style="color: #64748b; font-size: 0.92rem; margin: 0; font-weight: 500;">
                     Tahun Ajaran <b style="color: #0f172a;">{{ $activeYear ? $activeYear->name : '-' }}</b> • Semester <b style="color: #0f172a;">{{ $activeYear ? $activeYear->active_semester : '-' }}</b>
                </p>
                <div class="hero-badges-wrap" style="display: inline-flex; gap: 6px; align-items: center; flex-wrap: wrap;">
                    @if(Auth::user()->role === 'admin')
                        <span style="background: #e0e7ff; color: #4338ca; font-size: 0.75rem; padding: 4px 12px; border-radius: 20px; font-weight: 700;">Kesiswaan & Administrator</span>
                    @elseif(Auth::user()->role === 'curriculum')
                        <span style="background: #e0f2fe; color: #0369a1; font-size: 0.75rem; padding: 4px 12px; border-radius: 20px; font-weight: 700;"><i class="fas fa-graduation-cap"></i> Tim Kurikulum</span>
                    @elseif(Auth::user()->role === 'headmaster')
                        <span style="background: #fef3c7; color: #92400e; font-size: 0.75rem; padding: 4px 12px; border-radius: 20px; font-weight: 700;"><i class="fas fa-user-tie"></i> Kepala Sekolah</span>
                    @else
                        @if($isHomeroomTeacher)
                            <span style="background: #e0f2fe; color: #0369a1; font-size: 0.75rem; padding: 4px 12px; border-radius: 20px; font-weight: 700;">Wali Kelas {{ $homeroomClass }}</span>
                        @endif
                        @if(Auth::user()->eskul)
                            <span style="background: #ecfdf5; color: #047857; font-size: 0.75rem; padding: 4px 12px; border-radius: 20px; font-weight: 700;">Pembina {{ Auth::user()->eskul->name }}</span>
                        @endif
                        @if(isset($myTilawatiGroups) && $myTilawatiGroups->isNotEmpty())
                            <span style="background: #ecfdf5; color: #047857; font-size: 0.75rem; padding: 4px 12px; border-radius: 20px; font-weight: 700;"><i class="fas fa-book-reader"></i> Pembimbing Tilawati ({{ $myTilawatiGroups->count() }})</span>
                        @endif
                        @if(isset($myTahfidzGroups) && $myTahfidzGroups->isNotEmpty())
                            <span style="background: #f0f9ff; color: #0369a1; font-size: 0.75rem; padding: 4px 12px; border-radius: 20px; font-weight: 700;"><i class="fas fa-quran"></i> Pembimbing Tahfidz ({{ $myTahfidzGroups->count() }})</span>
                        @endif
                        @if(isset($mySubjectsCount) && $mySubjectsCount > 0)
                            <span style="background: #f5f3ff; color: #6d28d9; font-size: 0.75rem; padding: 4px 12px; border-radius: 20px; font-weight: 700;"><i class="fas fa-graduation-cap"></i> Guru Mapel ({{ $mySubjectsCount }})</span>
                        @endif
                        @if($isMunaqisyExaminer ?? false)
                            <span style="background: #e0e7ff; color: #3730a3; font-size: 0.75rem; padding: 4px 12px; border-radius: 20px; font-weight: 700;"><i class="fas fa-user-check"></i> Dewan Munaqisy</span>
                        @endif
                    @endif
                </div>
            </div>
        </div>
        <div class="hero-desktop-clock" style="text-align: right; z-index: 2;">
            <div id="clock" style="font-size: 2.1rem; font-weight: 800; color: #10b981; letter-spacing: -0.5px;">00:00</div>
            <div style="font-size: 0.88rem; font-weight: 600; color: #64748b;">{{ \Carbon\Carbon::now()->isoFormat('dddd, D MMMM Y') }}</div>
        </div>
    </div>
    <!-- Decor -->
    <i class="fas fa-chart-line decor-icon" style="position: absolute; right: -15px; bottom: -25px; font-size: 9.5rem; color: rgba(99, 102, 241, 0.04);"></i>
</div>

{{-- HONORARIUM PEMBINA ESKUL BULAN INI (KHUSUS AKUN PEMBINA) --}}
@if(isset($coachHonorSummary) && $coachHonorSummary)
    <div class="card" style="background: linear-gradient(135deg, #065f46 0%, #059669 60%, #10b981 100%); color: white; border-radius: 20px; padding: 20px 24px; margin-bottom: 22px; box-shadow: 0 10px 24px -6px rgba(5, 150, 105, 0.28); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <div style="display: flex; align-items: center; gap: 16px;">
            <div style="width: 52px; height: 52px; border-radius: 14px; background: rgba(255,255,255,0.2); display: flex; align-items: center; justify-content: center; font-size: 1.5rem; flex-shrink: 0;">
                <i class="fas fa-money-bill-wave"></i>
            </div>
            <div>
                <div style="font-size: 0.76rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; opacity: 0.9;">
                    Honorarium Pembina • {{ now()->translatedFormat('F Y') }}
                </div>
                <div style="font-size: 1.65rem; font-weight: 900; margin: 2px 0;">
                    Rp {{ number_format($coachHonorSummary['total_amount'], 0, ',', '.') }}
                </div>
                <div style="font-size: 0.82rem; opacity: 0.92;">
                    <strong>{{ $coachHonorSummary['sessions_count'] }}x Pertemuan Hadir</strong>
                    &times; Rp {{ number_format($coachHonorSummary['rate'], 0, ',', '.') }}
                    ({{ $coachHonorSummary['coach_type'] === 'external' ? 'Guru Luar' : 'Guru Internal' }})
                    @if($coachHonorSummary['bonus'] > 0)
                        &bull; Bonus +Rp {{ number_format($coachHonorSummary['bonus'], 0, ',', '.') }}
                    @endif
                </div>
            </div>
        </div>
        <div style="text-align: right;">
            @if($coachHonorSummary['status'] === 'paid')
                <span style="background: #dcfce7; color: #15803d; padding: 6px 14px; border-radius: 20px; font-size: 0.78rem; font-weight: 800; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fas fa-check-circle"></i> Sudah Dibayar
                </span>
            @else
                <span style="background: rgba(255,255,255,0.2); color: white; padding: 6px 14px; border-radius: 20px; font-size: 0.78rem; font-weight: 800; display: inline-flex; align-items: center; gap: 6px;">
                    <i class="fas fa-clock"></i> Akumulasi Berjalan
                </span>
            @endif
        </div>
    </div>
@endif

{{-- PENGINGAT DEWAN MUNAQISY (KHUSUS AKUN PENGUJI) --}}
@if(($isMunaqisyExaminer ?? false) && isset($myUpcomingExams) && $myUpcomingExams->isNotEmpty())
    <div class="card" style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 60%, #4338ca 100%); color: white; border-radius: 20px; padding: 22px 24px; margin-bottom: 25px; box-shadow: 0 10px 25px -5px rgba(49, 46, 129, 0.25); border: 1.5px solid #6366f1; position: relative; overflow: hidden;">
        <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 18px; flex-wrap: wrap;">
            <div style="display: flex; gap: 16px; align-items: flex-start;">
                <div style="width: 50px; height: 50px; border-radius: 14px; background: #6366f1; color: white; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; flex-shrink: 0; box-shadow: 0 8px 16px -4px rgba(99, 102, 241, 0.4);">
                    <i class="fas fa-bell"></i>
                </div>
                <div>
                    <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 4px;">
                        <h3 style="font-size: 1.2rem; font-weight: 800; color: #f8fafc; margin: 0;">
                            Pengingat Dewan Munaqisy: {{ $myUpcomingExams->count() }} Santri / Siswa Terjadwal Ujian
                        </h3>
                        <span style="background: #e0e7ff; color: #3730a3; font-size: 0.74rem; font-weight: 800; padding: 3px 10px; border-radius: 20px;">
                            Tugas Penguji
                        </span>
                    </div>
                    <p style="color: #c7d2fe; font-size: 0.88rem; margin: 0; font-weight: 500;">
                        Antum memiliki penugasan dewan penguji munaqosah untuk mengevaluasi kelayakan kenaikan jilid / juz siswa berikut.
                    </p>
                </div>
            </div>
            <div>
                <a href="{{ route('munaqosah.index', ['examiner' => 'me']) }}" class="btn-action-header" style="background: #4f46e5; color: white; padding: 10px 20px; font-weight: 700; border-radius: 12px; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; box-shadow: 0 4px 12px rgba(0,0,0,0.2);">
                    <i class="fas fa-edit"></i> Buka Lembar Ujian Munaqisy
                </a>
            </div>
        </div>

        {{-- Grid Siswa Terjadwal Ujian --}}
        <div style="margin-top: 16px; display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 12px;">
            @foreach($myUpcomingExams->take(6) as $exam)
                <div style="background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(8px); border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 14px; padding: 12px 16px; display: flex; justify-content: space-between; align-items: center; gap: 10px;">
                    <div>
                        <div style="font-weight: 800; color: #ffffff; font-size: 0.92rem;">
                            {{ $exam->student->name ?? 'Siswa' }}
                        </div>
                        <div style="font-size: 0.78rem; color: #c7d2fe; margin-top: 2px;">
                            Kelas {{ $exam->student->class ?? '-' }} • <strong>{{ $exam->current_level }}</strong> &rarr; <span style="color: #86efac; font-weight: 700;">{{ $exam->target_level }}</span>
                        </div>
                        <div style="font-size: 0.74rem; color: #a5b4fc; margin-top: 3px;">
                            <i class="far fa-clock"></i> {{ $exam->exam_time ?? ($exam->exam_date ? \Carbon\Carbon::parse($exam->exam_date)->locale('id')->isoFormat('D MMM Y') : 'Waktu Belum Diisi') }}
                        </div>
                    </div>
                    <a href="{{ route('munaqosah.score', $exam->id) }}" 
                       style="background: #10b981; color: white; padding: 6px 12px; border-radius: 8px; font-size: 0.76rem; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 4px; flex-shrink: 0; box-shadow: 0 2px 6px rgba(16, 185, 129, 0.4);">
                        <i class="fas fa-edit"></i> Uji
                    </a>
                </div>
            @endforeach
        </div>
        @if($myUpcomingExams->count() > 6)
            <div style="margin-top: 12px; text-align: right;">
                <a href="{{ route('munaqosah.index', ['examiner' => 'me']) }}" style="color: #c7d2fe; font-size: 0.8rem; font-weight: 700; text-decoration: underline;">
                    Lihat {{ $myUpcomingExams->count() - 6 }} siswa lainnya &rarr;
                </a>
            </div>
        @endif
    </div>
@endif

{{-- RUANG DEWAN MUNAQISY (JIKA BELUM ADA JADWAL SANTRI) --}}
@if(($isOnlyExaminer ?? false) && (!isset($myUpcomingExams) || $myUpcomingExams->isEmpty()))
    <div class="card" style="background: white; border-radius: 20px; border: 1.5px dashed #cbd5e1; padding: 48px 24px; text-align: center; margin-bottom: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.02);">
        <div style="width: 72px; height: 72px; border-radius: 20px; background: #e0e7ff; color: #4338ca; display: flex; align-items: center; justify-content: center; font-size: 2rem; margin: 0 auto 18px; box-shadow: 0 8px 16px -4px rgba(99, 102, 241, 0.25);">
            <i class="fas fa-user-check"></i>
        </div>
        <h3 style="font-size: 1.35rem; font-weight: 800; color: #1e293b; margin: 0 0 8px 0; letter-spacing: -0.3px;">
            Ruang Dewan Munaqisy
        </h3>
        <p style="color: #64748b; font-size: 0.95rem; max-width: 540px; margin: 0 auto 24px; line-height: 1.6;">
            Saat ini belum ada antrean santri / siswa yang dijadwalkan untuk diuji oleh antum. Antrean santri dan jadwal ujian akan muncul otomatis di halaman ini setelah dialokasikan oleh tim kurikulum / koordinator.
        </p>
        <div>
            <a href="{{ route('munaqosah.index') }}" class="btn-action-header" style="background: #4f46e5; color: white; padding: 11px 24px; font-weight: 700; border-radius: 12px; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);">
                <i class="fas fa-list-alt"></i> Buka Rekapitulasi Munaqosah
            </a>
        </div>
    </div>
@endif

{{-- PEMBERITAHUAN SISWA LULUS MUNAQOSAH (MENUNGGU PINDAH KELOMPOK / JENJANG) --}}
@if(!($isOnlyExaminer ?? false) && isset($pendingMunaqosahPromotions) && $pendingMunaqosahPromotions->isNotEmpty())
    @php
        $canPromote = in_array(Auth::user()->role, ['admin', 'headmaster', 'curriculum']);
    @endphp
    <div class="card" style="background: linear-gradient(135deg, #f0fdf4 0%, #ecfdf5 50%, #e0f2fe 100%); border: 1.5px solid #10b981; border-radius: 20px; padding: 22px 24px; margin-bottom: 25px; box-shadow: 0 10px 25px -5px rgba(16, 185, 129, 0.15); position: relative; overflow: hidden;">
        <div style="display: flex; align-items: flex-start; justify-content: space-between; gap: 18px; flex-wrap: wrap;">
            <div style="display: flex; gap: 16px; align-items: flex-start;">
                <div style="width: 50px; height: 50px; border-radius: 14px; background: #10b981; color: white; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; flex-shrink: 0; box-shadow: 0 8px 16px -4px rgba(16, 185, 129, 0.4);">
                    <i class="fas fa-award"></i>
                </div>
                <div>
                    <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap; margin-bottom: 4px;">
                        <h3 style="font-size: 1.15rem; font-weight: 800; color: #064e3b; margin: 0;">
                            Pemberitahuan Munaqosah: {{ $pendingMunaqosahPromotions->count() }} Siswa Lulus & Siap Pindah Jenjang!
                        </h3>
                        <span style="background: #10b981; color: white; font-size: 0.74rem; font-weight: 800; padding: 3px 10px; border-radius: 20px;">
                            Perlu Tindak Lanjut
                        </span>
                    </div>
                    <p style="color: #047857; font-size: 0.88rem; margin: 0; font-weight: 500;">
                        Siswa di bawah ini telah menyelesaikan ujian dan dinyatakan <strong>LULUS MUNAQOSAH</strong> oleh dewan penguji. Silakan alokasikan ke kelompok jenjang lanjutan sesuai arahan kurikulum.
                    </p>
                </div>
            </div>
            <div>
                <a href="{{ route('munaqosah.index', ['status' => 'passed']) }}" class="btn-action-header" style="background: #047857; padding: 9px 18px; font-weight: 700; border-radius: 12px;">
                    <i class="fas fa-award"></i> Buka Halaman Munaqisy
                </a>
            </div>
        </div>

        {{-- Grid Kartu Siswa Siap Pindah --}}
        <div style="margin-top: 16px; display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 12px;">
            @foreach($pendingMunaqosahPromotions as $promo)
                <div style="background: white; border: 1px solid #a7f3d0; border-radius: 14px; padding: 14px 16px; box-shadow: 0 4px 12px rgba(6, 95, 70, 0.05); display: flex; flex-direction: column; justify-content: space-between; gap: 10px;">
                    <div>
                        <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 6px;">
                            <strong style="font-size: 0.95rem; color: #0f172a;">{{ $promo->student->name ?? 'Siswa' }}</strong>
                            <span style="background: #e0f2fe; color: #0284c7; font-size: 0.74rem; font-weight: 700; padding: 2px 8px; border-radius: 8px;">
                                Kelas {{ $promo->student->class ?? '-' }}
                            </span>
                        </div>
                        <div style="font-size: 0.82rem; color: #475569; display: flex; align-items: center; gap: 6px; margin-bottom: 4px;">
                            <span style="background: {{ $promo->type === 'tilawati' ? '#fef3c7' : '#ecfdf5' }}; color: {{ $promo->type === 'tilawati' ? '#92400e' : '#065f46' }}; padding: 2px 7px; border-radius: 6px; font-weight: 700; text-transform: uppercase; font-size: 0.7rem;">
                                {{ $promo->type }}
                            </span>
                            <span style="font-weight: 700; color: #0f172a;">{{ $promo->current_level }}</span>
                            <i class="fas fa-arrow-right" style="font-size: 0.75rem; color: #10b981;"></i>
                            <span style="font-weight: 800; color: #059669; background: #d1fae5; padding: 2px 7px; border-radius: 6px;">{{ $promo->target_level }}</span>
                        </div>
                        <div style="font-size: 0.76rem; color: #64748b;">
                            Penguji: <strong>{{ $promo->examinerUser->name ?? ($promo->examiner->user->name ?? '-') }}</strong> • Nilai: <strong style="color: #047857;">{{ $promo->final_score ?? '-' }} ({{ $promo->predicate ?? '-' }})</strong>
                        </div>
                    </div>

                    @if($canPromote)
                        <div style="display: flex; gap: 8px; align-items: center; justify-content: flex-end; border-top: 1px dashed #e2e8f0; padding-top: 8px;">
                            <button type="button" onclick="openDashboardPromoteModal({{ $promo->id }}, '{{ addslashes($promo->student->name ?? '') }}', '{{ $promo->type }}', '{{ addslashes($promo->target_level) }}')" 
                                    style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border: none; padding: 6px 14px; border-radius: 8px; font-size: 0.8rem; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 4px 10px rgba(16, 185, 129, 0.25);">
                                <i class="fas fa-user-check"></i> Pindahkan Kelompok
                            </button>
                        </div>
                    @else
                        <div style="font-size: 0.75rem; color: #047857; font-weight: 600; text-align: right;">
                            <i class="fas fa-clock"></i> Menunggu pemindahan oleh Admin/Kurikulum
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
@endif

@if(Auth::user()->role === 'teacher' && ($teacherRoleCount ?? 0) > 1)
<!-- Duty Switcher Bar (Untuk Guru dengan Multi-Peran) -->
<div class="duty-switcher-container" style="background: #ffffff; border-radius: 18px; padding: 14px 20px; border: 1px solid #e2e8f0; box-shadow: 0 4px 15px rgba(0,0,0,0.03); margin-bottom: 22px; display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
    <div class="duty-switcher-header" style="display: flex; align-items: center; gap: 12px;">
        <div style="width: 38px; height: 38px; border-radius: 11px; background: #eff6ff; color: #3b82f6; display: flex; align-items: center; justify-content: center; font-size: 1.1rem; flex-shrink: 0; box-shadow: 0 2px 6px rgba(59, 130, 246, 0.15);">
            <i class="fas fa-layer-group"></i>
        </div>
        <div>
            <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                <strong style="color: #0f172a; font-size: 0.95rem;">Fokus Penugasan Anda</strong>
                <span style="background: #dbeafe; color: #1e40af; font-size: 0.72rem; font-weight: 800; padding: 2px 8px; border-radius: 12px;">{{ $teacherRoleCount }} Peran Aktif</span>
            </div>
            <span class="duty-subtext" style="color: #64748b; font-size: 0.78rem;">Saring tampilan data dasbor sesuai tugas yang ingin Anda kerjakan:</span>
        </div>
    </div>
    <div class="duty-switcher-buttons" style="display: flex; gap: 8px; flex-wrap: wrap;" id="duty-filter-buttons">
        <button type="button" class="duty-switcher-btn active" onclick="filterDutyDashboard('all', this)" style="padding: 7px 15px; border-radius: 10px; border: 1px solid #3b82f6; background: #3b82f6; color: white; font-size: 0.82rem; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.2s;">
            <i class="fas fa-th-large"></i> Semua Tugas
        </button>
        @if($isHomeroomTeacher)
            <button type="button" class="duty-switcher-btn" onclick="filterDutyDashboard('homeroom', this)" style="padding: 7px 15px; border-radius: 10px; border: 1px solid #e2e8f0; background: #f8fafc; color: #475569; font-size: 0.82rem; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.2s;">
                <i class="fas fa-school" style="color: #4f46e5;"></i> Wali Kelas {{ $homeroomClass }}
            </button>
        @endif
        @if(Auth::user()->eskul)
            <button type="button" class="duty-switcher-btn" onclick="filterDutyDashboard('eskul', this)" style="padding: 7px 15px; border-radius: 10px; border: 1px solid #e2e8f0; background: #f8fafc; color: #475569; font-size: 0.82rem; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.2s;">
                <i class="fas fa-running" style="color: #10b981;"></i> Eskul ({{ Auth::user()->eskul->name }})
            </button>
        @endif
        @if((isset($myTilawatiGroups) && $myTilawatiGroups->isNotEmpty()) || (isset($myTahfidzGroups) && $myTahfidzGroups->isNotEmpty()))
            <button type="button" class="duty-switcher-btn" onclick="filterDutyDashboard('quran', this)" style="padding: 7px 15px; border-radius: 10px; border: 1px solid #e2e8f0; background: #f8fafc; color: #475569; font-size: 0.82rem; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.2s;">
                <i class="fas fa-quran" style="color: #059669;"></i> Pembinaan Qur'an
            </button>
        @endif
        @if(isset($mySubjectsCount) && $mySubjectsCount > 0)
            <button type="button" class="duty-switcher-btn" onclick="filterDutyDashboard('mapel', this)" style="padding: 7px 15px; border-radius: 10px; border: 1px solid #e2e8f0; background: #f8fafc; color: #475569; font-size: 0.82rem; font-weight: 700; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; transition: all 0.2s;">
                <i class="fas fa-graduation-cap" style="color: #7c3aed;"></i> Guru Mapel ({{ $mySubjectsCount }})
            </button>
        @endif
    </div>
</div>
@endif

<!-- Stats Grid (Dinamis Sesuai Peran) -->
@if(!($isOnlyExaminer ?? false))
<div class="stats-grid-container" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 1.5rem; margin-bottom: 30px;">
    @if(Auth::user()->role === 'admin')
        <!-- Admin Stats: Global -->
        <!-- Students -->
        <div class="card" style="background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%); color: white; border: none; min-height: 140px; padding: 1.5rem; position: relative; overflow: hidden; margin-bottom: 0; box-shadow: 0 10px 25px -4px rgba(79, 70, 229, 0.4);">
            <div style="display: flex; justify-content: space-between; align-items: start; position: relative; z-index: 2;">
                <div>
                    <h3 style="font-size: 2.2rem; font-weight: 800; margin-bottom: 2px;">{{ $studentCount }}</h3>
                    <p style="opacity: 0.9; font-size: 0.9rem; font-weight: 600;">Total Siswa</p>
                </div>
                <div style="background: rgba(255,255,255,0.22); width: 44px; height: 44px; justify-content: center; align-items: center; display: flex; border-radius: 12px; backdrop-filter: blur(4px);">
                     <i class="fas fa-users" style="font-size: 1.25rem;"></i>
                </div>
            </div>
            <div style="position: absolute; bottom: 10px; left: 0; width: 100%; z-index: 1;">
                <svg viewBox="0 0 100 20" preserveAspectRatio="none" style="width:100%; height:40px; filter: drop-shadow(0 4px 2px rgba(0,0,0,0.15));">
                    <path d="M0,15 C15,15 20,5 35,10 C50,15 65,5 80,10 C90,12 95,5 100,8" stroke="rgba(255,255,255,0.8)" stroke-width="2" stroke-linecap="round" fill="none"/>
                </svg>
            </div>
        </div>

        <!-- Eskuls -->
        <div class="card" style="background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%); color: white; border: none; min-height: 140px; padding: 1.5rem; position: relative; overflow: hidden; margin-bottom: 0; box-shadow: 0 10px 25px -4px rgba(245, 158, 11, 0.4);">
            <div style="display: flex; justify-content: space-between; align-items: start; position: relative; z-index: 2;">
                <div>
                    <h3 style="font-size: 2.2rem; font-weight: 800; margin-bottom: 2px;">{{ $eskulCount }}</h3>
                    <p style="opacity: 0.9; font-size: 0.9rem; font-weight: 600;">Ekstrakurikuler</p>
                </div>
                 <div style="background: rgba(255,255,255,0.22); width: 44px; height: 44px; justify-content: center; align-items: center; display: flex; border-radius: 12px; backdrop-filter: blur(4px);">
                     <i class="fas fa-basketball-ball" style="font-size: 1.25rem;"></i>
                </div>
            </div>
            <div style="position: absolute; bottom: 10px; left: 0; width: 100%; z-index: 1;">
                <svg viewBox="0 0 100 20" preserveAspectRatio="none" style="width:100%; height:40px; filter: drop-shadow(0 4px 2px rgba(0,0,0,0.15));">
                    <path d="M0,10 C15,0 20,20 35,15 C50,10 65,20 80,5 C90,0 95,15 100,10" stroke="rgba(255,255,255,0.8)" stroke-width="2" stroke-linecap="round" fill="none"/>
                </svg>
            </div>
        </div>

        <!-- Teachers -->
        <div class="card" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border: none; min-height: 140px; padding: 1.5rem; position: relative; overflow: hidden; margin-bottom: 0; box-shadow: 0 10px 25px -4px rgba(16, 185, 129, 0.4);">
            <div style="display: flex; justify-content: space-between; align-items: start; position: relative; z-index: 2;">
                <div>
                    <h3 style="font-size: 2.2rem; font-weight: 800; margin-bottom: 2px;">{{ $teacherCount }}</h3>
                    <p style="opacity: 0.9; font-size: 0.9rem; font-weight: 600;">Guru Pembina</p>
                </div>
                 <div style="background: rgba(255,255,255,0.22); width: 44px; height: 44px; justify-content: center; align-items: center; display: flex; border-radius: 12px; backdrop-filter: blur(4px);">
                     <i class="fas fa-chalkboard-teacher" style="font-size: 1.25rem;"></i>
                </div>
            </div>
            <div style="position: absolute; bottom: 10px; left: 0; width: 100%; z-index: 1;">
                <svg viewBox="0 0 100 20" preserveAspectRatio="none" style="width:100%; height:40px; filter: drop-shadow(0 4px 2px rgba(0,0,0,0.15));">
                    <path d="M0,5 C15,20 20,5 35,5 C50,5 65,15 80,10 C90,5 95,15 100,5" stroke="rgba(255,255,255,0.8)" stroke-width="2" stroke-linecap="round" fill="none"/>
                </svg>
            </div>
        </div>

        <!-- Monitor Guru -->
        <div class="card" style="background: linear-gradient(135deg, #f43f5e 0%, #e11d48 100%); color: white; border: none; min-height: 140px; padding: 1.5rem; position: relative; overflow: hidden; margin-bottom: 0; box-shadow: 0 10px 25px -4px rgba(244, 63, 94, 0.4);">
            <div style="display: flex; justify-content: space-between; align-items: start; position: relative; z-index: 2;">
                <div>
                    <h3 style="font-size: 2.2rem; font-weight: 800; margin-bottom: 2px;">
                        {{ $teacherAttendancePresent ?? 0 }} <span style="font-size: 1rem; opacity: 0.7;">/ {{ $registeredTeacherAccounts ?? 0 }}</span>
                    </h3>
                    <p style="opacity: 0.9; font-size: 0.9rem; font-weight: 600; margin-bottom: 5px;">Hadir Hari Ini</p>
                    <a href="{{ route('teacher-attendance.index') }}" style="color: white; font-size: 0.78rem; font-weight: 600; text-decoration: none; border-bottom: 1px dotted white; position: relative; z-index: 10;">Detail <i class="fas fa-arrow-right"></i></a>
                </div>
                 <div style="background: rgba(255,255,255,0.22); width: 44px; height: 44px; justify-content: center; align-items: center; display: flex; border-radius: 12px; backdrop-filter: blur(4px);">
                     <i class="fas fa-user-clock" style="font-size: 1.25rem;"></i>
                </div>
            </div>
            <div style="position: absolute; bottom: 10px; left: 0; width: 100%; z-index: 1;">
                <svg viewBox="0 0 100 20" preserveAspectRatio="none" style="width:100%; height:40px; filter: drop-shadow(0 4px 2px rgba(0,0,0,0.15));">
                    <path d="M0,20 C15,0 20,10 35,5 C50,0 65,15 80,10 C90,5 95,0 100,10" stroke="rgba(255,255,255,0.8)" stroke-width="2" stroke-linecap="round" fill="none"/>
                </svg>
            </div>
        </div>
    @elseif(Auth::user()->role === 'curriculum')
        <!-- Curriculum Stats -->
        <!-- Total Siswa -->
        <div class="card" style="background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); color: white; border: none; min-height: 140px; padding: 1.5rem; position: relative; overflow: hidden; margin-bottom: 0; box-shadow: 0 10px 25px -4px rgba(2, 132, 199, 0.4);">
            <div style="display: flex; justify-content: space-between; align-items: start; position: relative; z-index: 2;">
                <div>
                    <h3 style="font-size: 2.2rem; font-weight: 800; margin-bottom: 2px;">{{ $studentCount }}</h3>
                    <p style="opacity: 0.9; font-size: 0.9rem; font-weight: 600; margin-bottom: 5px;">Siswa Terdaftar</p>
                    <a href="{{ route('academic-reports.index') }}" style="color: white; font-size: 0.78rem; font-weight: 600; text-decoration: none; border-bottom: 1px dotted white; position: relative; z-index: 10;">Rapor Akademik <i class="fas fa-arrow-right"></i></a>
                </div>
                <div style="background: rgba(255,255,255,0.22); width: 44px; height: 44px; justify-content: center; align-items: center; display: flex; border-radius: 12px; backdrop-filter: blur(4px);">
                     <i class="fas fa-user-graduate" style="font-size: 1.25rem;"></i>
                </div>
            </div>
            <div style="position: absolute; bottom: 10px; left: 0; width: 100%; z-index: 1;">
                <svg viewBox="0 0 100 20" preserveAspectRatio="none" style="width:100%; height:40px; filter: drop-shadow(0 4px 2px rgba(0,0,0,0.15));">
                    <path d="M0,15 C15,15 20,5 35,10 C50,15 65,5 80,10 C90,12 95,5 100,8" stroke="rgba(255,255,255,0.8)" stroke-width="2" stroke-linecap="round" fill="none"/>
                </svg>
            </div>
        </div>

        <!-- Kelompok Qur'an -->
        @php
            $totalQuranGroups = \App\Models\MentoringGroup::count();
        @endphp
        <div class="card" style="background: linear-gradient(135deg, #059669 0%, #047857 100%); color: white; border: none; min-height: 140px; padding: 1.5rem; position: relative; overflow: hidden; margin-bottom: 0; box-shadow: 0 10px 25px -4px rgba(5, 150, 105, 0.4);">
            <div style="display: flex; justify-content: space-between; align-items: start; position: relative; z-index: 2;">
                <div>
                    <h3 style="font-size: 2.2rem; font-weight: 800; margin-bottom: 2px;">{{ $totalQuranGroups }}</h3>
                    <p style="opacity: 0.9; font-size: 0.9rem; font-weight: 600; margin-bottom: 5px;">Kelompok Qur'an</p>
                    <a href="{{ route('mentoring.management') }}" style="color: white; font-size: 0.78rem; font-weight: 600; text-decoration: none; border-bottom: 1px dotted white; position: relative; z-index: 10;">Halaqah Qur'an <i class="fas fa-arrow-right"></i></a>
                </div>
                 <div style="background: rgba(255,255,255,0.22); width: 44px; height: 44px; justify-content: center; align-items: center; display: flex; border-radius: 12px; backdrop-filter: blur(4px);">
                     <i class="fas fa-quran" style="font-size: 1.25rem;"></i>
                </div>
            </div>
            <div style="position: absolute; bottom: 10px; left: 0; width: 100%; z-index: 1;">
                <svg viewBox="0 0 100 20" preserveAspectRatio="none" style="width:100%; height:40px; filter: drop-shadow(0 4px 2px rgba(0,0,0,0.15));">
                    <path d="M0,10 C15,0 20,20 35,15 C50,10 65,20 80,5 C90,0 95,15 100,10" stroke="rgba(255,255,255,0.8)" stroke-width="2" stroke-linecap="round" fill="none"/>
                </svg>
            </div>
        </div>

        <!-- Mata Pelajaran -->
        @php
            $totalSubjects = \App\Models\Subject::count();
        @endphp
        <div class="card" style="background: linear-gradient(135deg, #8b5cf6 0%, #7c3aed 100%); color: white; border: none; min-height: 140px; padding: 1.5rem; position: relative; overflow: hidden; margin-bottom: 0; box-shadow: 0 10px 25px -4px rgba(139, 92, 246, 0.4);">
            <div style="display: flex; justify-content: space-between; align-items: start; position: relative; z-index: 2;">
                <div>
                    <h3 style="font-size: 2.2rem; font-weight: 800; margin-bottom: 2px;">{{ $totalSubjects }}</h3>
                    <p style="opacity: 0.9; font-size: 0.9rem; font-weight: 600; margin-bottom: 5px;">Mata Pelajaran</p>
                    <a href="{{ route('subjects.index') }}" style="color: white; font-size: 0.78rem; font-weight: 600; text-decoration: none; border-bottom: 1px dotted white; position: relative; z-index: 10;">Kurikulum Merdeka <i class="fas fa-arrow-right"></i></a>
                </div>
                 <div style="background: rgba(255,255,255,0.22); width: 44px; height: 44px; justify-content: center; align-items: center; display: flex; border-radius: 12px; backdrop-filter: blur(4px);">
                     <i class="fas fa-book-open" style="font-size: 1.25rem;"></i>
                </div>
            </div>
            <div style="position: absolute; bottom: 10px; left: 0; width: 100%; z-index: 1;">
                <svg viewBox="0 0 100 20" preserveAspectRatio="none" style="width:100%; height:40px; filter: drop-shadow(0 4px 2px rgba(0,0,0,0.15));">
                    <path d="M0,5 C15,20 20,5 35,5 C50,5 65,15 80,10 C90,5 95,15 100,5" stroke="rgba(255,255,255,0.8)" stroke-width="2" stroke-linecap="round" fill="none"/>
                </svg>
            </div>
        </div>

        <!-- Progres Rapor Akademik (Kurikulum Merdeka) -->
        @php
            $activeYearId = $activeYear ? $activeYear->id : null;
            $academicScoresCount = \App\Models\AcademicScore::where('academic_year_id', $activeYearId)->count();
        @endphp
        <div class="card" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; border: none; min-height: 140px; padding: 1.5rem; position: relative; overflow: hidden; margin-bottom: 0; box-shadow: 0 10px 25px -4px rgba(245, 158, 11, 0.4);">
            <div style="display: flex; justify-content: space-between; align-items: start; position: relative; z-index: 2;">
                <div>
                    <h3 style="font-size: 2.2rem; font-weight: 800; margin-bottom: 2px;">
                        {{ $academicScoresCount }}
                    </h3>
                    <p style="opacity: 0.9; font-size: 0.9rem; font-weight: 600; margin-bottom: 5px;">Nilai Rapor Terinput</p>
                    <a href="{{ route('academic-reports.index') }}" style="color: white; font-size: 0.78rem; font-weight: 600; text-decoration: none; border-bottom: 1px dotted white; position: relative; z-index: 10;">Raport STS / SAS <i class="fas fa-arrow-right"></i></a>
                </div>
                 <div style="background: rgba(255,255,255,0.22); width: 44px; height: 44px; justify-content: center; align-items: center; display: flex; border-radius: 12px; backdrop-filter: blur(4px);">
                     <i class="fas fa-clipboard-check" style="font-size: 1.25rem;"></i>
                </div>
            </div>
            <div style="position: absolute; bottom: 10px; left: 0; width: 100%; z-index: 1;">
                <svg viewBox="0 0 100 20" preserveAspectRatio="none" style="width:100%; height:40px; filter: drop-shadow(0 4px 2px rgba(0,0,0,0.15));">
                    <path d="M0,20 C15,0 20,10 35,5 C50,0 65,15 80,10 C90,5 95,0 100,10" stroke="rgba(255,255,255,0.8)" stroke-width="2" stroke-linecap="round" fill="none"/>
                </svg>
            </div>
        </div>
    @else
        <!-- Teacher/Wali Kelas/Pembina/Qur'an/Mapel Stats -->
        @if($isHomeroomTeacher)
            <!-- Wali Kelas: Total Murid Binaan -->
            <div class="card teacher-stat-card" data-duty="homeroom" style="background: linear-gradient(135deg, #4f46e5 0%, #6366f1 100%); color: white; border: none; min-height: 140px; padding: 1.5rem; position: relative; overflow: hidden; margin-bottom: 0; box-shadow: 0 10px 25px -4px rgba(79, 70, 229, 0.4);">
                <div style="display: flex; justify-content: space-between; align-items: start; position: relative; z-index: 2;">
                    <div>
                        <h3 style="font-size: 2.2rem; font-weight: 800; margin-bottom: 2px;">{{ $homeroomStudentCount }}</h3>
                        <p style="opacity: 0.9; font-size: 0.9rem; font-weight: 600;">Siswa Kelas {{ $homeroomClass }}</p>
                    </div>
                    <div style="background: rgba(255,255,255,0.22); width: 44px; height: 44px; justify-content: center; align-items: center; display: flex; border-radius: 12px; backdrop-filter: blur(4px);">
                         <i class="fas fa-school" style="font-size: 1.25rem;"></i>
                    </div>
                </div>
                <div style="position: absolute; bottom: 10px; left: 0; width: 100%; z-index: 1;">
                    <svg viewBox="0 0 100 20" preserveAspectRatio="none" style="width:100%; height:40px; filter: drop-shadow(0 4px 2px rgba(0,0,0,0.15));">
                        <path d="M0,15 C15,15 20,5 35,10 C50,15 65,5 80,10 C90,12 95,5 100,8" stroke="rgba(255,255,255,0.8)" stroke-width="2" stroke-linecap="round" fill="none"/>
                    </svg>
                </div>
            </div>

            <!-- Wali Kelas: Terdaftar Eskul -->
            <div class="card teacher-stat-card" data-duty="homeroom" style="background: linear-gradient(135deg, #f59e0b 0%, #fbbf24 100%); color: white; border: none; min-height: 140px; padding: 1.5rem; position: relative; overflow: hidden; margin-bottom: 0; box-shadow: 0 10px 25px -4px rgba(245, 158, 11, 0.4);">
                <div style="display: flex; justify-content: space-between; align-items: start; position: relative; z-index: 2;">
                    <div>
                        <h3 style="font-size: 2.2rem; font-weight: 800; margin-bottom: 2px;">
                            {{ $homeroomRegisteredCount }} <span style="font-size: 1.1rem; opacity: 0.85;">/ {{ $homeroomStudentCount }}</span>
                        </h3>
                        <p style="opacity: 0.9; font-size: 0.9rem; font-weight: 600; margin-bottom: 6px;">Sudah Memilih Eskul</p>
                        <span style="background: rgba(255,255,255,0.25); font-size: 0.75rem; font-weight: 700; padding: 3px 10px; border-radius: 20px;">
                            {{ $homeroomUnregisteredCount }} Belum Daftar
                        </span>
                    </div>
                    <div style="background: rgba(255,255,255,0.22); width: 44px; height: 44px; justify-content: center; align-items: center; display: flex; border-radius: 12px; backdrop-filter: blur(4px);">
                         <i class="fas fa-clipboard-check" style="font-size: 1.25rem;"></i>
                    </div>
                </div>
                <div style="position: absolute; bottom: 10px; left: 0; width: 100%; z-index: 1;">
                    <svg viewBox="0 0 100 20" preserveAspectRatio="none" style="width:100%; height:40px; filter: drop-shadow(0 4px 2px rgba(0,0,0,0.15));">
                        <path d="M0,10 C15,0 20,20 35,15 C50,10 65,20 80,5 C90,0 95,15 100,10" stroke="rgba(255,255,255,0.8)" stroke-width="2" stroke-linecap="round" fill="none"/>
                    </svg>
                </div>
            </div>

            <!-- Wali Kelas: Munaqosah Tuntas & Antrean -->
            <div class="card teacher-stat-card" data-duty="homeroom" style="background: linear-gradient(135deg, #059669 0%, #047857 100%); color: white; border: none; min-height: 140px; padding: 1.5rem; position: relative; overflow: hidden; margin-bottom: 0; box-shadow: 0 10px 25px -4px rgba(5, 150, 105, 0.4);">
                <div style="display: flex; justify-content: space-between; align-items: start; position: relative; z-index: 2;">
                    <div>
                        <h3 style="font-size: 2.2rem; font-weight: 800; margin-bottom: 2px;">
                            {{ $homeroomMunaqosahStats['passed'] ?? 0 }} <span style="font-size: 1rem; opacity: 0.85;">/ {{ ($homeroomMunaqosahStats['total_tested'] ?? 0) }} Diuji</span>
                        </h3>
                        <p style="opacity: 0.9; font-size: 0.9rem; font-weight: 600; margin-bottom: 6px;">Siswa Lulus Munaqosah</p>
                        <span style="background: rgba(255,255,255,0.25); font-size: 0.75rem; font-weight: 700; padding: 3px 10px; border-radius: 20px;">
                            {{ $homeroomMunaqosahStats['waiting'] ?? 0 }} Menunggu Ujian
                        </span>
                    </div>
                    <div style="background: rgba(255,255,255,0.22); width: 44px; height: 44px; justify-content: center; align-items: center; display: flex; border-radius: 12px; backdrop-filter: blur(4px);">
                         <i class="fas fa-award" style="font-size: 1.25rem;"></i>
                    </div>
                </div>
                <div style="position: absolute; bottom: 10px; left: 0; width: 100%; z-index: 1;">
                    <svg viewBox="0 0 100 20" preserveAspectRatio="none" style="width:100%; height:40px; filter: drop-shadow(0 4px 2px rgba(0,0,0,0.15));">
                        <path d="M0,5 C15,20 20,5 35,5 C50,5 65,15 80,10 C90,5 95,15 100,5" stroke="rgba(255,255,255,0.8)" stroke-width="2" stroke-linecap="round" fill="none"/>
                    </svg>
                </div>
            </div>
        @endif

        @if(Auth::user()->eskul_id)
            <!-- Pembina: Jumlah Anggota Eskul (Scoped to Pembina Eskul) -->
            <div class="card teacher-stat-card" data-duty="eskul" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; border: none; min-height: 140px; padding: 1.5rem; position: relative; overflow: hidden; margin-bottom: 0; box-shadow: 0 10px 25px -4px rgba(16, 185, 129, 0.4);">
                <div style="display: flex; justify-content: space-between; align-items: start; position: relative; z-index: 2;">
                    <div>
                        <h3 style="font-size: 2.2rem; font-weight: 800; margin-bottom: 2px;">{{ $studentCount }}</h3>
                        <p style="opacity: 0.9; font-size: 0.9rem; font-weight: 600;">Siswa Terdaftar ({{ Auth::user()->eskul->name }})</p>
                    </div>
                    <div class="stat-icon-wrapper" style="background: rgba(255,255,255,0.22); width: 44px; height: 44px; justify-content: center; align-items: center; display: flex; border-radius: 12px; backdrop-filter: blur(4px);">
                         <i class="fas fa-running" style="font-size: 1.25rem;"></i>
                    </div>
                </div>
                <div style="position: absolute; bottom: 10px; left: 0; width: 100%; z-index: 1;">
                    <svg viewBox="0 0 100 20" preserveAspectRatio="none" style="width:100%; height:40px; filter: drop-shadow(0 4px 2px rgba(0,0,0,0.15));">
                        <path d="M0,5 C15,20 20,5 35,5 C50,5 65,15 80,10 C90,5 95,15 100,5" stroke="rgba(255,255,255,0.8)" stroke-width="2" stroke-linecap="round" fill="none"/>
                    </svg>
                </div>
            </div>

            <!-- Pembina: Jadwal Latihan -->
            <div class="card teacher-stat-card card-schedule" data-duty="eskul" style="background: linear-gradient(135deg, #f43f5e 0%, #e11d48 100%); color: white; border: none; min-height: 140px; padding: 1.5rem; position: relative; overflow: hidden; margin-bottom: 0; box-shadow: 0 10px 25px -4px rgba(244, 63, 94, 0.4);">
                <div style="display: flex; justify-content: space-between; align-items: start; position: relative; z-index: 2;">
                    <div>
                        <h3 style="font-size: 1.3rem; font-weight: 800; margin-top: 5px; margin-bottom: 5px; word-break: break-word; line-height: 1.3;">
                            {{ Auth::user()->eskul->schedule ?? 'Belum diatur' }}
                        </h3>
                        <p style="opacity: 0.9; font-size: 0.9rem; font-weight: 600;">Jadwal Eskul Binaan</p>
                    </div>
                    <div class="stat-icon-wrapper" style="background: rgba(255,255,255,0.22); width: 44px; height: 44px; justify-content: center; align-items: center; display: flex; border-radius: 12px; backdrop-filter: blur(4px);">
                         <i class="far fa-calendar-alt" style="font-size: 1.25rem;"></i>
                    </div>
                </div>
                <div style="position: absolute; bottom: 10px; left: 0; width: 100%; z-index: 1;">
                    <svg viewBox="0 0 100 20" preserveAspectRatio="none" style="width:100%; height:40px; filter: drop-shadow(0 4px 2px rgba(0,0,0,0.15));">
                        <path d="M0,20 C15,0 20,10 35,5 C50,0 65,15 80,10 C90,5 95,0 100,10" stroke="rgba(255,255,255,0.8)" stroke-width="2" stroke-linecap="round" fill="none"/>
                    </svg>
                </div>
            </div>
        @endif

        @if((isset($myTilawatiGroups) && $myTilawatiGroups->isNotEmpty()) || (isset($myTahfidzGroups) && $myTahfidzGroups->isNotEmpty()))
            <!-- Pembimbing Qur'an: Total Siswa Binaan -->
            <div class="card teacher-stat-card" data-duty="quran" style="background: linear-gradient(135deg, #059669 0%, #047857 100%); color: white; border: none; min-height: 140px; padding: 1.5rem; position: relative; overflow: hidden; margin-bottom: 0; box-shadow: 0 10px 25px -4px rgba(5, 150, 105, 0.4);">
                <div style="display: flex; justify-content: space-between; align-items: start; position: relative; z-index: 2;">
                    <div>
                        <h3 style="font-size: 2.2rem; font-weight: 800; margin-bottom: 2px;">{{ $myMentoringStudentCount ?? 0 }}</h3>
                        <p style="opacity: 0.9; font-size: 0.9rem; font-weight: 600; margin-bottom: 6px;">Siswa Binaan Qur'an</p>
                        <span style="background: rgba(255,255,255,0.25); font-size: 0.75rem; font-weight: 700; padding: 3px 10px; border-radius: 20px;">
                            {{ ($myTilawatiGroups ? $myTilawatiGroups->count() : 0) + ($myTahfidzGroups ? $myTahfidzGroups->count() : 0) }} Halaqah Aktif
                        </span>
                    </div>
                    <div style="background: rgba(255,255,255,0.22); width: 44px; height: 44px; justify-content: center; align-items: center; display: flex; border-radius: 12px; backdrop-filter: blur(4px);">
                         <i class="fas fa-quran" style="font-size: 1.25rem;"></i>
                    </div>
                </div>
                <div style="position: absolute; bottom: 10px; left: 0; width: 100%; z-index: 1;">
                    <svg viewBox="0 0 100 20" preserveAspectRatio="none" style="width:100%; height:40px; filter: drop-shadow(0 4px 2px rgba(0,0,0,0.15));">
                        <path d="M0,15 C15,15 20,5 35,10 C50,15 65,5 80,10 C90,12 95,5 100,8" stroke="rgba(255,255,255,0.8)" stroke-width="2" stroke-linecap="round" fill="none"/>
                    </svg>
                </div>
            </div>
        @endif

        @if(isset($mySubjectsCount) && $mySubjectsCount > 0)
            <!-- Guru Mapel: Mata Pelajaran Diampu -->
            <div class="card teacher-stat-card" data-duty="mapel" style="background: linear-gradient(135deg, #7c3aed 0%, #6d28d9 100%); color: white; border: none; min-height: 140px; padding: 1.5rem; position: relative; overflow: hidden; margin-bottom: 0; box-shadow: 0 10px 25px -4px rgba(124, 58, 237, 0.4);">
                <div style="display: flex; justify-content: space-between; align-items: start; position: relative; z-index: 2;">
                    <div>
                        <h3 style="font-size: 2.2rem; font-weight: 800; margin-bottom: 2px;">{{ $mySubjectsCount }}</h3>
                        <p style="opacity: 0.9; font-size: 0.9rem; font-weight: 600; margin-bottom: 6px;">Mata Pelajaran Diampu</p>
                        <a href="{{ route('academic-reports.index') }}" style="color: white; font-size: 0.78rem; font-weight: 600; text-decoration: none; border-bottom: 1px dotted white; position: relative; z-index: 10;">Input Rapor <i class="fas fa-arrow-right"></i></a>
                    </div>
                    <div style="background: rgba(255,255,255,0.22); width: 44px; height: 44px; justify-content: center; align-items: center; display: flex; border-radius: 12px; backdrop-filter: blur(4px);">
                         <i class="fas fa-graduation-cap" style="font-size: 1.25rem;"></i>
                    </div>
                </div>
                <div style="position: absolute; bottom: 10px; left: 0; width: 100%; z-index: 1;">
                    <svg viewBox="0 0 100 20" preserveAspectRatio="none" style="width:100%; height:40px; filter: drop-shadow(0 4px 2px rgba(0,0,0,0.15));">
                        <path d="M0,10 C15,0 20,20 35,15 C50,10 65,20 80,5 C90,0 95,15 100,10" stroke="rgba(255,255,255,0.8)" stroke-width="2" stroke-linecap="round" fill="none"/>
                    </svg>
                </div>
            </div>
        @endif
    @endif
</div>
@endif

@if(in_array(Auth::user()->role, ['admin', 'headmaster', 'curriculum']) && isset($programAchievements))
    <!-- INDIKATOR KETERCAPAIAN MUTU & PROGRAM UNGGULAN (KPI SEKOLAH) -->
    <div style="margin-bottom: 32px;">
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 18px; flex-wrap: wrap; gap: 12px;">
            <div>
                <div style="display: inline-flex; align-items: center; gap: 8px; background: #e0e7ff; color: #4338ca; padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px;">
                    <i class="fas fa-chart-line"></i> Standar Mutu & Akuntabilitas Sekolah (KPI)
                </div>
                <h3 style="font-size: 1.35rem; font-weight: 800; color: #0f172a; margin: 0; display: flex; align-items: center; gap: 10px;">
                    Ketercapaian Program Unggulan
                </h3>
                <p style="margin: 4px 0 0; color: #64748b; font-size: 0.88rem;">
                    Pemantauan persentase capaian riil pembinaan Qur'an (Tilawati & Tahfidz), Rapor Kurikulum Merdeka, serta Pembiasaan Karakter SMILE.
                </p>
            </div>
            <div style="display: flex; gap: 8px;">
                <span style="background: #ffffff; border: 1px solid #e2e8f0; color: #475569; font-size: 0.78rem; font-weight: 600; padding: 6px 14px; border-radius: 10px; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 2px 4px rgba(0,0,0,0.02);">
                    <i class="fas fa-shield-alt" style="color: #10b981;"></i> Data Terintegrasi Real-Time
                </span>
            </div>
        </div>

        <!-- STYLES KHUSUS KPI PROGRAM UNGGULAN (SIMETRIS 2x2 & SOFT MINIMALIS) -->
        <style>
            .kpi-grid-symmetrical {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
            }
            @media (max-width: 900px) {
                .kpi-grid-symmetrical {
                    grid-template-columns: 1fr;
                    gap: 16px;
                }
            }
            .kpi-soft-card {
                background: #ffffff;
                border-radius: 20px;
                border: 1.5px solid #e2e8f0;
                padding: 24px 26px;
                box-shadow: 0 4px 20px rgba(15, 23, 42, 0.03);
                display: flex;
                flex-direction: column;
                justify-content: space-between;
                position: relative;
                overflow: hidden;
                transition: transform 0.25s ease, box-shadow 0.25s ease, border-color 0.25s ease;
            }
            .kpi-soft-card:hover {
                transform: translateY(-3px);
                box-shadow: 0 12px 28px -6px rgba(15, 23, 42, 0.08);
                border-color: #cbd5e1;
            }
            .kpi-soft-card.card-tilawati {
                background: linear-gradient(180deg, #f0fdf4 0%, #ffffff 28%);
            }
            .kpi-soft-card.card-tahfidz {
                background: linear-gradient(180deg, #eff6ff 0%, #ffffff 28%);
            }
            .kpi-soft-card.card-academic {
                background: linear-gradient(180deg, #f5f3ff 0%, #ffffff 28%);
            }
            .kpi-soft-card.card-character {
                background: linear-gradient(180deg, #fffbeb 0%, #ffffff 28%);
            }
            .kpi-header-row {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 16px;
                gap: 12px;
            }
            .kpi-icon-title {
                display: flex;
                align-items: center;
                gap: 12px;
            }
            .kpi-icon-box {
                width: 44px;
                height: 44px;
                border-radius: 13px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1.25rem;
                flex-shrink: 0;
            }
            .kpi-title {
                margin: 0;
                font-size: 1.08rem;
                font-weight: 800;
                color: #0f172a;
                letter-spacing: -0.3px;
            }
            .kpi-subtitle {
                font-size: 0.78rem;
                color: #64748b;
                font-weight: 600;
                display: block;
                margin-top: 1px;
            }
            .kpi-tag-pill {
                font-size: 0.74rem;
                font-weight: 800;
                padding: 4px 10px;
                border-radius: 999px;
                white-space: nowrap;
            }
            .kpi-metric-main {
                margin-bottom: 12px;
            }
            .kpi-percent-row {
                display: flex;
                align-items: baseline;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 8px;
                margin-bottom: 8px;
            }
            .kpi-percent-number {
                font-size: 2.25rem;
                font-weight: 800;
                letter-spacing: -1px;
                line-height: 1;
            }
            .kpi-percent-label {
                font-size: 0.85rem;
                font-weight: 700;
                color: #475569;
            }
            .kpi-status-badge {
                font-size: 0.75rem;
                font-weight: 700;
                padding: 3px 8px;
                border-radius: 6px;
            }
            .kpi-progress-track {
                width: 100%;
                height: 9px;
                background: #f1f5f9;
                border-radius: 999px;
                overflow: hidden;
                border: 1px solid #e2e8f0;
            }
            .kpi-progress-fill {
                height: 100%;
                border-radius: 999px;
                transition: width 1s ease;
            }
            .kpi-details-list {
                background: #f8fafc;
                border: 1px solid #f1f5f9;
                border-radius: 14px;
                padding: 14px 16px;
                margin-top: 14px;
                margin-bottom: 18px;
                display: flex;
                flex-direction: column;
                gap: 10px;
            }
            .kpi-detail-item {
                display: flex;
                justify-content: space-between;
                align-items: center;
                font-size: 0.84rem;
            }
            .kpi-detail-item:not(:last-child) {
                border-bottom: 1px solid #f1f5f9;
                padding-bottom: 8px;
            }
            .kpi-detail-label {
                color: #64748b;
                font-weight: 600;
                display: inline-flex;
                align-items: center;
                gap: 8px;
            }
            .kpi-detail-val {
                font-weight: 700;
                color: #0f172a;
            }
            .btn-kpi-action {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: 12px 18px;
                border-radius: 12px;
                font-weight: 700;
                font-size: 0.86rem;
                text-decoration: none;
                transition: all 0.2s ease;
            }
            .btn-kpi-action span {
                display: flex;
                align-items: center;
                gap: 8px;
            }
            .btn-kpi-action i.fa-arrow-right {
                transition: transform 0.2s ease;
            }
            .btn-kpi-action:hover i.fa-arrow-right {
                transform: translateX(4px);
            }
        </style>

        <div class="kpi-grid-symmetrical">
            <!-- 1. Ketercapaian Tilawati (Rumpun Qur'an) -->
            <div class="kpi-soft-card card-tilawati">
                <div>
                    <!-- Header Kartu -->
                    <div class="kpi-header-row">
                        <div class="kpi-icon-title">
                            <div class="kpi-icon-box" style="background: #dcfce7; color: #059669; border: 1px solid #bbf7d0;">
                                <i class="fas fa-book-reader"></i>
                            </div>
                            <div>
                                <h4 class="kpi-title">Tilawati Qur'an</h4>
                                <span class="kpi-subtitle">Metode Standar SDIT</span>
                            </div>
                        </div>
                        <span class="kpi-tag-pill" style="background: #dcfce7; color: #166534; border: 1px solid #bbf7d0;">
                            Capaian Jilid
                        </span>
                    </div>

                    <!-- Persentase & Label -->
                    <div class="kpi-metric-main">
                        <div class="kpi-percent-row">
                            <div style="display: flex; align-items: baseline; gap: 8px;">
                                <span class="kpi-percent-number" style="color: #059669;">
                                    {{ $programAchievements['tilawati']['percentage'] }}%
                                </span>
                                <span class="kpi-percent-label">Jilid Lanjut / Mandiri</span>
                            </div>
                            @if($programAchievements['tilawati']['percentage'] == 0)
                                <span class="kpi-status-badge" style="background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0;">
                                    Awal Semester
                                </span>
                            @else
                                <span class="kpi-status-badge" style="background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0;">
                                    Aktif Terbina
                                </span>
                            @endif
                        </div>

                        <!-- Progress Bar Soft -->
                        <div class="kpi-progress-track">
                            <div class="kpi-progress-fill" style="width: {{ min(100, max(0, $programAchievements['tilawati']['percentage'])) }}%; background: linear-gradient(90deg, #34d399 0%, #059669 100%);"></div>
                        </div>
                    </div>

                    <!-- Rincian Metrik -->
                    <div class="kpi-details-list">
                        <div class="kpi-detail-item">
                            <span class="kpi-detail-label"><i class="fas fa-users" style="color: #059669;"></i> Siswa Terbina:</span>
                            <span class="kpi-detail-val">{{ $programAchievements['tilawati']['assigned_count'] }} <span style="font-weight: 500; color: #94a3b8;">/ {{ $programAchievements['tilawati']['total_students'] }} Siswa</span></span>
                        </div>
                        <div class="kpi-detail-item">
                            <span class="kpi-detail-label"><i class="fas fa-award" style="color: #f59e0b;"></i> Jilid 4 s/d Al-Qur'an:</span>
                            <span class="kpi-detail-val" style="color: #059669;">{{ $programAchievements['tilawati']['advanced_count'] }} Siswa</span>
                        </div>
                        <div class="kpi-detail-item">
                            <span class="kpi-detail-label"><i class="fas fa-check-circle" style="color: #0284c7;"></i> Cakupan Binaan:</span>
                            <span class="kpi-detail-val" style="color: #0284c7;">{{ $programAchievements['tilawati']['coverage_percentage'] }}% Populasi</span>
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi Pill Elegan -->
                <a href="{{ route('reports.index', ['tab' => 'tilawati']) }}" class="btn-kpi-action" style="background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0;">
                    <span><i class="fas fa-book-open"></i> Buka Rekap Capaian Tilawati</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <!-- 2. Ketercapaian Tahfidz (Rumpun Qur'an) -->
            <div class="kpi-soft-card card-tahfidz">
                <div>
                    <!-- Header Kartu -->
                    <div class="kpi-header-row">
                        <div class="kpi-icon-title">
                            <div class="kpi-icon-box" style="background: #dbeafe; color: #2563eb; border: 1px solid #bfdbfe;">
                                <i class="fas fa-quran"></i>
                            </div>
                            <div>
                                <h4 class="kpi-title">Tahfidz Qur'an</h4>
                                <span class="kpi-subtitle">Halaqah & Ujian Tahfidz</span>
                            </div>
                        </div>
                        <span class="kpi-tag-pill" style="background: #dbeafe; color: #1e40af; border: 1px solid #bfdbfe;">
                            Mutqin Rate
                        </span>
                    </div>

                    <!-- Persentase & Label -->
                    <div class="kpi-metric-main">
                        <div class="kpi-percent-row">
                            <div style="display: flex; align-items: baseline; gap: 8px;">
                                <span class="kpi-percent-number" style="color: #2563eb;">
                                    {{ $programAchievements['tahfidz']['percentage'] }}%
                                </span>
                                <span class="kpi-percent-label">Setoran Kualitas Lancar</span>
                            </div>
                            <span class="kpi-status-badge" style="background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe;">
                                <i class="fas fa-star" style="color: #f59e0b;"></i> Kualitas Baik
                            </span>
                        </div>

                        <!-- Progress Bar Soft -->
                        <div class="kpi-progress-track">
                            <div class="kpi-progress-fill" style="width: {{ min(100, max(0, $programAchievements['tahfidz']['percentage'])) }}%; background: linear-gradient(90deg, #60a5fa 0%, #2563eb 100%);"></div>
                        </div>
                    </div>

                    <!-- Rincian Metrik -->
                    <div class="kpi-details-list">
                        <div class="kpi-detail-item">
                            <span class="kpi-detail-label"><i class="fas fa-microphone" style="color: #2563eb;"></i> Total Sesi Setoran:</span>
                            <span class="kpi-detail-val">{{ $programAchievements['tahfidz']['total_records'] }} Catatan Sesi</span>
                        </div>
                        <div class="kpi-detail-item">
                            <span class="kpi-detail-label"><i class="fas fa-star" style="color: #10b981;"></i> Setoran Kategori Lancar:</span>
                            <span class="kpi-detail-val" style="color: #059669;">{{ $programAchievements['tahfidz']['lancar_count'] }} Catatan</span>
                        </div>
                        <div class="kpi-detail-item">
                            <span class="kpi-detail-label"><i class="fas fa-user-check" style="color: #7c3aed;"></i> Siswa Aktif Menyetor:</span>
                            <span class="kpi-detail-val" style="color: #7c3aed;">{{ $programAchievements['tahfidz']['active_students'] }} Siswa</span>
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi Pill Elegan -->
                <a href="{{ route('reports.index', ['tab' => 'tahfidz']) }}" class="btn-kpi-action" style="background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe;">
                    <span><i class="fas fa-chart-bar"></i> Buka Rekap Capaian Tahfidz</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <!-- 3. Ketercapaian Akademik (Rumpun Kurikulum) -->
            <div class="kpi-soft-card card-academic">
                <div>
                    <!-- Header Kartu -->
                    <div class="kpi-header-row">
                        <div class="kpi-icon-title">
                            <div class="kpi-icon-box" style="background: #ede9fe; color: #7c3aed; border: 1px solid #ddd6fe;">
                                <i class="fas fa-graduation-cap"></i>
                            </div>
                            <div>
                                <h4 class="kpi-title">Akademik Rapor</h4>
                                <span class="kpi-subtitle">Kurikulum Merdeka</span>
                            </div>
                        </div>
                        <span class="kpi-tag-pill" style="background: #ede9fe; color: #5b21b6; border: 1px solid #ddd6fe;">
                            Tuntas KKM
                        </span>
                    </div>

                    <!-- Persentase & Label -->
                    <div class="kpi-metric-main">
                        <div class="kpi-percent-row">
                            <div style="display: flex; align-items: baseline; gap: 8px;">
                                <span class="kpi-percent-number" style="color: #7c3aed;">
                                    {{ $programAchievements['academic']['percentage'] }}%
                                </span>
                                <span class="kpi-percent-label">Nilai Tuntas (≥ 75)</span>
                            </div>
                            @if($programAchievements['academic']['total_scores'] == 0)
                                <span class="kpi-status-badge" style="background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0;">
                                    Belum Ada Input
                                </span>
                            @else
                                <span class="kpi-status-badge" style="background: #f5f3ff; color: #6d28d9; border: 1px solid #ddd6fe;">
                                    Terdata di Sistem
                                </span>
                            @endif
                        </div>

                        <!-- Progress Bar Soft -->
                        <div class="kpi-progress-track">
                            <div class="kpi-progress-fill" style="width: {{ min(100, max(0, $programAchievements['academic']['percentage'])) }}%; background: linear-gradient(90deg, #a78bfa 0%, #7c3aed 100%);"></div>
                        </div>
                    </div>

                    <!-- Rincian Metrik -->
                    <div class="kpi-details-list">
                        <div class="kpi-detail-item">
                            <span class="kpi-detail-label"><i class="fas fa-check-double" style="color: #7c3aed;"></i> Nilai Tuntas KKM:</span>
                            <span class="kpi-detail-val">{{ $programAchievements['academic']['passed_scores'] }} <span style="font-weight: 500; color: #94a3b8;">/ {{ $programAchievements['academic']['total_scores'] }} Nilai</span></span>
                        </div>
                        <div class="kpi-detail-item">
                            <span class="kpi-detail-label"><i class="fas fa-calculator" style="color: #0284c7;"></i> Rata-rata Nilai Siswa:</span>
                            <span class="kpi-detail-val" style="color: #0284c7;">{{ $programAchievements['academic']['average_score'] }} <span style="font-weight: 500; color: #94a3b8;">/ 100</span></span>
                        </div>
                        <div class="kpi-detail-item">
                            <span class="kpi-detail-label"><i class="fas fa-file-invoice" style="color: #059669;"></i> Status Input Nilai:</span>
                            <span class="kpi-detail-val" style="color: {{ $programAchievements['academic']['total_scores'] > 0 ? '#059669' : '#64748b' }};">{{ $programAchievements['academic']['total_scores'] > 0 ? $programAchievements['academic']['total_scores'] . ' Nilai Masuk' : 'Menunggu Input Guru' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi Pill Elegan -->
                <a href="{{ route('academic-reports.index') }}" class="btn-kpi-action" style="background: #f5f3ff; color: #6d28d9; border: 1px solid #ddd6fe;">
                    <span><i class="fas fa-file-invoice"></i> Kelola Raport STS / SAS</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <!-- 4. Ketercapaian Karakter (Rumpun SMILE) -->
            <div class="kpi-soft-card card-character">
                <div>
                    <!-- Header Kartu -->
                    <div class="kpi-header-row">
                        <div class="kpi-icon-title">
                            <div class="kpi-icon-box" style="background: #fef3c7; color: #d97706; border: 1px solid #fde68a;">
                                <i class="fas fa-heart"></i>
                            </div>
                            <div>
                                <h4 class="kpi-title">Karakter SMILE</h4>
                                <span class="kpi-subtitle">Sholeh, Muslih, Cerdas</span>
                            </div>
                        </div>
                        <span class="kpi-tag-pill" style="background: #fef3c7; color: #92400e; border: 1px solid #fde68a;">
                            Indeks Prima
                        </span>
                    </div>

                    <!-- Persentase & Label -->
                    <div class="kpi-metric-main">
                        <div class="kpi-percent-row">
                            <div style="display: flex; align-items: baseline; gap: 8px;">
                                <span class="kpi-percent-number" style="color: #d97706;">
                                    {{ $programAchievements['character']['percentage'] }}%
                                </span>
                                <span class="kpi-percent-label">Siswa Berkarakter Positif</span>
                            </div>
                            <span class="kpi-status-badge" style="background: #fffbeb; color: #b45309; border: 1px solid #fde68a;">
                                <i class="fas fa-check-circle" style="color: #10b981;"></i> Indeks Prima
                            </span>
                        </div>

                        <!-- Progress Bar Soft -->
                        <div class="kpi-progress-track">
                            <div class="kpi-progress-fill" style="width: {{ min(100, max(0, $programAchievements['character']['percentage'])) }}%; background: linear-gradient(90deg, #fbbf24 0%, #d97706 100%);"></div>
                        </div>
                    </div>

                    <!-- Rincian Metrik -->
                    <div class="kpi-details-list">
                        <div class="kpi-detail-item">
                            <span class="kpi-detail-label"><i class="fas fa-medal" style="color: #f59e0b;"></i> Apresiasi Prestasi:</span>
                            <span class="kpi-detail-val">{{ $programAchievements['character']['total_appreciations'] }} Catatan <span style="font-weight: 500; color: #d97706;">({{ $programAchievements['character']['appreciation_points'] }} Poin)</span></span>
                        </div>
                        <div class="kpi-detail-item">
                            <span class="kpi-detail-label"><i class="fas fa-hand-holding-heart" style="color: #10b981;"></i> Kasus Binaan Selesai:</span>
                            <span class="kpi-detail-val" style="color: #059669;">{{ $programAchievements['character']['resolved_cases'] }} <span style="font-weight: 500; color: #94a3b8;">/ {{ $programAchievements['character']['total_cases'] }} Kasus</span></span>
                        </div>
                        <div class="kpi-detail-item">
                            <span class="kpi-detail-label"><i class="fas fa-user-clock" style="color: #ef4444;"></i> Dalam Pembinaan:</span>
                            <span class="kpi-detail-val" style="color: {{ $programAchievements['character']['active_cases'] > 0 ? '#ef4444' : '#059669' }};">{{ $programAchievements['character']['active_cases'] > 0 ? $programAchievements['character']['active_cases'] . ' Siswa' : '0 Siswa (Nir-Masalah)' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Tombol Aksi Pill Elegan -->
                <a href="{{ route('character.dashboard') }}" class="btn-kpi-action" style="background: #fffbeb; color: #b45309; border: 1px solid #fde68a;">
                    <span><i class="fas fa-smile-beam"></i> Buka Dasbor Karakter SMILE</span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
@endif

@if(Auth::user()->role === 'teacher' && ((isset($myTilawatiGroups) && $myTilawatiGroups->isNotEmpty()) || (isset($myTahfidzGroups) && $myTahfidzGroups->isNotEmpty())))
    <div class="card duty-block" data-duty="quran" style="margin-bottom: 2rem; padding: 24px; border-top: 4px solid #059669; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;">
            <div>
                <h3 style="color: #0f172a; font-size: 1.25rem; font-weight: 800; margin: 0; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-quran" style="color: #059669;"></i> Kelompok Pembinaan Qur'an
                </h3>
                <p style="margin: 4px 0 0 0; color: #64748b; font-size: 0.88rem;">
                    Akses cepat ke bimbingan Tilawati dan Tahfidz yang Anda ampu pada Tahun Pelajaran ini.
                </p>
            </div>
            <span style="background: #ecfdf5; color: #047857; font-weight: 700; font-size: 0.82rem; padding: 5px 14px; border-radius: 20px; border: 1px solid #a7f3d0;">
                <i class="fas fa-user-graduate"></i> {{ $myMentoringStudentCount ?? 0 }} Siswa Terbina
            </span>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 16px;">
            @foreach($myTilawatiGroups->merge($myTahfidzGroups) as $mGroup)
                <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 18px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); transition: transform 0.2s, box-shadow 0.2s;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 12px;">
                        <div>
                            @if($mGroup->type === 'tilawati')
                                <span style="background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; font-size: 0.72rem; font-weight: 700; padding: 2px 8px; border-radius: 12px; text-transform: uppercase;">
                                    <i class="fas fa-book-reader"></i> Tilawati
                                </span>
                            @else
                                <span style="background: #f0f9ff; color: #0369a1; border: 1px solid #bae6fd; font-size: 0.72rem; font-weight: 700; padding: 2px 8px; border-radius: 12px; text-transform: uppercase;">
                                    <i class="fas fa-quran"></i> Tahfidz
                                </span>
                            @endif
                            <h4 style="margin: 8px 0 2px 0; font-size: 1.1rem; font-weight: 800; color: #0f172a;">
                                {{ $mGroup->name }}
                            </h4>
                            @if($mGroup->target_level)
                                <small style="color: #64748b; font-size: 0.8rem;">
                                    <i class="fas fa-bullseye" style="color: #eab308;"></i> Target: <strong>{{ $mGroup->target_level }}</strong>
                                </small>
                            @endif
                        </div>
                        <div style="text-align: right;">
                            <span style="display: inline-block; background: #f1f5f9; color: #0f172a; padding: 4px 10px; border-radius: 8px; font-weight: 700; font-size: 0.85rem;">
                                {{ $mGroup->students_count }} Siswa
                            </span>
                        </div>
                    </div>

                    @if($mGroup->schedule)
                        <div style="font-size: 0.82rem; color: #475569; margin-bottom: 14px; background: #f8fafc; padding: 6px 10px; border-radius: 6px;">
                            <i class="far fa-clock" style="color: #64748b;"></i> {{ $mGroup->schedule }}
                        </div>
                    @endif

                    <!-- ACTIONS -->
                    <div style="display: flex; gap: 6px; flex-wrap: wrap; border-top: 1px solid #f1f5f9; padding-top: 12px;">
                        @if(Auth::user()->role === 'teacher')
                            @if($mGroup->type === 'tahfidz')
                                <a href="{{ route('tahfidz-groups.index', ['group_id' => $mGroup->id]) }}" 
                                   class="btn-action-header btn-green" 
                                   style="background: #047857; color: white; padding: 9px 16px; font-weight: 800; font-size: 0.88rem; flex: 1; text-align: center; justify-content: center; text-decoration: none; border-radius: 8px; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 10px rgba(4, 120, 87, 0.25);">
                                    <i class="fas fa-door-open"></i> Buka Ruang Halaqah (Absensi & Setoran)
                                </a>
                            @else
                                <a href="{{ route('tilawati-groups.show', $mGroup->id) }}" 
                                   class="btn-action-header btn-blue" 
                                   style="padding: 9px 16px; font-weight: 700; font-size: 0.88rem; flex: 1; text-align: center; justify-content: center; text-decoration: none; border-radius: 8px;">
                                    <i class="fas fa-book-reader"></i> Buka Kelompok Tilawati
                                </a>
                            @endif
                        @else
                            <a href="{{ $mGroup->type === 'tilawati' ? route('tilawati-groups.show', $mGroup->id) : route('tahfidz-groups.show', $mGroup->id) }}" 
                               class="btn-action-header btn-blue" 
                               style="padding: 6px 12px; font-size: 0.8rem; flex: 1; text-align: center; justify-content: center;">
                                <i class="fas fa-users"></i> Kelola Siswa
                            </a>

                            @if($mGroup->type === 'tahfidz')
                                <a href="{{ route('tahfidz.attendance.index', ['group' => $mGroup->id]) }}" 
                                   class="btn-action-header" 
                                   style="background: #7c3aed; color: white; padding: 6px 10px; font-size: 0.8rem; flex: 1; text-align: center; justify-content: center;"
                                   title="Riwayat Sesi & Share WA">
                                    <i class="fas fa-clipboard-check"></i> Jurnal & WA
                                </a>
                                <a href="{{ route('tahfidz.attendance.create', ['group' => $mGroup->id]) }}" 
                                   class="btn-action-header" 
                                   style="background: #25d366; color: white; padding: 6px 10px; font-size: 0.8rem;" 
                                   title="Input Sesi Baru & Share WA">
                                    <i class="fab fa-whatsapp"></i> +Sesi
                                </a>
                                <a href="{{ route('tahfidz.print-group-recap', ['group' => $mGroup->id]) }}" 
                                   target="_blank" 
                                   class="btn-action-header" 
                                   style="background: #0f766e; color: white; padding: 6px 10px; font-size: 0.8rem;" 
                                   title="Rekap Hafalan">
                                    <i class="fas fa-quran"></i> Rekap
                                </a>
                            @endif

                            <a href="{{ route('mentoring-groups.print-group', $mGroup->id) }}" 
                               target="_blank" 
                               class="btn-action-header btn-dark" 
                               style="background: #334155; padding: 6px 10px; font-size: 0.8rem;" 
                               title="Cetak Kelompok">
                                <i class="fas fa-print"></i>
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        {{-- PEMBERITAHUAN HASIL MUNAQOSAH UNTUK PEMBIMBING HALAQAH --}}
        @if(isset($mentorMunaqosahResults) && $mentorMunaqosahResults->isNotEmpty())
            <div style="margin-top: 22px; background: #f8fafc; border: 1.5px solid #e2e8f0; border-radius: 16px; padding: 18px 20px;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; flex-wrap: wrap; gap: 10px;">
                    <div>
                        <h4 style="margin: 0; font-size: 1.05rem; font-weight: 800; color: #064e3b; display: flex; align-items: center; gap: 8px;">
                            <i class="fas fa-bell" style="color: #059669;"></i> Hasil Ujian Munaqosah Santri Binaan Halaqah Anda
                        </h4>
                        <p style="margin: 2px 0 0 0; color: #64748b; font-size: 0.8rem;">
                            Laporan tindak lanjut santri dari kelompok bimbingan Anda yang telah dinilai oleh dewan penguji (Munaqisy).
                        </p>
                    </div>
                    <span style="background: #ecfdf5; color: #047857; font-size: 0.75rem; font-weight: 700; padding: 3px 10px; border-radius: 12px; border: 1px solid #a7f3d0;">
                        {{ $mentorMunaqosahResults->count() }} Santri Dinilai
                    </span>
                </div>

                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(290px, 1fr)); gap: 12px;">
                    @foreach($mentorMunaqosahResults as $menRes)
                        @php
                            $mPassed = $menRes->status === 'passed';
                        @endphp
                        <div style="background: white; border: 1px solid {{ $mPassed ? '#bbf7d0' : '#fecaca' }}; border-radius: 12px; padding: 12px 15px; box-shadow: 0 2px 6px rgba(0,0,0,0.02);">
                            <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 4px;">
                                <strong style="color: #0f172a; font-size: 0.92rem;">{{ $menRes->student->name ?? 'Siswa' }}</strong>
                                <span style="background: {{ $mPassed ? '#ecfdf5' : '#fef2f2' }}; color: {{ $mPassed ? '#047857' : '#b91c1c' }}; font-size: 0.7rem; font-weight: 800; padding: 2px 8px; border-radius: 6px;">
                                    {{ $mPassed ? 'LULUS' : 'MENGULANG' }}
                                </span>
                            </div>
                            <div style="font-size: 0.8rem; color: #475569;">
                                Kelas {{ $menRes->student->class ?? '-' }} • <strong>{{ $menRes->current_level }}</strong> 
                                @if($mPassed)
                                    &rarr; <span style="color: #059669; font-weight: 700;">Lanjut ke {{ $menRes->target_level }}</span>
                                @else
                                    &bull; <span style="color: #b91c1c; font-weight: 600;">Ulangi {{ $menRes->current_level }}</span>
                                @endif
                            </div>
                            <div style="font-size: 0.75rem; color: #64748b; margin-top: 4px;">
                                Penguji: <strong>{{ $menRes->examinerUser->name ?? ($menRes->examiner->user->name ?? 'Dewan Munaqisy') }}</strong> • Nilai: <strong style="color: {{ $mPassed ? '#059669' : '#dc2626' }};">{{ $menRes->final_score ?? '-' }} ({{ $menRes->predicate ?? '-' }})</strong>
                            </div>
                            @if($menRes->examiner_notes)
                                <div style="background: #f8fafc; border-radius: 6px; padding: 6px 8px; font-size: 0.74rem; color: #334155; margin-top: 6px; font-style: italic;">
                                    Catatan: "{{ $menRes->examiner_notes }}"
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
@endif

@if(Auth::user()->role === 'teacher' && isset($mySubjects) && $mySubjects->isNotEmpty())
    <!-- Guru Mapel Block -->
    <div class="card duty-block" data-duty="mapel" style="margin-bottom: 2rem; padding: 24px; border-top: 4px solid #7c3aed; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;">
            <div>
                <h3 style="color: #0f172a; font-size: 1.25rem; font-weight: 800; margin: 0; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-graduation-cap" style="color: #7c3aed;"></i> Mata Pelajaran yang Anda Ampu
                </h3>
                <p style="margin: 4px 0 0 0; color: #64748b; font-size: 0.88rem;">
                    Daftar mata pelajaran Kurikulum Merdeka yang ditugaskan kepada Anda untuk penilaian dan rapor siswa.
                </p>
            </div>
            <a href="{{ route('academic-reports.index') }}" class="btn-action-header" style="background: #7c3aed; color: white; padding: 7px 16px; font-size: 0.82rem; border-radius: 8px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                <i class="fas fa-file-invoice"></i> Buka Rapor Akademik
            </a>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px;">
            @foreach($mySubjects as $subj)
                <div style="background: #ffffff; border: 1px solid #e2e8f0; border-radius: 14px; padding: 18px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); display: flex; justify-content: space-between; align-items: center; gap: 12px;">
                    <div style="display: flex; align-items: center; gap: 14px;">
                        <div style="width: 44px; height: 44px; background: #f5f3ff; color: #7c3aed; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0; border: 1px solid #ddd6fe;">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <div>
                            <h4 style="margin: 0 0 4px 0; font-size: 1rem; font-weight: 800; color: #1e1b4b;">{{ $subj->name }}</h4>
                            <div style="color: #64748b; font-size: 0.8rem; font-weight: 500;">
                                Kode: <strong style="color: #7c3aed;">{{ $subj->code }}</strong> • {{ $subj->category ?? 'Umum' }}
                            </div>
                        </div>
                    </div>
                    <a href="{{ route('academic-reports.index', ['subject_id' => $subj->id]) }}" 
                       class="btn-action-header btn-blue" 
                       style="background: #eff6ff; color: #2563eb; border: 1px solid #bfdbfe; padding: 6px 14px; font-size: 0.8rem; border-radius: 8px; text-decoration: none; font-weight: 700; white-space: nowrap;">
                        <i class="fas fa-edit"></i> Rapor
                    </a>
                </div>
            @endforeach
        </div>
    </div>
@endif

@php
    $coachEskulDashboard = null;
    if (Auth::user()->role === 'teacher') {
        if (!empty(Auth::user()->eskul_id)) {
            $coachEskulDashboard = Auth::user()->eskul;
        }
        if (!$coachEskulDashboard && !empty(Auth::user()->name)) {
            $coachEskulDashboard = \App\Models\Eskul::where('instructor_name', Auth::user()->name)->activeYear()->first();
        }
    }
@endphp

@if(Auth::user()->role === 'teacher' && $coachEskulDashboard)
    <!-- Ekstrakurikuler yang Anda Bina Block -->
    <div class="card duty-block" data-duty="eskul" style="margin-bottom: 2rem; padding: 24px; border-top: 4px solid #10b981; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.05);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px;">
            <div>
                <h3 style="color: #0f172a; font-size: 1.25rem; font-weight: 800; margin: 0; display: flex; align-items: center; gap: 10px;">
                    <i class="fas fa-shapes" style="color: #10b981;"></i> Ekstrakurikuler yang Anda Bina
                </h3>
                <p style="margin: 4px 0 0 0; color: #64748b; font-size: 0.88rem;">
                    Formulir jurnal harian pertemuan, penyusunan program kerja, serta rekap presensi kelompok eskul Anda.
                </p>
            </div>
            <a href="/eskuls" class="btn-action-header" style="background: #10b981; color: white; padding: 7px 16px; font-size: 0.82rem; border-radius: 8px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                <i class="fas fa-users-cog"></i> Buka Kelompok Eskul
            </a>
        </div>

        <div style="background: #ffffff; border: 1.5px solid #d1fae5; border-radius: 14px; padding: 20px 24px; box-shadow: 0 4px 14px rgba(16, 185, 129, 0.08);">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
                <div style="display: flex; align-items: center; gap: 14px;">
                    <div style="width: 50px; height: 50px; border-radius: 12px; background: #ecfdf5; color: #059669; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; flex-shrink: 0; border: 1px solid #a7f3d0;">
                        <i class="fas fa-running"></i>
                    </div>
                    <div>
                        <h4 style="margin: 0; font-size: 1.2rem; font-weight: 800; color: #064e3b;">
                            {{ $coachEskulDashboard->name }}
                        </h4>
                        <div style="font-size: 0.82rem; color: #64748b; margin-top: 4px; display: flex; gap: 12px; flex-wrap: wrap;">
                            <span><i class="far fa-clock" style="color: #10b981;"></i> Jadwal: <strong>{{ $coachEskulDashboard->schedule ?: '-' }}</strong></span>
                            <span><i class="fas fa-users" style="color: #3b82f6;"></i> Anggota: <strong>{{ $coachEskulDashboard->students()->count() }} Siswa</strong></span>
                        </div>
                    </div>
                </div>

                <div class="eskul-action-btns" style="display: flex; gap: 10px; flex-wrap: wrap;">
                    <a href="{{ route('eskuls.jurnal.index', $coachEskulDashboard->id) }}" class="btn" style="background: #059669; color: white; font-weight: 700; font-size: 0.85rem; padding: 9px 16px; border-radius: 9px; text-decoration: none; display: inline-flex; align-items: center; gap: 7px; box-shadow: 0 2px 8px rgba(5, 150, 105, 0.25);">
                        <i class="fas fa-book-open"></i> Form Jurnal Harian
                    </a>
                    <a href="{{ route('eskuls.program.index', $coachEskulDashboard->id) }}" class="btn" style="background: #2563eb; color: white; font-weight: 700; font-size: 0.85rem; padding: 9px 16px; border-radius: 9px; text-decoration: none; display: inline-flex; align-items: center; gap: 7px; box-shadow: 0 2px 8px rgba(37, 99, 235, 0.25);">
                        <i class="fas fa-clipboard-list"></i> Program Kerja
                    </a>
                    <a href="{{ route('attendance.create', ['eskul_id' => $coachEskulDashboard->id, 'date' => date('Y-m-d')]) }}" class="btn" style="background: #ffffff; border: 1.5px solid #cbd5e1; color: #334155; font-weight: 700; font-size: 0.85rem; padding: 9px 14px; border-radius: 9px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fas fa-clipboard-check" style="color: #10b981;"></i> Presensi
                    </a>
                    <a href="{{ route('grades.create', ['eskul_id' => $coachEskulDashboard->id, 'type' => 'daily', 'date' => date('Y-m-d')]) }}" class="btn" style="background: #ffffff; border: 1.5px solid #cbd5e1; color: #334155; font-weight: 700; font-size: 0.85rem; padding: 9px 14px; border-radius: 9px; text-decoration: none; display: inline-flex; align-items: center; gap: 6px;">
                        <i class="fas fa-star" style="color: #f59e0b;"></i> Nilai
                    </a>
                </div>
            </div>
        </div>
    </div>
@endif

@if((in_array(Auth::user()->role, ['admin', 'headmaster']) || (Auth::user()->role === 'teacher' && !empty(Auth::user()->eskul_id))) && isset($todaySchedule) && count($todaySchedule) > 0)
    <div class="card duty-block" data-duty="eskul" style="margin-bottom: 2rem; background: linear-gradient(to right, #ffffff, #f0fdf4); border-left: 5px solid #10b981;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
             <h3 style="color: #064e3b; font-size: 1.2rem; display: flex; align-items: center; gap: 10px;">
                <i class="fas fa-calendar-check" style="color: #10b981;"></i> Jadwal Eskul Hari Ini
                <span style="font-size: 0.9rem; font-weight: 400; color: #64748b; margin-left: 10px; background: #d1fae5; padding: 2px 10px; border-radius: 10px;">
                    {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                </span>
            </h3>
        </div>
        <div style="display: flex; gap: 15px; flex-wrap: wrap;">
            @foreach($todaySchedule as $eskul)
                <div style="background: white; border: 1px solid #d1fae5; padding: 10px 20px; border-radius: 12px; display: flex; align-items: center; gap: 15px; box-shadow: 0 4px 10px rgba(16, 185, 129, 0.05); transition: transform 0.2s;">
                    <div style="width: 40px; height: 40px; background: #ecfdf5; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #059669;">
                        <i class="fas fa-running"></i>
                    </div>
                    <div>
                        <div style="font-weight: 600; color: #064e3b;">{{ $eskul->name }}</div>
                        <div style="font-size: 0.85rem; color: #64748b;">
                            <i class="fas fa-user-tie" style="font-size: 0.75rem;"></i> {{ $eskul->instructor_name ?? 'Belum ada pembina' }}
                        </div>
                    </div>
                     <span style="background: #d1fae5; color: #047857; padding: 3px 8px; border-radius: 5px; font-size: 0.75rem; font-weight: 600;">
                        {{ $eskul->schedule }}
                    </span>
                </div>
            @endforeach
        </div>
    </div>
@endif

@if((in_array(Auth::user()->role, ['admin', 'headmaster']) || (Auth::user()->role === 'teacher' && !empty(Auth::user()->eskul_id))) && isset($eskulMissingAttendance) && count($eskulMissingAttendance) > 0)
<div class="card duty-block" data-duty="eskul" style="border-left: 5px solid #ff9f43; margin-bottom: 2rem; background: #fff8f0;">
    <div style="display: flex; align-items: flex-start; gap: 15px;">
        <div style="background: #ff9f43; color: white; width: 40px; height: 40px; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <div style="flex: 1;">
            <h3 style="color: #e67e22; font-size: 1.1rem; margin-bottom: 5px;">
                Perlu Tindakan: Absensi Minggu Ini
            </h3>
            @php
                $nowCarbon = now();
                $cycleStart = ($nowCarbon->dayOfWeek === \Carbon\Carbon::FRIDAY) ? $nowCarbon->copy() : $nowCarbon->copy()->previous(\Carbon\Carbon::FRIDAY);
                $cycleEnd = $cycleStart->copy()->addDays(6);
            @endphp
            <p style="font-size: 0.9rem; color: #666; margin-bottom: 15px;">
                Eskul berikut belum melengkapi data absensi pada jadwal pelaksanaannya pekan ini ({{ $cycleStart->format('d M') }} - {{ $cycleEnd->format('d M') }}).
            </p>
            <div style="display: flex; flex-direction: column; gap: 10px;">
                @foreach($eskulMissingAttendance as $item)
                    <div style="background: white; border: 1px solid #ffcc80; padding: 12px 16px; border-radius: 12px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; box-shadow: 0 2px 5px rgba(0,0,0,0.03);">
                        <div style="display: flex; align-items: center; gap: 10px; flex-wrap: wrap;">
                            <strong style="color: #2d3748; font-size: 0.95rem;">{{ $item->name }}</strong>
                            <span style="font-size: 0.8rem; color: #718096; background: #edf2f7; padding: 2px 8px; border-radius: 6px;">
                                <i class="far fa-calendar-alt"></i> {{ \Carbon\Carbon::parse($item->date)->isoFormat('D MMMM Y') }}
                            </span>
                            
                            <!-- Badges -->
                            @if($item->student_missing)
                                <span style="font-size: 0.75rem; background: #fee2e2; color: #ef4444; padding: 2px 8px; border-radius: 6px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px;">
                                    <i class="fas fa-users"></i> Siswa Belum
                                </span>
                            @endif
                            @if($item->teacher_missing)
                                <span style="font-size: 0.75rem; background: #ffedd5; color: #f97316; padding: 2px 8px; border-radius: 6px; font-weight: 600; display: inline-flex; align-items: center; gap: 4px;">
                                    <i class="fas fa-chalkboard-teacher"></i> Guru Belum
                                </span>
                            @endif
                        </div>

                        <!-- Action Buttons -->
                        <div style="display: flex; gap: 8px;">
                            @if($item->student_missing)
                                <a href="{{ route('attendance.create', ['eskul_id' => $item->id, 'date' => $item->date]) }}" class="btn-submit" style="font-size: 0.75rem; padding: 6px 12px; border-radius: 6px; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; background: #3b82f6;">
                                    <i class="fas fa-plus"></i> Absen Siswa
                                </a>
                            @endif
                            @if($item->teacher_missing && $item->pembina)
                                <a href="/teacher-attendance?user_id={{ $item->pembina->id }}&date={{ $item->date }}&open_modal=1" class="btn-submit" style="font-size: 0.75rem; padding: 6px 12px; border-radius: 6px; text-decoration: none; display: inline-flex; align-items: center; gap: 5px; background: #f97316;">
                                    <i class="fas fa-plus"></i> Absen Guru
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endif

@if(in_array(Auth::user()->role, ['admin', 'headmaster']))
<!-- Grafik Analisis & Statistik -->
<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 1.5rem; margin-bottom: 30px;">
    <!-- Card 1: Popular Eskul (Bar Chart) -->
    <div class="card" style="background: white; border-radius: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.02); border: 1px solid #e2e8f0; padding: 24px; display: flex; flex-direction: column; height: 350px; margin-bottom: 0;">
        <h3 style="margin-top: 0; margin-bottom: 15px; font-size: 1.1rem; font-weight: 700; color: #1e293b; display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-chart-bar" style="color: #6366f1;"></i> Peminatan Ekstrakurikuler (Top 5)
        </h3>
        <div style="flex: 1; position: relative;">
            <canvas id="eskulChart"></canvas>
        </div>
    </div>

    <!-- Card 2: Attendance Distribution (Doughnut Chart) -->
    <div class="card" style="background: white; border-radius: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.02); border: 1px solid #e2e8f0; padding: 24px; display: flex; flex-direction: column; height: 350px; margin-bottom: 0; position: relative;">
        <h3 style="margin-top: 0; margin-bottom: 15px; font-size: 1.1rem; font-weight: 700; color: #1e293b; display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-chart-pie" style="color: #10b981;"></i> Statistik Kehadiran Siswa
        </h3>
        @php
            $presentCount = $chartAttendanceData[0] ?? 0;
            $totalAttendance = array_sum($chartAttendanceData ?? []);
            $attendancePercentage = $totalAttendance > 0 ? round(($presentCount / $totalAttendance) * 100) : 0;
        @endphp
        <div style="flex: 1; position: relative;">
            <canvas id="attendanceChart"></canvas>
            <div style="position: absolute; top: 58%; left: 50%; transform: translate(-50%, -50%); text-align: center; pointer-events: none;">
                <span style="font-size: 1.6rem; font-weight: 850; color: #0f172a; display: block; line-height: 1;">{{ $attendancePercentage }}%</span>
                <span style="font-size: 0.65rem; color: #64748b; font-weight: 750; text-transform: uppercase; letter-spacing: 0.5px;">Hadir</span>
            </div>
        </div>
    </div>

    <!-- Card 3: Category Distribution (Polar Chart) -->
    <div class="card" style="background: white; border-radius: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.02); border: 1px solid #e2e8f0; padding: 24px; display: flex; flex-direction: column; height: 350px; margin-bottom: 0;">
        <h3 style="margin-top: 0; margin-bottom: 15px; font-size: 1.1rem; font-weight: 700; color: #1e293b; display: flex; align-items: center; gap: 8px;">
            <i class="fas fa-chart-area" style="color: #ff9f43;"></i> Sebaran Bidang Eskul
        </h3>
        <div style="flex: 1; position: relative;">
            <canvas id="categoryChart"></canvas>
        </div>
    </div>
</div>
@endif



@if(!($isOnlyExaminer ?? false))
<div style="display: grid; grid-template-columns: 2fr 1fr; gap: 2rem;">
    <!-- Left Column -->
    <div style="display: flex; flex-direction: column; gap: 2rem;">
        
        <!-- Wali Kelas Widgets: Belum Daftar & Sebaran Eskul -->
        @if($isHomeroomTeacher)
            <div class="duty-block" data-duty="homeroom" style="display: flex; flex-direction: column; gap: 2rem;">
                <!-- BANNER AKSI CEPAT CETAK RAPOR KEKHASAN & AKADEMIK WALI KELAS -->
                <div class="card" style="background: linear-gradient(135deg, #064e3b 0%, #065f46 100%); color: white; border: none; border-radius: 20px; padding: 22px 24px; box-shadow: 0 10px 25px -4px rgba(6, 95, 70, 0.4); margin-bottom: 0;">
                    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
                        <div style="flex: 1; min-width: 260px;">
                            <div style="display: inline-flex; align-items: center; gap: 8px; background: rgba(255,255,255,0.18); padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 8px;">
                                <i class="fas fa-certificate"></i> Modul Mandiri Wali Kelas
                            </div>
                            <h3 style="font-size: 1.3rem; font-weight: 800; color: white; margin: 0 0 6px 0; display: flex; align-items: center; gap: 8px;">
                                Rapor Kekhasan SDIT An Nadzir (Kelas {{ $homeroomClass }})
                            </h3>
                            <p style="margin: 0; color: rgba(255,255,255,0.9); font-size: 0.88rem; line-height: 1.4;">
                                Cetak langsung dokumen resmi A4: Capaian Al-Qur'an (Tahfidz & Tilawati), 8 Dimensi Profil Lulusan Kemendikdasmen, dan Nilai Eskul santri kelas binaan Anda.
                            </p>
                        </div>
                        <div style="display: flex; gap: 10px; flex-wrap: wrap; align-items: center;">
                            <a href="{{ route('academic-reports.print-all-kekhasan', ['class' => $homeroomClass]) }}" target="_blank" 
                               style="background: #ffffff; color: #065f46; padding: 10px 18px; border-radius: 12px; font-weight: 800; font-size: 0.86rem; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; box-shadow: 0 4px 14px rgba(0,0,0,0.15);">
                                <i class="fas fa-print"></i> Cetak Semua Rapor Kekhasan (A4)
                            </a>
                            <a href="{{ route('academic-reports.index', ['class' => $homeroomClass]) }}" 
                               style="background: rgba(255,255,255,0.2); color: white; padding: 10px 18px; border-radius: 12px; font-weight: 700; font-size: 0.86rem; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; border: 1px solid rgba(255,255,255,0.35);">
                                <i class="fas fa-table"></i> Kelola Rapor Kelas
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Hasil Ujian Munaqosah Siswa Kelas Binaan (Lanjut / Belum Lanjut) -->
                <div class="card" style="border-top: 5px solid #059669; border-radius: 20px; box-shadow: 0 4px 20px rgba(0,0,0,0.03); padding: 24px;">
                    <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 18px; flex-wrap: wrap; gap: 12px;">
                        <div>
                            <div style="display: inline-flex; align-items: center; gap: 8px; background: #ecfdf5; color: #047857; padding: 4px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 6px;">
                                <i class="fas fa-quran"></i> Evaluasi Dewan Munaqisy
                            </div>
                            <h3 style="font-size: 1.25rem; font-weight: 800; color: #0f172a; margin: 0; display: flex; align-items: center; gap: 10px;">
                                Hasil Ujian Munaqosah Siswa (Kelas {{ $homeroomClass }})
                            </h3>
                            <p style="margin: 4px 0 0 0; color: #64748b; font-size: 0.86rem;">
                                Informasi status kenaikan jilid Tilawati / juz Tahfidz dari penguji munaqisy untuk disampaikan ke orang tua siswa.
                            </p>
                        </div>
                        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                            <span style="background: #ecfdf5; color: #047857; border: 1px solid #a7f3d0; padding: 6px 12px; border-radius: 10px; font-size: 0.8rem; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;">
                                <i class="fas fa-check-circle"></i> {{ $homeroomMunaqosahStats['passed'] ?? 0 }} Lulus
                            </span>
                            @if(($homeroomMunaqosahStats['failed'] ?? 0) > 0)
                                <span style="background: #fef2f2; color: #b91c1c; border: 1px solid #fecaca; padding: 6px 12px; border-radius: 10px; font-size: 0.8rem; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;">
                                    <i class="fas fa-redo"></i> {{ $homeroomMunaqosahStats['failed'] ?? 0 }} Mengulang
                                </span>
                            @endif
                            @if(($homeroomMunaqosahStats['waiting'] ?? 0) > 0)
                                <span style="background: #eff6ff; color: #1d4ed8; border: 1px solid #bfdbfe; padding: 6px 12px; border-radius: 10px; font-size: 0.8rem; font-weight: 700; display: inline-flex; align-items: center; gap: 6px;">
                                    <i class="far fa-clock"></i> {{ $homeroomMunaqosahStats['waiting'] ?? 0 }} Antre Ujian
                                </span>
                            @endif
                        </div>
                    </div>

                    @if(!isset($homeroomMunaqosahResults) || $homeroomMunaqosahResults->isEmpty())
                        <div style="background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 14px; padding: 24px; text-align: center;">
                            <div style="width: 44px; height: 44px; border-radius: 50%; background: #e2e8f0; color: #64748b; display: flex; align-items: center; justify-content: center; margin: 0 auto 10px; font-size: 1.1rem;">
                                <i class="fas fa-inbox"></i>
                            </div>
                            <strong style="color: #334155; font-size: 0.92rem; display: block; margin-bottom: 4px;">Belum Ada Hasil Ujian Munaqosah</strong>
                            <p style="color: #64748b; font-size: 0.82rem; margin: 0;">Siswa kelas {{ $homeroomClass }} yang telah dinilai oleh dewan penguji akan otomatis tampil di sini beserta hasil nilai dan rekomendasinya.</p>
                        </div>
                    @else
                        <div style="display: flex; flex-direction: column; gap: 12px;">
                            @foreach($homeroomMunaqosahResults as $mRes)
                                @php
                                    $isPassed = $mRes->status === 'passed';
                                    $studentName = $mRes->student->name ?? 'Siswa';
                                    $cleanPhone = preg_replace('/[^0-9]/', '', $mRes->student->parent_phone ?? '');
                                    if (str_starts_with($cleanPhone, '0')) {
                                        $cleanPhone = '62' . substr($cleanPhone, 1);
                                    }
                                    
                                    $typeTxt = $mRes->type === 'tilawati' ? 'Tilawati Qur\'an' : 'Tahfidz Al-Qur\'an';
                                    $examinerName = $mRes->examinerUser->name ?? ($mRes->examiner->user->name ?? 'Dewan Munaqisy');
                                    $recomTxt = $mRes->recommendation ?? ($isPassed ? "Lanjut ke {$mRes->target_level}" : "Perlu muroja'ah {$mRes->current_level}");
                                    
                                    // WhatsApp template untuk orang tua dari Wali Kelas
                                    $waText = "Assalamu'alaikum Warahmatullahi Wabarakatuh Ayah/Bunda Ananda {$studentName} 🌸\n\n" .
                                              "Kami dari pihak Wali Kelas {$homeroomClass} SDIT AN NADZIR ingin menginformasikan hasil Ujian Munaqosah ananda:\n\n" .
                                              "• Nama Siswa: *{$studentName}* (Kelas {$homeroomClass})\n" .
                                              "• Bidang: *{$typeTxt}*\n" .
                                              "• Jenjang Diuji: *{$mRes->current_level}*\n" .
                                              "• Hasil Akhir: *" . ($isPassed ? "ALHAMDULILLAH LULUS 🌟" : "PERLU PEMANTAPAN / MENGULANG 📖") . "*\n" .
                                              "• Nilai: *{$mRes->final_score}* ({$mRes->predicate})\n" .
                                              "• Dewan Penguji: {$examinerName}\n" .
                                              "• Rekomendasi/Tindak Lanjut: {$recomTxt}\n" .
                                              ($mRes->examiner_notes ? "• Catatan Penguji: \"{$mRes->examiner_notes}\"\n" : "") .
                                              "\nTerima kasih atas bimbingan, muroja'ah, dan doa Ayah/Bunda di rumah. Semoga ananda senantiasa istiqomah dan cinta Al-Qur'an 🤲";
                                    $waEncoded = urlencode($waText);
                                @endphp
                                <div style="background: {{ $isPassed ? 'linear-gradient(135deg, #f0fdf4 0%, #ffffff 100%)' : 'linear-gradient(135deg, #fff5f5 0%, #ffffff 100%)' }}; border: 1px solid {{ $isPassed ? '#a7f3d0' : '#fecaca' }}; border-radius: 14px; padding: 16px 18px; box-shadow: 0 2px 8px rgba(0,0,0,0.02); display: flex; flex-direction: column; gap: 10px;">
                                    <div style="display: flex; justify-content: space-between; align-items: flex-start; gap: 10px; flex-wrap: wrap;">
                                        <div style="display: flex; gap: 12px; align-items: flex-start;">
                                            <div style="width: 42px; height: 42px; border-radius: 10px; background: {{ $isPassed ? '#dcfce7' : '#fee2e2' }}; color: {{ $isPassed ? '#059669' : '#dc2626' }}; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; flex-shrink: 0;">
                                                <i class="fas {{ $isPassed ? 'fa-check-circle' : 'fa-redo' }}"></i>
                                            </div>
                                            <div>
                                                <div style="display: flex; align-items: center; gap: 8px; flex-wrap: wrap;">
                                                    <strong style="color: #0f172a; font-size: 1rem;">{{ $studentName }}</strong>
                                                    <span style="background: {{ $mRes->type === 'tilawati' ? '#fef3c7' : '#e0f2fe' }}; color: {{ $mRes->type === 'tilawati' ? '#92400e' : '#0369a1' }}; font-size: 0.7rem; font-weight: 800; padding: 2px 8px; border-radius: 6px; text-transform: uppercase;">
                                                        {{ $mRes->type }}
                                                    </span>
                                                    <span style="background: {{ $isPassed ? '#10b981' : '#ef4444' }}; color: white; font-size: 0.72rem; font-weight: 800; padding: 2px 8px; border-radius: 6px;">
                                                        {{ $isPassed ? 'LULUS / LANJUT' : 'MENGULANG' }}
                                                    </span>
                                                </div>
                                                <div style="color: #475569; font-size: 0.84rem; margin-top: 3px;">
                                                    Jenjang: <strong style="color: #1e293b;">{{ $mRes->current_level }}</strong> 
                                                    @if($isPassed)
                                                        &rarr; <strong style="color: #059669;">Lanjut ke {{ $mRes->target_level }}</strong>
                                                    @else
                                                        &bull; <span style="color: #b91c1c; font-weight: 600;">Mengulang {{ $mRes->current_level }}</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>

                                        <div style="text-align: right;">
                                            <div style="font-size: 1.15rem; font-weight: 900; color: {{ $isPassed ? '#059669' : '#dc2626' }}; line-height: 1;">
                                                {{ $mRes->final_score ?? '-' }}
                                            </div>
                                            <span style="font-size: 0.74rem; font-weight: 700; color: #64748b; display: block; margin-top: 2px;">
                                                Predikat: <strong>{{ $mRes->predicate ?? '-' }}</strong>
                                            </span>
                                        </div>
                                    </div>

                                    <!-- Catatan / Rekomendasi Penguji -->
                                    <div style="background: rgba(255, 255, 255, 0.7); border: 1px solid {{ $isPassed ? '#d1fae5' : '#fee2e2' }}; border-radius: 10px; padding: 10px 12px; font-size: 0.82rem; color: #334155; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 8px;">
                                        <div>
                                            <span style="color: #64748b; font-weight: 600;">Penguji:</span> 
                                            <strong>{{ $examinerName }}</strong> • 
                                            <span style="color: #64748b;">Rekomendasi:</span> 
                                            <strong style="color: {{ $isPassed ? '#059669' : '#b91c1c' }};">{{ $recomTxt }}</strong>
                                            @if($mRes->examiner_notes)
                                                <div style="font-style: italic; color: #475569; margin-top: 2px;">
                                                    "{{ $mRes->examiner_notes }}"
                                                </div>
                                            @endif
                                        </div>
                                        <div style="font-size: 0.74rem; color: #94a3b8;">
                                            <i class="far fa-clock"></i> {{ $mRes->tested_at ? \Carbon\Carbon::parse($mRes->tested_at)->locale('id')->isoFormat('D MMM Y, HH:mm') : '-' }}
                                        </div>
                                    </div>

                                    <!-- Action Buttons untuk Wali Kelas -->
                                    <div style="display: flex; justify-content: flex-end; align-items: center; gap: 8px; border-top: 1px dashed {{ $isPassed ? '#d1fae5' : '#fee2e2' }}; padding-top: 8px; flex-wrap: wrap;">
                                        @if($cleanPhone)
                                            <a href="https://wa.me/{{ $cleanPhone }}?text={{ $waEncoded }}" target="_blank" 
                                               style="background: #25d366; color: white; padding: 6px 14px; border-radius: 8px; font-size: 0.78rem; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 2px 6px rgba(37, 211, 102, 0.3);">
                                                <i class="fab fa-whatsapp"></i> Kirim Hasil ke Ortu
                                            </a>
                                        @else
                                            <span style="font-size: 0.75rem; color: #94a3b8; font-style: italic;">
                                                <i class="fas fa-info-circle"></i> No WA Ortu Belum Diisi
                                            </span>
                                        @endif

                                        @if($isPassed)
                                            <a href="{{ route('munaqosah.print-certificate', $mRes->id) }}" target="_blank" 
                                               style="background: #047857; color: white; padding: 6px 14px; border-radius: 8px; font-size: 0.78rem; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 6px; box-shadow: 0 2px 6px rgba(4, 120, 87, 0.25);">
                                                <i class="fas fa-print"></i> Cetak Piagam Kelulusan
                                            </a>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Antrean Ujian Munaqosah Terjadwal (Kelas Binaan) -->
                @if(isset($homeroomUpcomingExams) && $homeroomUpcomingExams->isNotEmpty())
                    <div class="card" style="border-left: 5px solid #3b82f6; border-radius: 16px; padding: 18px 20px;">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px; flex-wrap: wrap; gap: 10px;">
                            <h4 style="margin: 0; font-size: 1.05rem; font-weight: 800; color: #1e3a8a; display: flex; align-items: center; gap: 8px;">
                                <i class="fas fa-user-clock" style="color: #3b82f6;"></i> Santri Terjadwal Ujian Munaqosah (Kelas {{ $homeroomClass }})
                            </h4>
                            <span style="background: #eff6ff; color: #1d4ed8; font-size: 0.75rem; font-weight: 700; padding: 3px 10px; border-radius: 12px;">
                                {{ $homeroomUpcomingExams->count() }} Santri Siap Diuji
                            </span>
                        </div>
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)); gap: 10px;">
                            @foreach($homeroomUpcomingExams as $upExam)
                                <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 10px 14px;">
                                    <strong style="color: #0f172a; font-size: 0.88rem; display: block;">{{ $upExam->student->name ?? 'Siswa' }}</strong>
                                    <div style="font-size: 0.78rem; color: #475569; margin-top: 2px;">
                                        {{ ucfirst($upExam->type) }}: <strong>{{ $upExam->current_level }}</strong> &rarr; {{ $upExam->target_level }}
                                    </div>
                                    <div style="font-size: 0.72rem; color: #64748b; margin-top: 4px;">
                                        <i class="far fa-calendar-alt"></i> {{ $upExam->exam_date ? \Carbon\Carbon::parse($upExam->exam_date)->locale('id')->isoFormat('D MMM Y') : 'Menunggu Jadwal' }}
                                        • Penguji: {{ $upExam->examinerUser->name ?? ($upExam->examiner->user->name ?? 'Munaqisy') }}
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Siswa Belum Memilih Eskul -->
                <div class="card" style="border-left: 5px solid #e74c3c;">
                    <h3 style="margin-bottom: 1rem; color: #c0392b; display: flex; justify-content: space-between; align-items: center; font-size: 1.15rem; font-weight: 700;">
                        <span><i class="fas fa-user-slash" style="margin-right: 10px;"></i> Belum Memilih Eskul (Kelas {{ $homeroomClass }})</span>
                        <span class="badge" style="background: #fde8e8; color: #e74c3c; font-size: 0.85rem; padding: 5px 12px; border-radius: 15px;">
                            {{ $homeroomUnregisteredCount }} Anak
                        </span>
                    </h3>
                    
                    @if($homeroomUnregisteredList->isEmpty())
                        <div style="background: #e0fbf0; color: #27ae60; padding: 15px; border-radius: 12px; text-align: center; font-weight: 600;">
                            <i class="fas fa-check-circle"></i> Luar biasa! Semua siswa kelas Anda sudah mendaftar ekskul.
                        </div>
                    @else
                        <p style="font-size: 0.85rem; color: #64748b; margin-top: 0; margin-bottom: 15px;">
                            Hubungi orang tua secara langsung melalui WhatsApp untuk mengingatkan pengisian pilihan eskul.
                        </p>
                        <div style="max-height: 250px; overflow-y: auto; display: flex; flex-direction: column; gap: 10px; padding-right: 5px;">
                            @foreach($homeroomUnregisteredList as $student)
                                <div style="display: flex; justify-content: space-between; align-items: center; padding: 10px 15px; background: #fff5f5; border: 1px solid #fed7d7; border-radius: 10px;">
                                    <div>
                                        <div style="font-weight: 700; color: #2d3748; font-size: 0.95rem;">{{ $student->name }}</div>
                                        <div style="font-size: 0.8rem; color: #718096; margin-top: 2px;">
                                            <i class="fas fa-phone-alt"></i> Ortu: {{ $student->parent_phone ?? 'Belum ada nomor WA' }}
                                        </div>
                                    </div>
                                    <div>
                                        @if($student->parent_phone)
                                            @php
                                                $phoneClean = preg_replace('/[^0-9]/', '', $student->parent_phone);
                                                if (str_starts_with($phoneClean, '0')) {
                                                    $phoneClean = '62' . substr($phoneClean, 1);
                                                }
                                                $waMsg = urlencode("Assalamu'alaikum wr. wb. Halo Bapak/Ibu wali murid dari Ananda " . $student->name . ", kami menginfokan bahwa Ananda belum memilih kegiatan ekstrakurikuler di sekolah untuk semester ini. Silakan segera mengisi formulir pendaftaran eskul melalui tautan berikut ya: " . route('pilihan-eskul.form') . ". Terima kasih.");
                                            @endphp
                                            <a href="https://wa.me/{{ $phoneClean }}?text={{ $waMsg }}" target="_blank" class="btn-action-header btn-green" style="font-size: 0.8rem; padding: 6px 12px; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; border-radius: 6px;">
                                                <i class="fab fa-whatsapp"></i> Hubungi
                                            </a>
                                        @else
                                            <span style="font-size: 0.75rem; color: #a0aec0; font-style: italic;">No WA Kosong</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <!-- Sebaran Eskul Kelas Binaan -->
                <div class="card">
                    <h3 style="margin-bottom: 1.2rem; font-size: 1.15rem; font-weight: 700; color: #2c3e50;"><i class="fas fa-chart-pie" style="color: #3498db; margin-right: 10px;"></i> Sebaran Pilihan Eskul (Kelas {{ $homeroomClass }})</h3>
                    @if($homeroomEskulDistribution->isEmpty())
                        <div style="text-align: center; color: #999; padding: 1.5rem; background: #fafafa; border-radius: 12px;">Belum ada siswa yang mendaftar eskul.</div>
                    @else
                        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(180px, 1fr)); gap: 12px;">
                            @foreach($homeroomEskulDistribution as $dist)
                                <div style="padding: 12px 15px; border: 1px solid #e2e8f0; border-radius: 12px; background: #f8fafc; display: flex; justify-content: space-between; align-items: center;">
                                    <span style="font-weight: 600; color: #334155; font-size: 0.9rem;">{{ $dist->name }}</span>
                                    <span style="background: #3498db; color: white; width: 28px; height: 28px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; font-size: 0.85rem; flex-shrink: 0;">
                                        {{ $dist->total }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        @endif

        
        <!-- Announcements (Internal Chat) -->
        @if(Auth::user()->role !== 'curriculum' && isset($announcements) && count($announcements) > 0)
        <div class="card" style="background: #f8fafc; border: 1px solid #e2e8f0;">
            <h3 style="margin-bottom: 1.5rem; display: flex; justify-content: space-between; align-items: center;">
                <span><i class="fas fa-bullhorn" style="color: #7367f0; margin-right: 10px;"></i> Pengumuman Terbaru</span>
                @if(Auth::user()->role == 'admin')
                    <a href="{{ route('announcements.index') }}" style="font-size: 0.75rem; color: #7367f0; text-decoration: none;">Kelola <i class="fas fa-chevron-right"></i></a>
                @endif
            </h3>
            <div style="display: flex; flex-direction: column; gap: 12px;">
                @foreach($announcements as $ann)
                <div style="padding: 15px; border-radius: 12px; background: white; box-shadow: 0 2px 5px rgba(0,0,0,0.02); border-left: 4px solid {{ $ann->type == 'info' ? '#3b82f6' : ($ann->type == 'warning' ? '#f59e0b' : ($ann->type == 'success' ? '#10b981' : '#7367f0')) }}">
                    <div style="font-weight: 700; color: #1e293b; font-size: 0.95rem; margin-bottom: 5px;">{{ $ann->title }}</div>
                    <div style="font-size: 0.85rem; color: #475569; line-height: 1.5;">{{ Str::limit($ann->content, 150) }}</div>
                    <div style="margin-top: 8px; font-size: 0.75rem; color: #94a3b8; display: flex; justify-content: space-between;">
                        <span><i class="fas fa-user-edit"></i> {{ $ann->user->name }}</span>
                        <span><i class="fas fa-clock"></i> {{ $ann->created_at->diffForHumans() }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Recent Activity Feed -->
        @if(!in_array(Auth::user()->role, ['curriculum', 'teacher']) && isset($recentActivities) && count($recentActivities) > 0)
        <div class="card">
            <h3 style="margin-bottom: 1.5rem;"><i class="fas fa-history" style="color: #10b981; margin-right: 10px;"></i> Aktivitas Terbaru</h3>
            <div style="display: flex; flex-direction: column; gap: 15px;">
                @foreach($recentActivities as $activity)
                <div style="display: flex; gap: 15px; align-items: center; padding-bottom: 15px; border-bottom: 1px solid #f0f0f0;">
                    <div style="width: 35px; height: 35px; background: #ecfdf5; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #10b981; font-size: 0.9rem;">
                        <i class="fas fa-check"></i>
                    </div>
                    <div style="flex: 1;">
                        <div style="font-weight: 500; font-size: 0.95rem;">
                            <span style="color: #064e3b;">{{ $activity->student->name ?? 'Siswa' }}</span>
                            <span style="color: #999; font-weight: 400;">hadir di</span>
                            <span style="color: #059669;">{{ $activity->eskul->name ?? 'Eskul' }}</span>
                        </div>
                        <div style="font-size: 0.8rem; color: #aaa; margin-top: 3px;">
                            {{ $activity->created_at->diffForHumans() }}
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        @if(!in_array(Auth::user()->role, ['curriculum', 'teacher']))
        <!-- Grade Stats -->
        <div class="card">
            <h3 style="margin-bottom: 1.5rem;">Statistik Kelas & Rombel</h3>
            <table style="margin-top: 0;">
                <thead>
                    <tr>
                        <th width="30%">Tingkat Kelas</th>
                        <th width="30%">Jumlah Rombel</th>
                        <th width="40%">Total Siswa</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($gradeStatistics ?? [] as $stat)
                    <tr>
                        <td><strong>Kelas {{ $stat['grade'] }}</strong></td>
                        <td>
                            <span class="badge" style="background: #ecfdf5; color: #059669; font-size: 0.9rem; padding: 5px 12px; border-radius: 15px;">
                                {{ $stat['rombel_count'] }} Rombel
                            </span>
                             <div style="font-size: 0.8rem; color: #999; margin-top: 5px;">
                                @foreach($stat['classes'] as $cls)
                                    {{ $cls }}{{ !$loop->last ? ',' : '' }}
                                @endforeach
                            </div>
                        </td>
                        <td style="font-size: 1.1rem; font-weight: 600; color: #064e3b;">
                            {{ $stat['total_students'] }} <span style="font-size: 0.9rem; font-weight: 400; color: #888;">Siswa</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3" style="text-align: center; color: #999; padding: 2rem;">Belum ada data kelas yang terdaftar.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @endif
    </div>


    <!-- Right Column (Stats & Quick Links) -->
    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
        
        <!-- Top Participating Classes -->
        @if(!in_array(Auth::user()->role, ['curriculum', 'teacher']) && isset($topClasses) && count($topClasses) > 0)
        <div class="card">
            <h3 style="margin-bottom: 1rem; font-size: 1.1rem; display: flex; align-items: center;">
                <i class="fas fa-trophy" style="color: #f1c40f; margin-right: 10px;"></i> Kelas Teraktif
            </h3>
            <div style="display: flex; flex-direction: column; gap: 10px;">
                @foreach($topClasses as $index => $classStats)
                <div style="display: flex; align-items: center; justify-content: space-between; padding: 10px; background: #fffbe7; border-radius: 10px; border: 1px solid #f9e79f;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <span style="font-weight: 700; color: #d4ac0d; width: 20px;">#{{ $index + 1 }}</span>
                        <span style="font-weight: 600;">Kelas {{ $classStats->class }}</span>
                    </div>
                    <span style="background: white; padding: 2px 8px; border-radius: 10px; font-size: 0.85rem; font-weight: 600; color: #d4ac0d;">
                        {{ $classStats->total }} Siswa
                    </span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        @if(!in_array(Auth::user()->role, ['curriculum', 'teacher']))
        <!-- Kategori Eskul Diminati -->
        <div class="card" style="background: white; border-radius: 20px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); padding: 25px;">
            <h3 style="margin-bottom: 1.5rem; font-size: 1.1rem; display: flex; align-items: center; gap: 10px; color: #2c3e50;">
                <i class="fas fa-shapes" style="color: #7367f0;"></i> Minat Kategori Eskul
            </h3>
            <div style="display: flex; flex-direction: column; gap: 15px;">
                @php
                    $totalParticipants = array_sum($categoryCounts ?? []);
                @endphp
                
                @foreach($categoryCounts ?? [] as $category => $count)
                    @php
                        $percentage = $totalParticipants > 0 ? round(($count / $totalParticipants) * 100) : 0;
                        $icon = match($category) {
                            'Olahraga' => 'fa-basketball-ball',
                            'Sains' => 'fa-flask',
                            'Bahasa' => 'fa-language',
                            'Seni' => 'fa-palette',
                            default => 'fa-shapes'
                        };
                        $color = match($category) {
                            'Olahraga' => '#ff7e5f',
                            'Sains' => '#00cdac',
                            'Bahasa' => '#5381ff',
                            'Seni' => '#ff416c',
                            default => '#94a3b8'
                        };
                        $bg = match($category) {
                            'Olahraga' => '#fff0ec',
                            'Sains' => '#e6fbf7',
                            'Bahasa' => '#eef2ff',
                            'Seni' => '#ffebee',
                            default => '#f1f5f9'
                        };
                    @endphp
                    <div>
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px;">
                            <div style="display: flex; align-items: center; gap: 10px;">
                                <div style="width: 32px; height: 32px; background: {{ $bg }}; color: {{ $color }}; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 0.95rem;">
                                    <i class="fas {{ $icon }}"></i>
                                </div>
                                <span style="font-weight: 600; color: #34495e; font-size: 0.95rem;">{{ $category }}</span>
                            </div>
                            <span style="font-size: 0.9rem; font-weight: 700; color: #2c3e50;">
                                {{ $count }} <span style="font-weight: 400; color: #888; font-size: 0.8rem;">Siswa ({{ $percentage }}%)</span>
                            </span>
                        </div>
                        <div style="width: 100%; height: 8px; background: #f1f5f9; border-radius: 4px; overflow: hidden;">
                            <div style="width: {{ $percentage }}%; height: 100%; background: {{ $color }}; border-radius: 4px;"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        @endif



        <div class="card">
            <h3 style="margin-bottom: 1rem;">Aksi Cepat</h3>
            <div style="display: flex; flex-direction: column; gap: 10px;">
                @if(auth()->user()->role == 'admin')
                <a href="{{ route('reports.index') }}" style="padding: 15px; background: #f9f9f9; border-radius: 12px; text-decoration: none; color: #333; display: flex; align-items: center; justify-content: space-between; transition: 0.2s;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-file-alt" style="color: #ff7eb3;"></i> Cetak Laporan
                    </div>
                    <i class="fas fa-arrow-right" style="color: #ccc;"></i>
                </a>
                <a href="{{ route('eskuls.index') }}" style="padding: 15px; background: #f9f9f9; border-radius: 12px; text-decoration: none; color: #333; display: flex; align-items: center; justify-content: space-between; transition: 0.2s;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-list" style="color: #5381ff;"></i> Lihat Eskul
                    </div>
                    <i class="fas fa-arrow-right" style="color: #ccc;"></i>
                </a>
                <!-- Pintasan Absensi Guru - Admin -->
                <a href="{{ route('teacher-attendance.index') }}" style="padding: 15px; background: linear-gradient(135deg, #fff1f2 0%, #ffe4e6 100%); border: 1.5px solid #fecdd3; border-radius: 12px; text-decoration: none; color: #9f1239; display: flex; align-items: center; justify-content: space-between; transition: 0.2s;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="width: 30px; height: 30px; border-radius: 8px; background: #f43f5e; color: white; display: flex; align-items: center; justify-content: center; font-size: 0.85rem; flex-shrink: 0;">
                            <i class="fas fa-user-clock"></i>
                        </div>
                        <div>
                            <div style="font-weight: 700; font-size: 0.92rem;">Absensi Guru Hari Ini</div>
                            <div style="font-size: 0.74rem; color: #be123c; font-weight: 500;">
                                {{ $teacherAttendancePresent ?? 0 }} / {{ $registeredTeacherAccounts ?? 0 }} Hadir
                            </div>
                        </div>
                    </div>
                    <i class="fas fa-arrow-right" style="color: #fda4af;"></i>
                </a>
                @elseif(auth()->user()->role == 'headmaster')
                <!-- Pintasan Kepala Sekolah -->
                <a href="{{ route('teacher-attendance.index') }}" style="padding: 15px; background: linear-gradient(135deg, #fff1f2 0%, #ffe4e6 100%); border: 1.5px solid #fecdd3; border-radius: 12px; text-decoration: none; color: #9f1239; display: flex; align-items: center; justify-content: space-between; transition: 0.2s;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <div style="width: 30px; height: 30px; border-radius: 8px; background: #f43f5e; color: white; display: flex; align-items: center; justify-content: center; font-size: 0.85rem; flex-shrink: 0;">
                            <i class="fas fa-user-clock"></i>
                        </div>
                        <div>
                            <div style="font-weight: 700; font-size: 0.92rem;">Absensi Guru Hari Ini</div>
                            <div style="font-size: 0.74rem; color: #be123c; font-weight: 500;">
                                {{ $teacherAttendancePresent ?? 0 }} / {{ $registeredTeacherAccounts ?? 0 }} Hadir
                            </div>
                        </div>
                    </div>
                    <i class="fas fa-arrow-right" style="color: #fda4af;"></i>
                </a>
                <a href="{{ route('reports.index') }}" style="padding: 15px; background: #f9f9f9; border-radius: 12px; text-decoration: none; color: #333; display: flex; align-items: center; justify-content: space-between; transition: 0.2s;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-file-alt" style="color: #ff7eb3;"></i> Cetak Laporan
                    </div>
                    <i class="fas fa-arrow-right" style="color: #ccc;"></i>
                </a>
                @elseif(auth()->user()->role == 'teacher')
                <!-- Pintasan Guru: Absensi Diri Sendiri -->
                @php
                    $myTodayAttendance = \App\Models\TeacherAttendance::where('user_id', auth()->id())
                        ->where('date', now()->toDateString())
                        ->first();
                @endphp
                <a href="{{ route('teacher-attendance.index') }}" style="padding: 15px; background: {{ $myTodayAttendance ? 'linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%)' : 'linear-gradient(135deg, #fff1f2 0%, #ffe4e6 100%)' }}; border: 1.5px solid {{ $myTodayAttendance ? '#6ee7b7' : '#fecdd3' }}; border-radius: 12px; text-decoration: none; color: {{ $myTodayAttendance ? '#065f46' : '#9f1239' }}; display: flex; align-items: center; justify-content: space-between; transition: 0.2s;">
                    <div style="display: flex; align-items: center; gap: 12px;">
                        <div style="width: 36px; height: 36px; border-radius: 10px; background: {{ $myTodayAttendance ? '#10b981' : '#f43f5e' }}; color: white; display: flex; align-items: center; justify-content: center; font-size: 1rem; flex-shrink: 0; box-shadow: 0 4px 10px {{ $myTodayAttendance ? 'rgba(16,185,129,0.3)' : 'rgba(244,63,94,0.3)' }};">
                            <i class="fas fa-{{ $myTodayAttendance ? 'check-circle' : 'fingerprint' }}"></i>
                        </div>
                        <div>
                            <div style="font-weight: 700; font-size: 0.95rem;">Absensi Saya Hari Ini</div>
                            <div style="font-size: 0.75rem; font-weight: 600; margin-top: 1px;">
                                @if($myTodayAttendance)
                                    <span style="color: #059669;"><i class="fas fa-check"></i> Sudah Absen — {{ ucfirst($myTodayAttendance->status) }}</span>
                                @else
                                    <span style="color: #be123c;"><i class="fas fa-exclamation-circle"></i> Belum Absen Hari Ini</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    <i class="fas fa-arrow-right" style="color: {{ $myTodayAttendance ? '#6ee7b7' : '#fda4af' }};"></i>
                </a>
                @elseif(auth()->user()->role == 'curriculum')
                <a href="{{ route('academic-reports.index') }}" style="padding: 15px; background: #f0f9ff; border-radius: 12px; text-decoration: none; color: #0369a1; display: flex; align-items: center; justify-content: space-between; transition: 0.2s;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-file-invoice" style="color: #0284c7;"></i> Raport Akademik
                    </div>
                    <i class="fas fa-arrow-right" style="color: #bae6fd;"></i>
                </a>
                <a href="{{ route('mentoring.management') }}" style="padding: 15px; background: #ecfdf5; border-radius: 12px; text-decoration: none; color: #065f46; display: flex; align-items: center; justify-content: space-between; transition: 0.2s;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-quran" style="color: #059669;"></i> Kelompok Qur'an
                    </div>
                    <i class="fas fa-arrow-right" style="color: #a7f3d0;"></i>
                </a>
                <a href="{{ route('subjects.index') }}" style="padding: 15px; background: #f5f3ff; border-radius: 12px; text-decoration: none; color: #5b21b6; display: flex; align-items: center; justify-content: space-between; transition: 0.2s;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-book" style="color: #7c3aed;"></i> Mata Pelajaran
                    </div>
                    <i class="fas fa-arrow-right" style="color: #ddd6fe;"></i>
                </a>
                <a href="{{ route('reports.index') }}" style="padding: 15px; background: #fffbeb; border-radius: 12px; text-decoration: none; color: #92400e; display: flex; align-items: center; justify-content: space-between; transition: 0.2s;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-chart-bar" style="color: #d97706;"></i> Laporan Rekap Nilai
                    </div>
                    <i class="fas fa-arrow-right" style="color: #fed7aa;"></i>
                </a>
                @endif
                
                @if(auth()->user()->role !== 'curriculum')
                <!-- Share Form Button -->
                <button onclick="document.getElementById('shareModal').style.display='flex'; generateQRCode();" style="border:none; cursor: pointer; padding: 15px; background: #e0f2fe; border: 1px dashed #3498db; border-radius: 12px; text-decoration: none; color: #0c4a6e; display: flex; align-items: center; justify-content: space-between; transition: 0.2s; width: 100%; font-size: 1rem; text-align: left;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-share-alt" style="color: #0284c7;"></i> Bagikan Formulir
                    </div>
                    <i class="fas fa-chevron-right" style="color: #7dd3fc;"></i>
                </button>
                
                <!-- Share Prestasi Button -->
                <button onclick="document.getElementById('sharePrestasiModal').style.display='flex'; generatePrestasiQRCode();" style="border:none; cursor: pointer; padding: 15px; background: #ecfdf5; border: 1px dashed #2ecc71; border-radius: 12px; text-decoration: none; color: #064e3b; display: flex; align-items: center; justify-content: space-between; transition: 0.2s; width: 100%; font-size: 1rem; text-align: left;">
                    <div style="display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-trophy" style="color: #10b981;"></i> Link Prestasi
                    </div>
                    <i class="fas fa-chevron-right" style="color: #6ee7b7;"></i>
                </button>
                @endif
            </div>
        </div>
    
    </div>
</div>
@endif

<!-- Share Modal (Formulir) -->
<div id="shareModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center; backdrop-filter: blur(5px);">
    <div style="background: white; width: 450px; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); text-align: center; position: relative; animation: fadeIn 0.3s;">
        <button onclick="document.getElementById('shareModal').style.display='none'" style="position: absolute; top: 15px; right: 15px; background: none; border: none; font-size: 1.2rem; cursor: pointer; color: #999;">&times;</button>
        
        <h3 style="margin-bottom: 20px; font-weight: 700;">Bagikan Formulir</h3>
        
        <div style="margin-bottom: 20px; display: flex; justify-content: center;">
            <canvas id="qr-code"></canvas>
        </div>

        <div style="background: #f8f9fa; padding: 15px; border-radius: 12px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; border: 1px solid #eee;">
            <input type="text" value="{{ route('pilihan-eskul.form') }}" id="formUrl" readonly style="width: 100%; border: none; background: transparent; color: #555; outline: none; font-family: monospace;">
            <button onclick="copyToClipboard('formUrl')" style="background: white; border: 1px solid #ddd; padding: 5px 10px; border-radius: 8px; cursor: pointer; color: #555; font-size: 0.9rem;" title="Salin Link">
                <i class="fas fa-copy"></i>
            </button>
        </div>

        <div style="display: flex; gap: 10px; justify-content: center;">
            <a href="{{ route('pilihan-eskul.form') }}" target="_blank" class="btn-submit" style="background: #3498db; width: auto; font-size: 0.9rem;">
                <i class="fas fa-external-link-alt"></i> Buka
            </a>
            <a href="https://wa.me/?text=Silakan%20isi%20Formulir%20Pilihan%20Eskul%20SDIT%20AN%20NADZIR%20melalui%20link%20berikut:%20{{ route('pilihan-eskul.form') }}" target="_blank" class="btn-submit" style="background: #25D366; width: auto; font-size: 0.9rem;">
                <i class="fab fa-whatsapp"></i> WhatsApp
            </a>
        </div>
    </div>
</div>

<!-- Share Modal (Prestasi) -->
<div id="sharePrestasiModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center; backdrop-filter: blur(5px);">
    <div style="background: white; width: 450px; padding: 30px; border-radius: 20px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); text-align: center; position: relative; animation: fadeIn 0.3s;">
        <button onclick="document.getElementById('sharePrestasiModal').style.display='none'" style="position: absolute; top: 15px; right: 15px; background: none; border: none; font-size: 1.2rem; cursor: pointer; color: #999;">&times;</button>
        
        <h3 style="margin-bottom: 20px; font-weight: 700;">Bagikan Link Prestasi</h3>
        
        <div style="margin-bottom: 20px; display: flex; justify-content: center;">
            <canvas id="qr-code-prestasi"></canvas>
        </div>

        <div style="background: #f8f9fa; padding: 15px; border-radius: 12px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; border: 1px solid #eee;">
            <input type="text" value="{{ route('student-status.index') }}" id="prestasiUrl" readonly style="width: 100%; border: none; background: transparent; color: #555; outline: none; font-family: monospace;">
            <button onclick="copyToClipboard('prestasiUrl')" style="background: white; border: 1px solid #ddd; padding: 5px 10px; border-radius: 8px; cursor: pointer; color: #555; font-size: 0.9rem;" title="Salin Link">
                <i class="fas fa-copy"></i>
            </button>
        </div>

        <div style="display: flex; gap: 10px; justify-content: center;">
            <a href="{{ route('student-status.index') }}" target="_blank" class="btn-submit" style="background: #10b981; width: auto; font-size: 0.9rem;">
                <i class="fas fa-external-link-alt"></i> Buka
            </a>
            <a href="https://wa.me/?text=Cek%20Prestasi%20dan%20Status%20Eskul%20Siswa%20SDIT%20AN%20NADZIR%20di%20sini:%20{{ route('student-status.index') }}" target="_blank" class="btn-submit" style="background: #25D366; width: auto; font-size: 0.9rem;">
                <i class="fab fa-whatsapp"></i> WhatsApp
            </a>
        </div>
    </div>
</div>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/qrious/4.0.2/qrious.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // --- Eskul Popularity Chart ---
        const elEskul = document.getElementById('eskulChart');
        if (elEskul) {
            const ctxEskul = elEskul.getContext('2d');
            new Chart(ctxEskul, {
                type: 'bar',
                data: {
                    labels: {!! json_encode($chartEskulLabels ?? []) !!},
                    datasets: [{
                        label: 'Jumlah Siswa',
                        data: {!! json_encode($chartEskulData ?? []) !!},
                        backgroundColor: [
                            'rgba(99, 102, 241, 0.85)',   // Indigo
                            'rgba(16, 185, 129, 0.85)',  // Emerald
                            'rgba(245, 158, 11, 0.85)',   // Amber
                            'rgba(239, 68, 68, 0.85)',    // Rose
                            'rgba(168, 85, 247, 0.85)'    // Purple
                        ],
                        borderColor: 'transparent',
                        borderWidth: 1,
                        borderRadius: 8,
                        barPercentage: 0.5,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: 'rgba(15, 23, 42, 0.9)',
                            padding: 12,
                            cornerRadius: 10,
                            bodyFont: { family: 'Inter, sans-serif', size: 12 }
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: '#f1f5f9' },
                            ticks: { stepSize: 1, font: { family: 'Inter, sans-serif', size: 11 } }
                        },
                        x: {
                            grid: { display: false },
                            ticks: { font: { family: 'Inter, sans-serif', size: 11 } }
                        }
                    }
                }
            });
        }

        // --- Attendance Chart ---
        const elAtt = document.getElementById('attendanceChart');
        if (elAtt) {
            const ctxAtt = elAtt.getContext('2d');
            new Chart(ctxAtt, {
                type: 'doughnut',
                data: {
                    labels: ['Hadir', 'Sakit', 'Izin', 'Alpa'],
                    datasets: [{
                        data: {!! json_encode($chartAttendanceData ?? []) !!},
                        backgroundColor: [
                            '#10b981', // Emerald
                            '#f59e0b', // Amber
                            '#3b82f6', // Blue
                            '#ef4444'  // Red
                        ],
                        borderWidth: 0,
                        hoverOffset: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '75%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { usePointStyle: true, boxWidth: 8, padding: 15, font: { family: 'Inter, sans-serif', size: 11 } }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(15, 23, 42, 0.9)',
                            padding: 12,
                            cornerRadius: 10
                        }
                    }
                }
            });
        }

        // --- Category Chart ---
        const elCat = document.getElementById('categoryChart');
        if (elCat) {
            const ctxCat = elCat.getContext('2d');
            new Chart(ctxCat, {
                type: 'polarArea',
                data: {
                    labels: {!! json_encode(array_keys($categoryCounts ?? [])) !!},
                    datasets: [{
                        data: {!! json_encode(array_values($categoryCounts ?? [])) !!},
                        backgroundColor: [
                            'rgba(251, 113, 133, 0.75)',  // Rose/Olahraga
                            'rgba(52, 211, 153, 0.75)',   // Emerald/Sains
                            'rgba(96, 165, 250, 0.75)',   // Blue/Bahasa
                            'rgba(251, 191, 36, 0.75)',   // Amber/Seni
                            'rgba(156, 163, 175, 0.75)'   // Gray/Lainnya
                        ],
                        borderWidth: 1,
                        borderColor: '#ffffff'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { usePointStyle: true, boxWidth: 8, padding: 15, font: { family: 'Inter, sans-serif', size: 11 } }
                        },
                        tooltip: {
                            backgroundColor: 'rgba(15, 23, 42, 0.9)',
                            padding: 12,
                            cornerRadius: 10
                        }
                    },
                    scales: {
                        r: {
                            ticks: { display: false },
                            grid: { color: '#f1f5f9' }
                        }
                    }
                }
            });
        }
    });
</script>

<script>
    function copyToClipboard(elementId) {
        var copyText = document.getElementById(elementId);
        copyText.select();
        copyText.setSelectionRange(0, 99999); 
        navigator.clipboard.writeText(copyText.value);
        
        // Visual feedback
        var btn = event.currentTarget;
        var original = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-check" style="color: #2ecc71;"></i>';
        setTimeout(function(){ btn.innerHTML = original; }, 2000);
    }

    function generateQRCode() {
        var qr = new QRious({
          element: document.getElementById('qr-code'),
          value: '{{ route('pilihan-eskul.form') }}',
          size: 150,
          level: 'H'
        });
    }

    function generatePrestasiQRCode() {
        var qr = new QRious({
          element: document.getElementById('qr-code-prestasi'),
          value: '{{ route('student-status.index') }}',
          size: 150,
          level: 'H'
        });
    }

    // Digital Clock & Greeting
    setInterval(() => {
        const now = new Date();
        const timeString = now.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        const desktopClock = document.getElementById('clock');
        if (desktopClock) desktopClock.innerText = timeString;
        
        document.querySelectorAll('.live-clock-text').forEach(el => {
            el.innerText = timeString;
        });
        
        const hour = now.getHours();
        let greeting = 'Selamat Datang';
        if (hour >= 5 && hour < 12) greeting = 'Selamat Pagi';
        else if (hour >= 12 && hour < 15) greeting = 'Selamat Siang';
        else if (hour >= 15 && hour < 18) greeting = 'Selamat Sore';
        else greeting = 'Selamat Malam';
        
        if(document.getElementById('greeting')) document.getElementById('greeting').innerText = greeting;
    }, 1000);

    // Multi-Duty Switcher Function
    function filterDutyDashboard(duty, btn) {
        const buttons = document.querySelectorAll('.duty-switcher-btn');
        buttons.forEach(b => {
            b.classList.remove('active');
            b.style.background = '#f8fafc';
            b.style.color = '#475569';
            b.style.borderColor = '#e2e8f0';
        });

        if (btn) {
            btn.classList.add('active');
            btn.style.background = '#3b82f6';
            btn.style.color = '#ffffff';
            btn.style.borderColor = '#3b82f6';
        }

        // Filter Teacher Stat Cards
        const statCards = document.querySelectorAll('.teacher-stat-card');
        statCards.forEach(card => {
            if (duty === 'all' || card.getAttribute('data-duty') === duty) {
                card.style.display = 'block';
            } else {
                card.style.display = 'none';
            }
        });

        // Filter Duty Blocks
        const dutyBlocks = document.querySelectorAll('.duty-block');
        dutyBlocks.forEach(block => {
            if (duty === 'all' || block.getAttribute('data-duty') === duty) {
                block.style.display = 'block';
            } else {
                block.style.display = 'none';
            }
        });
    }

    // Dashboard Quick Promote Modal Functions
    function openDashboardPromoteModal(id, studentName, type, targetLevel) {
        document.getElementById('dash_promote_student_name').textContent = studentName;
        document.getElementById('dash_promote_target_level').textContent = targetLevel;
        document.getElementById('dashboardPromoteForm').action = '/munaqosah/' + id + '/promote';
        
        const select = document.getElementById('dash_target_group_select');
        for (let opt of select.options) {
            if (!opt.value) continue;
            const optType = opt.getAttribute('data-type');
            const optTarget = opt.getAttribute('data-target') || '';
            if (optType === type) {
                opt.style.display = '';
                if (targetLevel && optTarget.toLowerCase().includes(targetLevel.toLowerCase())) {
                    opt.selected = true;
                }
            } else {
                opt.style.display = 'none';
            }
        }
        document.getElementById('dashboardPromoteModal').style.display = 'flex';
    }

    function closeDashboardPromoteModal() {
        document.getElementById('dashboardPromoteModal').style.display = 'none';
    }
</script>

{{-- MODAL PINDAH KELOMPOK DARI DASHBOARD --}}
<div id="dashboardPromoteModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(15, 23, 42, 0.7); z-index: 9999; justify-content: center; align-items: center; padding: 20px; backdrop-filter: blur(4px);">
    <div style="background: white; border-radius: 20px; max-width: 520px; width: 100%; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.25); overflow: hidden; animation: fadeIn 0.25s ease-out;">
        <div style="background: linear-gradient(135deg, #059669 0%, #10b981 100%); color: white; padding: 20px 24px; display: flex; justify-content: space-between; align-items: center;">
            <h3 style="margin: 0; font-size: 1.15rem; font-weight: 800; display: flex; align-items: center; gap: 8px;">
                <i class="fas fa-user-check"></i> Pindahkan Kelompok Santri Lulus
            </h3>
            <button type="button" onclick="closeDashboardPromoteModal()" style="background: none; border: none; color: white; font-size: 1.4rem; cursor: pointer;">&times;</button>
        </div>
        <form id="dashboardPromoteForm" method="POST" style="padding: 24px;">
            @csrf
            <div style="background: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 12px; padding: 14px; margin-bottom: 18px;">
                <div style="font-size: 0.82rem; color: #166534; font-weight: 700; margin-bottom: 2px;">Siswa Lulus Munaqosah:</div>
                <div id="dash_promote_student_name" style="font-size: 1.05rem; font-weight: 900; color: #0f172a; margin-bottom: 6px;"></div>
                <div style="font-size: 0.82rem; color: #166534;">
                    Rekomendasi Jenjang Lanjutan: <strong id="dash_promote_target_level" style="color: #047857; text-decoration: underline;"></strong>
                </div>
            </div>

            <div style="margin-bottom: 18px;">
                <label style="display: block; font-weight: 700; font-size: 0.86rem; color: #334155; margin-bottom: 8px;">
                    Pilih Kelompok Baru Tujuan Siswa <span style="color: #ef4444;">*</span>
                </label>
                <select name="target_group_id" id="dash_target_group_select" required style="width: 100%; padding: 11px 14px; border-radius: 12px; border: 1.5px solid #10b981; font-size: 0.9rem; font-weight: 600; color: #0f172a; background: #f8fafc;">
                    <option value="">-- Pilih Kelompok Mentoring --</option>
                    @if(isset($allMentoringGroups))
                        @foreach($allMentoringGroups as $grp)
                            <option value="{{ $grp->id }}" data-type="{{ $grp->type }}" data-target="{{ $grp->target_level }}">
                                [{{ strtoupper($grp->type) }}] {{ $grp->name }} • Target: {{ $grp->target_level ?? 'Umum' }} (Mentor: {{ $grp->mentor_name ?? '-' }})
                            </option>
                        @endforeach
                    @endif
                </select>
                <small style="display: block; color: #64748b; font-size: 0.78rem; margin-top: 6px;">
                    Siswa otomatis akan dilepaskan dari kelompok sebelumnya dan didaftarkan pada kelompok baru di atas.
                </small>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 10px; border-top: 1px solid #e2e8f0; padding-top: 16px;">
                <button type="button" onclick="closeDashboardPromoteModal()" style="padding: 9px 16px; border-radius: 10px; border: 1px solid #cbd5e1; background: #f8fafc; font-weight: 700; cursor: pointer;">Batal</button>
                <button type="submit" style="padding: 9px 22px; border-radius: 10px; border: none; background: #059669; color: white; font-weight: 800; cursor: pointer; box-shadow: 0 4px 12px rgba(5, 150, 105, 0.3);">
                    <i class="fas fa-check-circle"></i> Pindahkan Siswa Sekarang
                </button>
            </div>
        </form>
    </div>
</div>

@endsection
