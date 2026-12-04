@extends('layouts.app')

@section('title', 'Pembinaan Tilawati - ' . $activeGroup->name)
@section('page-title', 'Pembinaan Tilawati')

@push('styles')
<style>
    .tw-wrap {
        max-width: 1180px;
        margin: 0 auto;
        padding-bottom: 40px;
    }
    .tw-hero {
        background: linear-gradient(135deg, #065f46 0%, #047857 55%, #0d9488 100%);
        border-radius: 20px;
        padding: 20px 24px;
        color: white;
        margin-bottom: 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        box-shadow: 0 10px 26px rgba(4, 120, 87, 0.22);
    }
    .tw-group-pills {
        display: flex;
        gap: 8px;
        flex-wrap: wrap;
        margin-bottom: 14px;
    }
    .tw-group-pill {
        padding: 8px 14px;
        border-radius: 12px;
        font-size: 0.84rem;
        font-weight: 700;
        text-decoration: none;
        border: 1.5px solid #cbd5e1;
        background: white;
        color: #334155;
        display: inline-flex;
        align-items: center;
        gap: 6px;
        transition: all 0.15s;
    }
    .tw-group-pill.active {
        background: #059669;
        color: white;
        border-color: #059669;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);
    }
    .tw-kpi-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 12px;
        margin-bottom: 18px;
    }
    .tw-kpi-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 14px 16px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .tw-kpi-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
    }
    .tw-tabs {
        display: inline-flex;
        background: #e2e8f0;
        padding: 4px;
        border-radius: 14px;
        gap: 4px;
        margin-bottom: 16px;
    }
    .tw-tab-btn {
        padding: 9px 18px;
        border-radius: 10px;
        border: none;
        font-size: 0.86rem;
        font-weight: 800;
        cursor: pointer;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 7px;
        color: #475569;
        background: transparent;
        transition: all 0.15s;
    }
    .tw-tab-btn.active {
        background: white;
        color: #059669;
        box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    }
    .tw-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 18px 20px;
        box-shadow: 0 4px 18px rgba(0,0,0,0.03);
        margin-bottom: 16px;
    }
    .tw-material-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
    }
    .tw-student-card {
        background: white;
        border: 1.5px solid #e2e8f0;
        border-radius: 16px;
        padding: 14px 16px;
        margin-bottom: 10px;
        display: grid;
        grid-template-columns: 1.6fr 1.2fr 1.6fr 1.3fr;
        gap: 12px;
        align-items: center;
        transition: border-color 0.15s;
    }
    .tw-student-card:hover {
        border-color: #10b981;
    }
    .tw-status-pills {
        display: flex;
        gap: 4px;
        flex-wrap: wrap;
    }
    .tw-status-pill input { display: none; }
    .tw-status-pill span {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 8px;
        font-size: 0.76rem;
        font-weight: 800;
        border: 1.5px solid #e2e8f0;
        color: #64748b;
        background: #f8fafc;
        cursor: pointer;
        user-select: none;
    }
    .tw-status-pill input[value="hadir"]:checked + span { background: #dcfce7; color: #15803d; border-color: #86efac; }
    .tw-status-pill input[value="sakit"]:checked + span { background: #fef9c3; color: #a16207; border-color: #fde047; }
    .tw-status-pill input[value="izin"]:checked + span  { background: #e0f2fe; color: #0369a1; border-color: #7dd3fc; }
    .tw-status-pill input[value="alpha"]:checked + span { background: #fee2e2; color: #b91c1c; border-color: #fca5a5; }

    .tw-score-presets {
        display: flex;
        gap: 4px;
        margin-top: 5px;
        flex-wrap: wrap;
    }
    .tw-preset-btn {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 3px 8px;
        font-size: 0.72rem;
        font-weight: 800;
        color: #475569;
        cursor: pointer;
    }
    .tw-preset-btn:hover { background: #e2e8f0; color: #0f172a; }
    .tw-badge-pass { background: #dcfce7; color: #15803d; padding: 3px 10px; border-radius: 8px; font-size: 0.75rem; font-weight: 800; white-space: nowrap; }
    .tw-badge-fail { background: #fee2e2; color: #b91c1c; padding: 3px 10px; border-radius: 8px; font-size: 0.75rem; font-weight: 800; white-space: nowrap; }

    .tw-quick-chip {
        padding: 3px 8px;
        border-radius: 6px;
        border: 1px solid #cbd5e1;
        background: #f8fafc;
        color: #334155;
        font-size: 0.72rem;
        font-weight: 700;
        cursor: pointer;
    }
    .tw-quick-chip:hover { background: #ecfdf5; border-color: #10b981; color: #047857; }

    /* Responsive Mobile */
    @media (max-width: 960px) {
        .tw-kpi-grid { grid-template-columns: repeat(2, 1fr); }
        .tw-material-grid { grid-template-columns: repeat(2, 1fr); }
        .tw-student-card { grid-template-columns: 1fr; gap: 10px; }
    }
    @media (max-width: 600px) {
        .tw-hero { padding: 16px; border-radius: 16px; }
        .tw-hero h2 { font-size: 1.25rem !important; }
        .tw-kpi-grid { grid-template-columns: repeat(2, 1fr); gap: 8px; }
        .tw-kpi-card { padding: 11px 12px; gap: 8px; }
        .tw-kpi-icon { width: 34px; height: 34px; font-size: 0.95rem; }
        .tw-material-grid { grid-template-columns: 1fr; gap: 12px; }
        .tw-tabs { width: 100%; display: grid; grid-template-columns: 1fr 1fr; }
        .tw-tab-btn { justify-content: center; padding: 9px 8px; font-size: 0.8rem; }
    }
</style>
@endpush

@section('content')
<div class="tw-wrap">

    {{-- Group Switcher jika guru membimbing > 1 kelompok --}}
    @if($myGroups->count() > 1)
    <div class="tw-group-pills">
        @foreach($myGroups as $grp)
            <a href="{{ route('tilawati-groups.index', ['group_id' => $grp->id, 'tab' => $activeTab, 'date' => $sessionDate]) }}"
               class="tw-group-pill {{ $grp->id === $activeGroup->id ? 'active' : '' }}">
                <i class="fas fa-book-reader"></i>
                <span>{{ $grp->name }}</span>
                <span style="opacity:0.8; font-size:0.75rem;">({{ $grp->students_count }} siswa)</span>
            </a>
        @endforeach
    </div>
    @endif

    {{-- Hero Banner --}}
    <div class="tw-hero">
        <div>
            <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap; margin-bottom:6px;">
                <span style="background:rgba(255,255,255,0.2); padding:3px 10px; border-radius:20px; font-size:0.74rem; font-weight:800; text-transform:uppercase;">
                    Ruang Pembinaan Tilawati
                </span>
                <span style="background:#fef08a; color:#854d0e; padding:3px 10px; border-radius:20px; font-size:0.74rem; font-weight:800;">
                    {{ $activeGroup->target_level ?: 'Jilid 1' }}
                </span>
                <span style="background:rgba(255,255,255,0.16); padding:3px 10px; border-radius:20px; font-size:0.74rem; font-weight:700;">
                    TP {{ $activeYear->name ?? '-' }}
                </span>
            </div>
            <h2 style="margin:0; font-size:1.55rem; font-weight:900;">{{ $activeGroup->name }}</h2>
            <div style="font-size:0.85rem; opacity:0.92; margin-top:4px; display:flex; gap:14px; flex-wrap:wrap;">
                <span><i class="fas fa-users"></i> {{ $students->count() }} Siswa</span>
                <span><i class="fas fa-bookmark"></i> Posisi Terakhir: <strong>{{ $groupStats['latest_position'] }}</strong></span>
            </div>
        </div>

        <div style="display:flex; gap:8px; flex-wrap:wrap;">
            @if(!empty($whatsappMessage))
            <button type="button" onclick="openWaShareModal()"
                    style="background:#22c55e; color:white; border:none; padding:9px 16px; border-radius:12px; font-weight:800; font-size:0.84rem; cursor:pointer; display:inline-flex; align-items:center; gap:6px; box-shadow:0 4px 12px rgba(0,0,0,0.15);">
                <i class="fab fa-whatsapp" style="font-size:1.05rem;"></i> Share Hasil ke Grup WA
            </button>
            @endif
            <a href="{{ route('tilawati.attendance.semester', $activeGroup->id) }}"
               style="background:rgba(255,255,255,0.18); color:white; border:1px solid rgba(255,255,255,0.35); padding:9px 14px; border-radius:12px; font-weight:700; font-size:0.84rem; text-decoration:none; display:inline-flex; align-items:center; gap:6px;">
                <i class="fas fa-graduation-cap"></i> Rekap & Munaqosah
            </a>
        </div>
    </div>

    {{-- Statistik Ketercapaian Kelompok (Akuntabel & Real-time) --}}
    <div class="tw-kpi-grid">
        <div class="tw-kpi-card">
            <div class="tw-kpi-icon" style="background:#ecfdf5; color:#059669;"><i class="fas fa-calendar-check"></i></div>
            <div>
                <div style="font-size:0.72rem; font-weight:700; color:#64748b; text-transform:uppercase;">Total Pertemuan</div>
                <div style="font-size:1.35rem; font-weight:900; color:#0f172a;">{{ $groupStats['total_sessions'] }} <span style="font-size:0.78rem; font-weight:600; color:#64748b;">sesi</span></div>
            </div>
        </div>
        <div class="tw-kpi-card">
            <div class="tw-kpi-icon" style="background:#eff6ff; color:#2563eb;"><i class="fas fa-user-check"></i></div>
            <div>
                <div style="font-size:0.72rem; font-weight:700; color:#64748b; text-transform:uppercase;">Kehadiran Siswa</div>
                <div style="font-size:1.35rem; font-weight:900; color:#0f172a;">{{ $groupStats['attendance_rate'] }}%</div>
                <div style="font-size:0.7rem; color:#64748b;">H:{{ $groupStats['hadir_count'] }} S:{{ $groupStats['sakit_count'] }} I:{{ $groupStats['izin_count'] }} A:{{ $groupStats['alpha_count'] }}</div>
            </div>
        </div>
        <div class="tw-kpi-card">
            <div class="tw-kpi-icon" style="background:#fefce8; color:#ca8a04;"><i class="fas fa-award"></i></div>
            <div>
                <div style="font-size:0.72rem; font-weight:700; color:#64748b; text-transform:uppercase;">Ketuntasan (≥ 70%)</div>
                <div style="font-size:1.35rem; font-weight:900; color:#059669;">{{ $groupStats['passing_rate'] }}%</div>
                <div style="font-size:0.7rem; color:#64748b;">Lanjut: {{ $groupStats['passed_count'] }} | Ulang: {{ $groupStats['repeat_count'] }}</div>
            </div>
        </div>
        <div class="tw-kpi-card">
            <div class="tw-kpi-icon" style="background:#f5f3ff; color:#7c3aed;"><i class="fas fa-star"></i></div>
            <div>
                <div style="font-size:0.72rem; font-weight:700; color:#64748b; text-transform:uppercase;">Rata-rata Nilai</div>
                <div style="font-size:1.35rem; font-weight:900; color:#0f172a;">{{ $groupStats['avg_score'] }}</div>
                <div style="font-size:0.7rem; color:#64748b;">Standar lulus: ≥ 70</div>
            </div>
        </div>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div style="background:#ecfdf5; border:1.5px solid #86efac; color:#166534; padding:12px 16px; border-radius:12px; margin-bottom:14px; font-weight:600; display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px;">
            <span><i class="fas fa-check-circle"></i> {{ session('success') }}</span>
            @if(!empty($whatsappMessage))
                <button type="button" onclick="openWaShareModal()" style="background:#16a34a; color:white; border:none; padding:6px 14px; border-radius:8px; font-weight:800; font-size:0.8rem; cursor:pointer;">
                    <i class="fab fa-whatsapp"></i> Bagikan ke Grup WA
                </button>
            @endif
        </div>
    @endif
    @if(session('error'))
        <div style="background:#fef2f2; border:1.5px solid #fca5a5; color:#991b1b; padding:12px 16px; border-radius:12px; margin-bottom:14px; font-weight:600;">
            <i class="fas fa-exclamation-triangle"></i> {{ session('error') }}
        </div>
    @endif

    {{-- Tab Switcher --}}
    <div class="tw-tabs">
        <a href="{{ route('tilawati-groups.index', ['group_id' => $activeGroup->id, 'tab' => 'input', 'date' => $sessionDate]) }}"
           class="tw-tab-btn {{ $activeTab !== 'recap' ? 'active' : '' }}">
            <i class="fas fa-edit"></i> Input Harian Siswa
        </a>
        <a href="{{ route('tilawati-groups.index', ['group_id' => $activeGroup->id, 'tab' => 'recap', 'filter_mode' => $filterMode, 'filter_date' => $filterDate, 'filter_month' => $filterMonth, 'filter_year' => $filterYear, 'filter_semester' => $filterSemester]) }}"
           class="tw-tab-btn {{ $activeTab === 'recap' ? 'active' : '' }}">
            <i class="fas fa-chart-bar"></i> Rekapan & Filter (Tgl / Bln / Sem)
        </a>
    </div>

    {{-- TAB 1: INPUT HARIAN --}}
    @if($activeTab !== 'recap')
    <form action="{{ route('tilawati.attendance.store', $activeGroup->id) }}" method="POST">
        @csrf
        <input type="hidden" name="academic_year_id" value="{{ $selectedYearId }}">
        <input type="hidden" name="redirect_to" value="workspace">

        <div class="tw-card">
            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:8px; margin-bottom:14px; padding-bottom:10px; border-bottom:1px solid #f1f5f9;">
                <h3 style="margin:0; font-size:1.05rem; font-weight:800; color:#0f172a;">
                    <i class="fas fa-sliders-h" style="color:#059669;"></i>
                    {{ $existingSession ? 'Edit Sesi Pertemuan' : 'Input Sesi Pertemuan Baru' }}
                </h3>
                <span style="font-size:0.76rem; color:#047857; background:#ecfdf5; padding:4px 10px; border-radius:8px; font-weight:700;">
                    Acuan: 4 Hal Peraga & 1 Hal Buku (Fleksibel)
                </span>
            </div>

            <div class="tw-material-grid">
                {{-- Tanggal --}}
                <div>
                    <label style="display:block; font-size:0.8rem; font-weight:800; color:#334155; margin-bottom:5px;">Tanggal Pertemuan *</label>
                    <input type="date" name="session_date" value="{{ $sessionDate }}" required
                           onchange="window.location.href='{{ route('tilawati-groups.index') }}?group_id={{ $activeGroup->id }}&tab=input&date='+this.value"
                           style="width:100%; padding:9px 11px; border-radius:10px; border:1.5px solid #cbd5e1; font-weight:700; font-size:0.86rem; box-sizing:border-box;">
                </div>

                {{-- Jilid --}}
                <div>
                    <label style="display:block; font-size:0.8rem; font-weight:800; color:#334155; margin-bottom:5px;">Tingkat / Jilid *</label>
                    <select name="jilid" required style="width:100%; padding:9px 11px; border-radius:10px; border:1.5px solid #cbd5e1; font-weight:700; font-size:0.86rem; box-sizing:border-box; background:white;">
                        @foreach(['Jilid 1', 'Jilid 2', 'Jilid 3', 'Jilid 4', 'Jilid 5', 'Jilid 6', 'Al-Qur\'an', 'Pasca Tilawati'] as $j)
                            <option value="{{ $j }}" {{ $jilid === $j ? 'selected' : '' }}>{{ $j }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Alat Peraga (Fleksibel) --}}
                <div>
                    <label style="display:block; font-size:0.8rem; font-weight:800; color:#334155; margin-bottom:5px;">
                        Alat Peraga <span id="peragaCountLabel" style="color:#059669; font-weight:800;">({{ max(1, $peragaEnd - $peragaStart + 1) }} Hal)</span>
                    </label>
                    <div style="display:flex; align-items:center; gap:6px;">
                        <input type="number" min="1" max="300" name="peraga_page_start" id="ws_peraga_start" value="{{ $peragaStart }}" required
                               oninput="updatePeragaCountLabel()"
                               style="width:100%; padding:9px 6px; border-radius:10px; border:1.5px solid #cbd5e1; font-weight:800; text-align:center; font-size:0.9rem;">
                        <span style="font-weight:800; color:#64748b;">s/d</span>
                        <input type="number" min="1" max="300" name="peraga_page_end" id="ws_peraga_end" value="{{ $peragaEnd }}" required
                               oninput="updatePeragaCountLabel()"
                               style="width:100%; padding:9px 6px; border-radius:10px; border:1.5px solid #cbd5e1; font-weight:800; text-align:center; font-size:0.9rem;">
                    </div>
                    <div style="display:flex; gap:4px; margin-top:5px; flex-wrap:wrap;">
                        <button type="button" class="tw-quick-chip" onclick="setPeragaSpan(1)">1 Hal</button>
                        <button type="button" class="tw-quick-chip" onclick="setPeragaSpan(2)">2 Hal</button>
                        <button type="button" class="tw-quick-chip" onclick="setPeragaSpan(3)">3 Hal</button>
                        <button type="button" class="tw-quick-chip" onclick="setPeragaSpan(4)">4 Hal (Standar)</button>
                    </div>
                </div>

                {{-- Buku Tilawati (Fleksibel / Percepatan) --}}
                <div>
                    <label style="display:block; font-size:0.8rem; font-weight:800; color:#334155; margin-bottom:5px;">
                        Buku Tilawati <span id="bukuCountLabel" style="color:#2563eb; font-weight:800;">({{ max(1, $bukuPageEnd - $bukuPage + 1) }} Hal)</span>
                    </label>
                    <div style="display:flex; align-items:center; gap:6px;">
                        <input type="number" min="1" max="300" name="buku_page" id="ws_buku_start" value="{{ $bukuPage }}" required
                               oninput="syncBukuMin()"
                               style="width:100%; padding:9px 6px; border-radius:10px; border:1.5px solid #cbd5e1; font-weight:800; text-align:center; font-size:0.9rem;">
                        <span style="font-weight:800; color:#64748b;">s/d</span>
                        <input type="number" min="1" max="300" name="buku_page_end" id="ws_buku_end" value="{{ $bukuPageEnd }}" required
                               oninput="updateBukuCountLabel()"
                               style="width:100%; padding:9px 6px; border-radius:10px; border:1.5px solid #cbd5e1; font-weight:800; text-align:center; font-size:0.9rem;">
                    </div>
                    <div style="display:flex; gap:4px; margin-top:5px; flex-wrap:wrap;">
                        <button type="button" class="tw-quick-chip" onclick="setBukuSpan(1)">1 Hal (Standar)</button>
                        <button type="button" class="tw-quick-chip" onclick="setBukuSpan(2)">2 Hal (Percepatan)</button>
                        <button type="button" class="tw-quick-chip" onclick="setBukuSpan(3)">3 Hal</button>
                    </div>
                </div>
            </div>

            <div style="margin-top:12px;">
                <input type="text" name="session_notes" value="{{ $existingSession->notes ?? '' }}"
                       placeholder="Catatan pertemuan hari ini (opsional)..."
                       style="width:100%; padding:9px 12px; border-radius:10px; border:1.5px solid #e2e8f0; font-size:0.84rem; box-sizing:border-box;">
            </div>
        </div>

        {{-- Action Bar Cepat --}}
        <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; margin-bottom:12px;">
            <div style="font-weight:800; font-size:0.98rem; color:#0f172a;">
                <i class="fas fa-user-graduate" style="color:#059669;"></i> Daftar Siswa ({{ $students->count() }})
                <span style="font-size:0.76rem; font-weight:600; color:#64748b; margin-left:6px;">• Lulus ≥ 70% | &lt; 70% Mengulang</span>
            </div>
            <button type="button" onclick="setAllPresentAndScore(80)"
                    style="background:#ecfdf5; color:#047857; border:1.5px solid #86efac; padding:8px 14px; border-radius:10px; font-weight:800; font-size:0.82rem; cursor:pointer; display:inline-flex; align-items:center; gap:6px;">
                <i class="fas fa-check-double"></i> Set Semua Hadir & Nilai 80 (Lanjut)
            </button>
        </div>

        {{-- Daftar Siswa --}}
        @foreach($students as $idx => $st)
            @php
                $att = $existingAttendances->get($st->id);
                $curStatus = $att ? $att->status : 'hadir';
                $curScore = $att && $att->score !== null ? $att->score : 80;
                $curNotes = $att ? $att->notes : '';
                $isPassed = $curScore >= 70;
            @endphp
            <div class="tw-student-card">
                {{-- 1. Nama Siswa --}}
                <div style="display:flex; align-items:center; gap:10px;">
                    <div style="width:36px; height:36px; border-radius:10px; background:#ecfdf5; color:#047857; font-weight:900; display:flex; align-items:center; justify-content:center; flex-shrink:0;">
                        {{ $idx + 1 }}
                    </div>
                    <div>
                        <div style="font-weight:800; color:#0f172a; font-size:0.92rem;">{{ $st->name }}</div>
                        <div style="font-size:0.76rem; color:#64748b;">Kelas {{ $st->class ?? '-' }} • NIS: {{ $st->nis ?? '-' }}</div>
                    </div>
                </div>

                {{-- 2. Kehadiran --}}
                <div class="tw-status-pills">
                    <label class="tw-status-pill">
                        <input type="radio" name="attendance[{{ $st->id }}][status]" value="hadir" {{ $curStatus == 'hadir' ? 'checked' : '' }} onchange="wsStatusChanged('{{ $st->id }}', 'hadir')">
                        <span>Hadir</span>
                    </label>
                    <label class="tw-status-pill">
                        <input type="radio" name="attendance[{{ $st->id }}][status]" value="sakit" {{ $curStatus == 'sakit' ? 'checked' : '' }} onchange="wsStatusChanged('{{ $st->id }}', 'sakit')">
                        <span>Sakit</span>
                    </label>
                    <label class="tw-status-pill">
                        <input type="radio" name="attendance[{{ $st->id }}][status]" value="izin" {{ $curStatus == 'izin' ? 'checked' : '' }} onchange="wsStatusChanged('{{ $st->id }}', 'izin')">
                        <span>Izin</span>
                    </label>
                    <label class="tw-status-pill">
                        <input type="radio" name="attendance[{{ $st->id }}][status]" value="alpha" {{ $curStatus == 'alpha' ? 'checked' : '' }} onchange="wsStatusChanged('{{ $st->id }}', 'alpha')">
                        <span>Alpha</span>
                    </label>
                </div>

                {{-- 3. Nilai & Status Lanjut/Ulang --}}
                <div id="ws_score_box_{{ $st->id }}" style="{{ $curStatus != 'hadir' ? 'opacity:0.35; pointer-events:none;' : '' }}">
                    <div style="display:flex; align-items:center; gap:8px;">
                        <input type="number" step="1" min="0" max="100"
                               name="attendance[{{ $st->id }}][score]"
                               id="ws_score_{{ $st->id }}"
                               value="{{ $curScore }}"
                               oninput="wsEvalScore('{{ $st->id }}')"
                               style="width:74px; padding:7px 8px; border-radius:8px; border:1.5px solid #cbd5e1; font-weight:900; text-align:center; font-size:0.92rem;">
                        <span id="ws_badge_{{ $st->id }}" class="{{ $isPassed ? 'tw-badge-pass' : 'tw-badge-fail' }}">
                            {{ $isPassed ? '✓ Lanjut' : '↻ Mengulang' }}
                        </span>
                    </div>
                    <div class="tw-score-presets">
                        <button type="button" class="tw-preset-btn" onclick="wsSetScore('{{ $st->id }}', 65)">65</button>
                        <button type="button" class="tw-preset-btn" onclick="wsSetScore('{{ $st->id }}', 70)">70</button>
                        <button type="button" class="tw-preset-btn" onclick="wsSetScore('{{ $st->id }}', 75)">75</button>
                        <button type="button" class="tw-preset-btn" onclick="wsSetScore('{{ $st->id }}', 80)">80</button>
                        <button type="button" class="tw-preset-btn" onclick="wsSetScore('{{ $st->id }}', 85)">85</button>
                        <button type="button" class="tw-preset-btn" onclick="wsSetScore('{{ $st->id }}', 90)">90</button>
                    </div>
                </div>

                {{-- 4. Catatan --}}
                <div>
                    <input type="text" name="attendance[{{ $st->id }}][notes]" value="{{ $curNotes }}"
                           placeholder="Catatan bacaan siswa..."
                           style="width:100%; padding:8px 10px; border-radius:9px; border:1.5px solid #e2e8f0; font-size:0.82rem; box-sizing:border-box;">
                </div>
            </div>
        @endforeach

        {{-- Submit Bar --}}
        <div class="tw-card" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-top:16px;">
            <div style="font-size:0.82rem; color:#64748b;">
                <i class="fas fa-info-circle" style="color:#059669;"></i> Setelah disimpan, rekapan WA harian siap langsung dibagikan ke grup mentoring.
            </div>
            <button type="submit" style="background:linear-gradient(135deg,#059669,#047857); color:white; border:none; padding:12px 26px; border-radius:12px; font-weight:800; font-size:0.94rem; cursor:pointer; display:inline-flex; align-items:center; gap:8px; box-shadow:0 6px 16px rgba(5,150,105,0.28);">
                <i class="fas fa-save"></i> Simpan & Siapkan Share WA
            </button>
        </div>
    </form>
    @endif

    {{-- TAB 2: REKAPAN & FILTER (TANGGAL / BULAN / SEMESTER) --}}
    @if($activeTab === 'recap')
    <div class="tw-card">
        <form action="{{ route('tilawati-groups.index') }}" method="GET" style="display:flex; align-items:flex-end; gap:10px; flex-wrap:wrap;">
            <input type="hidden" name="group_id" value="{{ $activeGroup->id }}">
            <input type="hidden" name="tab" value="recap">

            <div>
                <label style="display:block; font-size:0.75rem; font-weight:800; color:#475569; margin-bottom:4px;">Mode Filter</label>
                <select name="filter_mode" id="wsFilterMode" onchange="toggleWsFilterInputs()"
                        style="padding:8px 12px; border-radius:9px; border:1.5px solid #cbd5e1; font-weight:700; font-size:0.84rem;">
                    <option value="all" {{ $filterMode === 'all' ? 'selected' : '' }}>Semua Pertemuan</option>
                    <option value="date" {{ $filterMode === 'date' ? 'selected' : '' }}>Per Tanggal</option>
                    <option value="month" {{ $filterMode === 'month' ? 'selected' : '' }}>Per Bulan</option>
                    <option value="semester" {{ $filterMode === 'semester' ? 'selected' : '' }}>Per Semester</option>
                </select>
            </div>

            <div id="wsFilterDateWrap" style="display:{{ $filterMode === 'date' ? 'block' : 'none' }};">
                <label style="display:block; font-size:0.75rem; font-weight:800; color:#475569; margin-bottom:4px;">Pilih Tanggal</label>
                <input type="date" name="filter_date" value="{{ $filterDate }}"
                       style="padding:8px 12px; border-radius:9px; border:1.5px solid #cbd5e1; font-weight:700; font-size:0.84rem;">
            </div>

            <div id="wsFilterMonthWrap" style="display:{{ $filterMode === 'month' ? 'flex' : 'none' }}; gap:8px;">
                <div>
                    <label style="display:block; font-size:0.75rem; font-weight:800; color:#475569; margin-bottom:4px;">Bulan</label>
                    <select name="filter_month" style="padding:8px 12px; border-radius:9px; border:1.5px solid #cbd5e1; font-weight:700; font-size:0.84rem;">
                        @foreach($monthNames as $mNum => $mName)
                            <option value="{{ $mNum }}" {{ $filterMonth == $mNum ? 'selected' : '' }}>{{ $mName }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="display:block; font-size:0.75rem; font-weight:800; color:#475569; margin-bottom:4px;">Tahun</label>
                    <select name="filter_year" style="padding:8px 12px; border-radius:9px; border:1.5px solid #cbd5e1; font-weight:700; font-size:0.84rem;">
                        @for($y = date('Y') - 1; $y <= date('Y') + 1; $y++)
                            <option value="{{ $y }}" {{ $filterYear == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
            </div>

            <div id="wsFilterSemesterWrap" style="display:{{ $filterMode === 'semester' ? 'block' : 'none' }};">
                <label style="display:block; font-size:0.75rem; font-weight:800; color:#475569; margin-bottom:4px;">Semester</label>
                <select name="filter_semester" style="padding:8px 12px; border-radius:9px; border:1.5px solid #cbd5e1; font-weight:700; font-size:0.84rem;">
                    <option value="1" {{ $filterSemester == '1' ? 'selected' : '' }}>Semester 1 (Ganjil)</option>
                    <option value="2" {{ $filterSemester == '2' ? 'selected' : '' }}>Semester 2 (Genap)</option>
                </select>
            </div>

            <button type="submit" style="background:#059669; color:white; border:none; padding:9px 18px; border-radius:9px; font-weight:800; font-size:0.84rem; cursor:pointer;">
                <i class="fas fa-filter"></i> Terapkan Filter
            </button>

            @if($filterMode === 'month')
                <a href="{{ route('tilawati.attendance.print-monthly', ['group' => $activeGroup->id, 'month' => $filterMonth, 'year' => $filterYear]) }}" target="_blank"
                   style="background:#0f172a; color:white; padding:9px 14px; border-radius:9px; font-weight:700; font-size:0.82rem; text-decoration:none;">
                    <i class="fas fa-print"></i> Cetak Bulanan
                </a>
            @elseif($filterMode === 'semester')
                <a href="{{ route('tilawati.attendance.semester', ['group' => $activeGroup->id, 'semester' => $filterSemester]) }}"
                   style="background:#4f46e5; color:white; padding:9px 14px; border-radius:9px; font-weight:700; font-size:0.82rem; text-decoration:none;">
                    <i class="fas fa-file-invoice"></i> Detail Semester & Munaqosah
                </a>
            @endif
        </form>

        {{-- Ringkasan Periode Terfilter --}}
        <div style="margin-top:14px; padding:12px 14px; background:#f8fafc; border-radius:12px; border:1px solid #e2e8f0; display:flex; gap:18px; flex-wrap:wrap; font-size:0.84rem;">
            <span><strong>Pertemuan:</strong> {{ $recapStats['total_sessions'] }} sesi</span>
            <span><strong>Kehadiran:</strong> {{ $recapStats['attendance_rate'] }}% (H:{{ $recapStats['hadir_count'] }} S:{{ $recapStats['sakit_count'] }} I:{{ $recapStats['izin_count'] }} A:{{ $recapStats['alpha_count'] }})</span>
            <span><strong>Ketuntasan (≥70%):</strong> <span style="color:#059669; font-weight:800;">{{ $recapStats['passing_rate'] }}%</span> ({{ $recapStats['passed_count'] }} Lanjut, {{ $recapStats['repeat_count'] }} Ulang)</span>
            <span><strong>Rata-rata Nilai:</strong> {{ $recapStats['avg_score'] }}</span>
        </div>
    </div>

    {{-- Detail Capaian Per Siswa --}}
    <div class="tw-card" style="padding:0; overflow:hidden;">
        <div style="padding:14px 18px; border-bottom:1px solid #e2e8f0; font-weight:800; color:#0f172a; font-size:0.95rem;">
            <i class="fas fa-users" style="color:#059669;"></i> Rekap Detail Capaian Siswa
        </div>
        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; font-size:0.84rem; text-align:left; min-width:760px;">
                <thead>
                    <tr style="background:#f8fafc; border-bottom:2px solid #e2e8f0; color:#475569; font-size:0.75rem; text-transform:uppercase;">
                        <th style="padding:10px 14px; text-align:center; width:40px;">No</th>
                        <th style="padding:10px 14px;">Nama Siswa</th>
                        <th style="padding:10px 14px; text-align:center;">Kelas</th>
                        <th style="padding:10px 14px;">Posisi Awal</th>
                        <th style="padding:10px 14px;">Posisi Akhir</th>
                        <th style="padding:10px 14px; text-align:center;">H / S / I / A</th>
                        <th style="padding:10px 14px; text-align:center;">Lanjut / Ulang</th>
                        <th style="padding:10px 14px; text-align:center;">Rata Nilai</th>
                        <th style="padding:10px 14px; text-align:center;">% Lanjut</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $i => $st)
                    @php $r = $studentRecaps[$st->id]; @endphp
                    <tr style="border-bottom:1px solid #f1f5f9;">
                        <td style="padding:10px 14px; text-align:center; color:#64748b;">{{ $i + 1 }}</td>
                        <td style="padding:10px 14px; font-weight:700; color:#0f172a;">{{ $st->name }}</td>
                        <td style="padding:10px 14px; text-align:center;">{{ $st->class ?? '-' }}</td>
                        <td style="padding:10px 14px; color:#64748b;">{{ $r['first_pos'] }}</td>
                        <td style="padding:10px 14px; font-weight:700; color:#047857;">{{ $r['last_pos'] }}</td>
                        <td style="padding:10px 14px; text-align:center;">{{ $r['hadir'] }}/{{ $r['sakit'] }}/{{ $r['izin'] }}/{{ $r['alpha'] }}</td>
                        <td style="padding:10px 14px; text-align:center;">
                            <span style="color:#15803d; font-weight:800;">{{ $r['passed'] }}</span> /
                            <span style="color:#b91c1c; font-weight:800;">{{ $r['repeat'] }}</span>
                        </td>
                        <td style="padding:10px 14px; text-align:center; font-weight:800;">{{ $r['avg_score'] }}</td>
                        <td style="padding:10px 14px; text-align:center;">
                            <span style="padding:3px 9px; border-radius:20px; font-weight:800; font-size:0.76rem; background:{{ $r['passing_rate'] >= 70 ? '#dcfce7; color:#15803d' : '#fee2e2; color:#b91c1c' }};">
                                {{ $r['passing_rate'] }}%
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    {{-- Riwayat Sesi Pertemuan --}}
    <div class="tw-card" style="padding:0; overflow:hidden;">
        <div style="padding:14px 18px; border-bottom:1px solid #e2e8f0; font-weight:800; color:#0f172a; font-size:0.95rem;">
            <i class="fas fa-history" style="color:#059669;"></i> Riwayat Pertemuan ({{ $recapSessions->count() }} Sesi)
        </div>
        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; font-size:0.84rem; text-align:left; min-width:680px;">
                <thead>
                    <tr style="background:#f8fafc; border-bottom:2px solid #e2e8f0; color:#475569; font-size:0.75rem; text-transform:uppercase;">
                        <th style="padding:10px 14px;">Tanggal</th>
                        <th style="padding:10px 14px;">Jilid & Materi</th>
                        <th style="padding:10px 14px; text-align:center;">Hadir</th>
                        <th style="padding:10px 14px; text-align:center;">Lanjut / Ulang</th>
                        <th style="padding:10px 14px; text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recapSessions as $sess)
                    <tr style="border-bottom:1px solid #f1f5f9;">
                        <td style="padding:10px 14px; font-weight:700;">{{ $sess->session_date->translatedFormat('d M Y') }}</td>
                        <td style="padding:10px 14px;">
                            <strong>{{ $sess->jilid }}</strong> • Peraga {{ $sess->peraga_label }} • Buku {{ $sess->buku_label }}
                        </td>
                        <td style="padding:10px 14px; text-align:center;">{{ $sess->hadir_count }}/{{ $sess->total_students }}</td>
                        <td style="padding:10px 14px; text-align:center;">
                            <span style="color:#15803d; font-weight:800;">{{ $sess->passed_count }} Lanjut</span> •
                            <span style="color:#b91c1c; font-weight:800;">{{ $sess->repeat_count }} Ulang</span>
                        </td>
                        <td style="padding:10px 14px; text-align:center; white-space:nowrap;">
                            <a href="{{ route('tilawati-groups.index', ['group_id' => $activeGroup->id, 'tab' => 'input', 'date' => $sess->session_date->format('Y-m-d')]) }}"
                               style="padding:5px 10px; border-radius:7px; background:#fef3c7; color:#92400e; font-weight:700; font-size:0.76rem; text-decoration:none;">
                                <i class="fas fa-pen"></i> Edit / WA
                            </a>
                            <a href="{{ route('tilawati.attendance.session', ['group' => $activeGroup->id, 'date' => $sess->session_date->format('Y-m-d')]) }}"
                               style="padding:5px 10px; border-radius:7px; background:#ecfdf5; color:#047857; font-weight:700; font-size:0.76rem; text-decoration:none; margin-left:4px;">
                                <i class="fas fa-eye"></i> Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" style="padding:24px; text-align:center; color:#94a3b8;">Belum ada sesi pertemuan pada periode ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @endif

</div>

{{-- Modal Share WA Harian --}}
@php
    $waSessionPayload = session('tilawati_wa_share');
    $modalWaText = $waSessionPayload['message'] ?? $whatsappMessage;
    $modalWaUrl = $waSessionPayload['wa_url'] ?? $waUrl;
@endphp
@if(!empty($modalWaText))
<div id="twWaModal" style="display:{{ ($openShare || $waSessionPayload) ? 'flex' : 'none' }}; position:fixed; inset:0; z-index:9999; background:rgba(15,23,42,0.6); backdrop-filter:blur(3px); align-items:center; justify-content:center; padding:16px;">
    <div style="background:white; border-radius:20px; width:100%; max-width:560px; overflow:hidden; box-shadow:0 24px 48px rgba(0,0,0,0.22);">
        <div style="background:linear-gradient(135deg,#16a34a,#15803d); color:white; padding:16px 20px; display:flex; align-items:center; justify-content:space-between;">
            <div style="font-weight:800; font-size:1rem; display:flex; align-items:center; gap:8px;">
                <i class="fab fa-whatsapp" style="font-size:1.25rem;"></i> Bagikan Rekapan Harian ke Grup WA
            </div>
            <button type="button" onclick="closeWaShareModal()" style="background:rgba(255,255,255,0.2); border:none; color:white; width:30px; height:30px; border-radius:8px; cursor:pointer; font-weight:800;">&times;</button>
        </div>
        <div style="padding:18px 20px;">
            <textarea id="twWaTextarea" rows="12" readonly
                      style="width:100%; padding:12px; border-radius:12px; border:1.5px solid #e2e8f0; background:#f8fafc; font-family:monospace; font-size:0.8rem; line-height:1.45; box-sizing:border-box; resize:vertical;">{{ $modalWaText }}</textarea>
            <div style="display:flex; gap:10px; margin-top:14px; flex-wrap:wrap; justify-content:flex-end;">
                <button type="button" onclick="copyWaText()" style="padding:10px 16px; border-radius:10px; border:1.5px solid #cbd5e1; background:white; color:#334155; font-weight:800; font-size:0.84rem; cursor:pointer;">
                    <i class="fas fa-copy"></i> Salin Teks
                </button>
                <a href="{{ $modalWaUrl }}" target="_blank" style="padding:10px 18px; border-radius:10px; background:#16a34a; color:white; font-weight:800; font-size:0.84rem; text-decoration:none; display:inline-flex; align-items:center; gap:6px;">
                    <i class="fab fa-whatsapp"></i> Kirim ke WhatsApp
                </a>
            </div>
        </div>
    </div>
</div>
@endif

<script>
function updatePeragaCountLabel() {
    const s = parseInt(document.getElementById('ws_peraga_start').value) || 1;
    const e = parseInt(document.getElementById('ws_peraga_end').value) || s;
    const diff = Math.max(1, e - s + 1);
    document.getElementById('peragaCountLabel').innerText = '(' + diff + ' Hal)';
}
function setPeragaSpan(span) {
    const s = parseInt(document.getElementById('ws_peraga_start').value) || 1;
    document.getElementById('ws_peraga_end').value = s + span - 1;
    updatePeragaCountLabel();
}
function syncBukuMin() {
    const s = parseInt(document.getElementById('ws_buku_start').value) || 1;
    const endEl = document.getElementById('ws_buku_end');
    if (parseInt(endEl.value) < s) endEl.value = s;
    updateBukuCountLabel();
}
function updateBukuCountLabel() {
    const s = parseInt(document.getElementById('ws_buku_start').value) || 1;
    const e = parseInt(document.getElementById('ws_buku_end').value) || s;
    const diff = Math.max(1, e - s + 1);
    document.getElementById('bukuCountLabel').innerText = '(' + diff + ' Hal)';
}
function setBukuSpan(span) {
    const s = parseInt(document.getElementById('ws_buku_start').value) || 1;
    document.getElementById('ws_buku_end').value = s + span - 1;
    updateBukuCountLabel();
}
function wsEvalScore(id) {
    const val = parseFloat(document.getElementById('ws_score_' + id).value) || 0;
    const badge = document.getElementById('ws_badge_' + id);
    if (val >= 70) {
        badge.className = 'tw-badge-pass';
        badge.innerText = '✓ Lanjut';
    } else {
        badge.className = 'tw-badge-fail';
        badge.innerText = '↻ Mengulang';
    }
}
function wsSetScore(id, val) {
    document.getElementById('ws_score_' + id).value = val;
    wsEvalScore(id);
}
function wsStatusChanged(id, status) {
    const box = document.getElementById('ws_score_box_' + id);
    if (status === 'hadir') {
        box.style.opacity = '1';
        box.style.pointerEvents = 'auto';
    } else {
        box.style.opacity = '0.35';
        box.style.pointerEvents = 'none';
    }
}
function setAllPresentAndScore(val) {
    document.querySelectorAll('input[type="radio"][value="hadir"]').forEach(r => { r.checked = true; });
    document.querySelectorAll('input[id^="ws_score_"]').forEach(inp => {
        inp.value = val;
        const id = inp.id.replace('ws_score_', '');
        wsEvalScore(id);
        wsStatusChanged(id, 'hadir');
    });
}
function toggleWsFilterInputs() {
    const mode = document.getElementById('wsFilterMode').value;
    document.getElementById('wsFilterDateWrap').style.display = mode === 'date' ? 'block' : 'none';
    document.getElementById('wsFilterMonthWrap').style.display = mode === 'month' ? 'flex' : 'none';
    document.getElementById('wsFilterSemesterWrap').style.display = mode === 'semester' ? 'block' : 'none';
}
function openWaShareModal() {
    const m = document.getElementById('twWaModal');
    if (m) m.style.display = 'flex';
}
function closeWaShareModal() {
    const m = document.getElementById('twWaModal');
    if (m) m.style.display = 'none';
}
function copyWaText() {
    const ta = document.getElementById('twWaTextarea');
    ta.select();
    document.execCommand('copy');
    alert('Teks rekapan berhasil disalin! Silakan tempel di grup WhatsApp mentoring.');
}
</script>
@endsection
