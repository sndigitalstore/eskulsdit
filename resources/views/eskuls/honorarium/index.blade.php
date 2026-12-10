@extends('layouts.app')

@section('title', 'Honorarium Pembina Eskul')
@section('page-title', 'Honorarium Pembina Eskul')

@push('styles')
<style>
    .hn-wrap { max-width: 1240px; margin: 0 auto; padding-bottom: 40px; }
    .hn-hero {
        background: linear-gradient(135deg, #065f46 0%, #059669 55%, #0d9488 100%);
        border-radius: 20px;
        padding: 22px 26px;
        color: white;
        margin-bottom: 20px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 14px;
        box-shadow: 0 10px 25px rgba(5, 150, 105, 0.22);
    }
    .hn-kpi-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 14px;
        margin-bottom: 20px;
    }
    .hn-kpi-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 16px 18px;
        display: flex;
        align-items: center;
        gap: 14px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.03);
    }
    .hn-kpi-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
    }
    .hn-card {
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        padding: 18px 22px;
        box-shadow: 0 4px 18px rgba(0,0,0,0.03);
        margin-bottom: 18px;
    }
    @media (max-width: 960px) {
        .hn-kpi-grid { grid-template-columns: repeat(2, 1fr); }
    }
    @media (max-width: 600px) {
        .hn-kpi-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

@section('content')
<div class="hn-wrap">

    {{-- Hero Banner --}}
    <div class="hn-hero">
        <div>
            <div style="display:inline-flex; align-items:center; gap:8px; background:rgba(255,255,255,0.2); padding:4px 12px; border-radius:20px; font-size:0.75rem; font-weight:800; text-transform:uppercase; margin-bottom:6px;">
                <i class="fas fa-money-bill-wave"></i> Kesiswaan &amp; Admin Only
            </div>
            <h2 style="margin:0; font-size:1.55rem; font-weight:900;">Honorarium Pembina Ekstrakurikuler</h2>
            <p style="margin:4px 0 0; font-size:0.86rem; opacity:0.92;">
                Perhitungan otomatis berdasarkan akumulasi kehadiran pertemuan bulan <strong>{{ $monthNames[$month] }} {{ $year }}</strong>.
            </p>
        </div>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <button type="button" onclick="document.getElementById('defaultRatesModal').style.display='flex'"
                    style="background:rgba(255,255,255,0.2); color:white; border:1px solid rgba(255,255,255,0.35); padding:9px 16px; border-radius:12px; font-weight:800; font-size:0.84rem; cursor:pointer; display:inline-flex; align-items:center; gap:6px;">
                <i class="fas fa-sliders-h"></i> Atur Tarif Default
            </button>
            <a href="{{ route('eskul-honorarium.print', ['month' => $month, 'year' => $year]) }}" target="_blank"
               style="background:white; color:#065f46; padding:9px 18px; border-radius:12px; font-weight:800; font-size:0.84rem; text-decoration:none; display:inline-flex; align-items:center; gap:6px; box-shadow:0 4px 12px rgba(0,0,0,0.12);">
                <i class="fas fa-print"></i> Cetak Daftar Honorarium (PDF)
            </a>
        </div>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div style="background:#ecfdf5; border:1.5px solid #86efac; color:#166534; padding:12px 16px; border-radius:12px; margin-bottom:16px; font-weight:600;">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif

    {{-- KPI Cards --}}
    <div class="hn-kpi-grid">
        <div class="hn-kpi-card">
            <div class="hn-kpi-icon" style="background:#ecfdf5; color:#059669;"><i class="fas fa-users"></i></div>
            <div>
                <div style="font-size:0.74rem; font-weight:700; color:#64748b; text-transform:uppercase;">Total Pembina</div>
                <div style="font-size:1.45rem; font-weight:900; color:#0f172a;">{{ $coach_count }} <span style="font-size:0.8rem; font-weight:600; color:#64748b;">orang</span></div>
            </div>
        </div>
        <div class="hn-kpi-card">
            <div class="hn-kpi-icon" style="background:#eff6ff; color:#2563eb;"><i class="fas fa-calendar-check"></i></div>
            <div>
                <div style="font-size:0.74rem; font-weight:700; color:#64748b; text-transform:uppercase;">Total Pertemuan</div>
                <div style="font-size:1.45rem; font-weight:900; color:#0f172a;">{{ $grand_total_sessions }} <span style="font-size:0.8rem; font-weight:600; color:#64748b;">sesi hadir</span></div>
            </div>
        </div>
        <div class="hn-kpi-card">
            <div class="hn-kpi-icon" style="background:#fefce8; color:#ca8a04;"><i class="fas fa-coins"></i></div>
            <div>
                <div style="font-size:0.74rem; font-weight:700; color:#64748b; text-transform:uppercase;">Total Honorarium</div>
                <div style="font-size:1.35rem; font-weight:900; color:#059669;">Rp {{ number_format($grand_total_amount, 0, ',', '.') }}</div>
            </div>
        </div>
        <div class="hn-kpi-card">
            <div class="hn-kpi-icon" style="background:#f5f3ff; color:#7c3aed;"><i class="fas fa-check-double"></i></div>
            <div>
                <div style="font-size:0.74rem; font-weight:700; color:#64748b; text-transform:uppercase;">Status Pencairan</div>
                <div style="font-size:1.35rem; font-weight:900; color:#0f172a;">{{ $paid_count }} / {{ $coach_count }} <span style="font-size:0.78rem; font-weight:600; color:#64748b;">dibayar</span></div>
            </div>
        </div>
    </div>

    {{-- Filter Bulan & Tahun + Info Tarif Default --}}
    <div class="hn-card" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
        <form action="{{ route('eskul-honorarium.index') }}" method="GET" style="display:flex; gap:10px; align-items:center; flex-wrap:wrap;">
            <select name="month" style="padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; font-weight:700; font-size:0.86rem;">
                @foreach($monthNames as $mNum => $mName)
                    <option value="{{ $mNum }}" {{ $month == $mNum ? 'selected' : '' }}>{{ $mName }}</option>
                @endforeach
            </select>
            <select name="year" style="padding:9px 12px; border-radius:10px; border:1.5px solid #cbd5e1; font-weight:700; font-size:0.86rem;">
                @for($y = date('Y') - 1; $y <= date('Y') + 1; $y++)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endfor
            </select>
            <button type="submit" style="background:#059669; color:white; border:none; padding:9px 18px; border-radius:10px; font-weight:800; font-size:0.85rem; cursor:pointer;">
                <i class="fas fa-filter"></i> Tampilkan
            </button>
        </form>

        <div style="display:flex; gap:10px; flex-wrap:wrap; font-size:0.82rem;">
            <span style="background:#eff6ff; color:#1d4ed8; padding:6px 12px; border-radius:8px; font-weight:700;">
                Guru Internal: Rp {{ number_format($defaults['internal'], 0, ',', '.') }} / sesi
            </span>
            <span style="background:#fef3c7; color:#92400e; padding:6px 12px; border-radius:8px; font-weight:700;">
                Guru Luar: Rp {{ number_format($defaults['external'], 0, ',', '.') }} / sesi
            </span>
        </div>
    </div>

    {{-- Tabel Rekap Honorarium --}}
    <div class="hn-card" style="padding:0; overflow:hidden;">
        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; font-size:0.86rem; text-align:left; min-width:960px;">
                <thead>
                    <tr style="background:#f8fafc; border-bottom:2px solid #e2e8f0; color:#475569; font-size:0.76rem; text-transform:uppercase;">
                        <th style="padding:12px 14px; text-align:center; width:40px;">No</th>
                        <th style="padding:12px 14px;">Nama Pembina</th>
                        <th style="padding:12px 14px;">Eskul</th>
                        <th style="padding:12px 14px; text-align:center;">Tipe</th>
                        <th style="padding:12px 14px; text-align:center;">Pertemuan</th>
                        <th style="padding:12px 14px; text-align:right;">Tarif / Sesi</th>
                        <th style="padding:12px 14px; text-align:right;">Bonus / Pot.</th>
                        <th style="padding:12px 14px; text-align:right;">Total Honor</th>
                        <th style="padding:12px 14px; text-align:center;">Status</th>
                        <th style="padding:12px 14px; text-align:center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $i => $row)
                    <tr style="border-bottom:1px solid #f1f5f9;">
                        <td style="padding:12px 14px; text-align:center; color:#64748b; font-weight:700;">{{ $i + 1 }}</td>
                        <td style="padding:12px 14px;">
                            <div style="font-weight:800; color:#0f172a;">{{ $row['user']->name }}</div>
                            @if($row['notes'])
                                <div style="font-size:0.74rem; color:#64748b;">{{ $row['notes'] }}</div>
                            @endif
                        </td>
                        <td style="padding:12px 14px; color:#334155; font-weight:600;">{{ $row['eskul_name'] }}</td>
                        <td style="padding:12px 14px; text-align:center;">
                            @if($row['coach_type'] === 'external')
                                <span style="background:#fef3c7; color:#92400e; padding:3px 9px; border-radius:20px; font-size:0.74rem; font-weight:800;">Guru Luar</span>
                            @else
                                <span style="background:#eff6ff; color:#1d4ed8; padding:3px 9px; border-radius:20px; font-size:0.74rem; font-weight:800;">Internal</span>
                            @endif
                            @if($row['custom_rate'] !== null)
                                <div style="font-size:0.68rem; color:#7c3aed; font-weight:700; margin-top:2px;">Tarif Khusus</div>
                            @endif
                        </td>
                        <td style="padding:12px 14px; text-align:center;">
                            <button type="button" onclick='openSessionsModal(@json($row["user"]->name), @json($row["sessions"]))'
                                    style="background:#f1f5f9; border:1px solid #cbd5e1; color:#0f172a; padding:4px 10px; border-radius:8px; font-weight:800; cursor:pointer; font-size:0.82rem;">
                                {{ $row['sessions_count'] }}x <i class="fas fa-eye" style="color:#059669; margin-left:3px;"></i>
                            </button>
                        </td>
                        <td style="padding:12px 14px; text-align:right; font-weight:700;">Rp {{ number_format($row['rate'], 0, ',', '.') }}</td>
                        <td style="padding:12px 14px; text-align:right; font-size:0.8rem;">
                            @if($row['bonus'] > 0)
                                <div style="color:#059669; font-weight:700;">+Rp {{ number_format($row['bonus'], 0, ',', '.') }}</div>
                            @endif
                            @if($row['deduction'] > 0)
                                <div style="color:#dc2626; font-weight:700;">-Rp {{ number_format($row['deduction'], 0, ',', '.') }}</div>
                            @endif
                            @if($row['bonus'] == 0 && $row['deduction'] == 0)
                                <span style="color:#cbd5e1;">-</span>
                            @endif
                        </td>
                        <td style="padding:12px 14px; text-align:right; font-weight:900; color:#059669; font-size:0.95rem;">
                            Rp {{ number_format($row['total_amount'], 0, ',', '.') }}
                        </td>
                        <td style="padding:12px 14px; text-align:center;">
                            @if($row['status'] === 'paid')
                                <span style="background:#dcfce7; color:#15803d; padding:4px 10px; border-radius:20px; font-size:0.74rem; font-weight:800;">
                                    <i class="fas fa-check-circle"></i> Dibayar
                                </span>
                            @else
                                <span style="background:#f1f5f9; color:#64748b; padding:4px 10px; border-radius:20px; font-size:0.74rem; font-weight:800;">
                                    Draft
                                </span>
                            @endif
                        </td>
                        <td style="padding:12px 14px; text-align:center; white-space:nowrap;">
                            <button type="button"
                                    onclick="openCoachRateModal({{ $row['user']->id }}, '{{ addslashes($row['user']->name) }}', '{{ $row['coach_type'] }}', '{{ $row['custom_rate'] ?? '' }}')"
                                    style="background:#eff6ff; color:#1d4ed8; border:none; padding:6px 10px; border-radius:7px; font-weight:700; font-size:0.76rem; cursor:pointer;" title="Atur Tipe & Tarif Pembina">
                                <i class="fas fa-user-cog"></i> Tarif
                            </button>
                            <button type="button"
                                    onclick="openPaymentModal({{ $row['user']->id }}, '{{ addslashes($row['user']->name) }}', {{ $row['bonus'] }}, {{ $row['deduction'] }}, '{{ $row['status'] }}', '{{ addslashes($row['notes'] ?? '') }}')"
                                    style="background:#ecfdf5; color:#047857; border:none; padding:6px 10px; border-radius:7px; font-weight:700; font-size:0.76rem; cursor:pointer; margin-left:4px;" title="Bonus/Potongan & Status Bayar">
                                <i class="fas fa-money-check-alt"></i> Bayar
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="10" style="padding:30px; text-align:center; color:#94a3b8;">Belum ada data pembina eskul.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

{{-- Modal Pengaturan Tarif Default --}}
<div id="defaultRatesModal" style="display:none; position:fixed; inset:0; z-index:9999; background:rgba(15,23,42,0.55); align-items:center; justify-content:center; padding:16px;">
    <div style="background:white; border-radius:18px; width:100%; max-width:440px; padding:24px; box-shadow:0 20px 40px rgba(0,0,0,0.2);">
        <h3 style="margin:0 0 14px; font-size:1.1rem; font-weight:800; color:#0f172a;">Pengaturan Tarif Default Honorarium</h3>
        <form action="{{ route('eskul-honorarium.defaults') }}" method="POST">
            @csrf
            <div style="margin-bottom:12px;">
                <label style="display:block; font-size:0.82rem; font-weight:700; margin-bottom:4px;">Tarif Guru Internal (Rp / Pertemuan)</label>
                <input type="number" name="internal_rate" value="{{ $defaults['internal'] }}" min="0" required
                       style="width:100%; padding:10px 12px; border-radius:10px; border:1.5px solid #cbd5e1; font-weight:800; box-sizing:border-box;">
            </div>
            <div style="margin-bottom:18px;">
                <label style="display:block; font-size:0.82rem; font-weight:700; margin-bottom:4px;">Tarif Guru Luar (Rp / Pertemuan)</label>
                <input type="number" name="external_rate" value="{{ $defaults['external'] }}" min="0" required
                       style="width:100%; padding:10px 12px; border-radius:10px; border:1.5px solid #cbd5e1; font-weight:800; box-sizing:border-box;">
            </div>
            <div style="display:flex; justify-content:flex-end; gap:8px;">
                <button type="button" onclick="document.getElementById('defaultRatesModal').style.display='none'" style="padding:9px 16px; border-radius:9px; border:1px solid #cbd5e1; background:white; font-weight:700; cursor:pointer;">Batal</button>
                <button type="submit" style="padding:9px 18px; border-radius:9px; border:none; background:#059669; color:white; font-weight:800; cursor:pointer;">Simpan Tarif</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Atur Tipe & Tarif Khusus Pembina --}}
<div id="coachRateModal" style="display:none; position:fixed; inset:0; z-index:9999; background:rgba(15,23,42,0.55); align-items:center; justify-content:center; padding:16px;">
    <div style="background:white; border-radius:18px; width:100%; max-width:440px; padding:24px; box-shadow:0 20px 40px rgba(0,0,0,0.2);">
        <h3 style="margin:0 0 4px; font-size:1.1rem; font-weight:800; color:#0f172a;">Atur Pembina: <span id="crCoachName"></span></h3>
        <p style="margin:0 0 14px; font-size:0.8rem; color:#64748b;">Tentukan status guru internal/luar atau isi tarif khusus jika berbeda dari default.</p>
        <form id="coachRateForm" method="POST">
            @csrf
            <div style="margin-bottom:12px;">
                <label style="display:block; font-size:0.82rem; font-weight:700; margin-bottom:4px;">Status Pembina</label>
                <select name="coach_type" id="crCoachType" style="width:100%; padding:10px 12px; border-radius:10px; border:1.5px solid #cbd5e1; font-weight:700;">
                    <option value="internal">Guru Internal (Default Rp {{ number_format($defaults['internal'], 0, ',', '.') }})</option>
                    <option value="external">Guru Luar (Default Rp {{ number_format($defaults['external'], 0, ',', '.') }})</option>
                </select>
            </div>
            <div style="margin-bottom:18px;">
                <label style="display:block; font-size:0.82rem; font-weight:700; margin-bottom:4px;">Tarif Khusus (Opsional - Kosongkan untuk ikut default)</label>
                <input type="number" name="custom_rate" id="crCustomRate" min="0" placeholder="Contoh: 75000"
                       style="width:100%; padding:10px 12px; border-radius:10px; border:1.5px solid #cbd5e1; font-weight:700; box-sizing:border-box;">
            </div>
            <div style="display:flex; justify-content:flex-end; gap:8px;">
                <button type="button" onclick="document.getElementById('coachRateModal').style.display='none'" style="padding:9px 16px; border-radius:9px; border:1px solid #cbd5e1; background:white; font-weight:700; cursor:pointer;">Batal</button>
                <button type="submit" style="padding:9px 18px; border-radius:9px; border:none; background:#1d4ed8; color:white; font-weight:800; cursor:pointer;">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Pembayaran & Bonus/Potongan --}}
<div id="paymentModal" style="display:none; position:fixed; inset:0; z-index:9999; background:rgba(15,23,42,0.55); align-items:center; justify-content:center; padding:16px;">
    <div style="background:white; border-radius:18px; width:100%; max-width:440px; padding:24px; box-shadow:0 20px 40px rgba(0,0,0,0.2);">
        <h3 style="margin:0 0 14px; font-size:1.1rem; font-weight:800; color:#0f172a;">Pencairan Honor: <span id="payCoachName"></span></h3>
        <form id="paymentForm" method="POST">
            @csrf
            <input type="hidden" name="month" value="{{ $month }}">
            <input type="hidden" name="year" value="{{ $year }}">
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px; margin-bottom:12px;">
                <div>
                    <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Bonus / Transport (Rp)</label>
                    <input type="number" name="bonus" id="payBonus" min="0" value="0" style="width:100%; padding:9px 10px; border-radius:9px; border:1.5px solid #cbd5e1; font-weight:700; box-sizing:border-box;">
                </div>
                <div>
                    <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Potongan (Rp)</label>
                    <input type="number" name="deduction" id="payDeduction" min="0" value="0" style="width:100%; padding:9px 10px; border-radius:9px; border:1.5px solid #cbd5e1; font-weight:700; box-sizing:border-box;">
                </div>
            </div>
            <div style="margin-bottom:12px;">
                <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Status Pembayaran</label>
                <select name="status" id="payStatus" style="width:100%; padding:9px 10px; border-radius:9px; border:1.5px solid #cbd5e1; font-weight:700;">
                    <option value="draft">Draft (Belum Dibayar)</option>
                    <option value="paid">Sudah Dibayar</option>
                </select>
            </div>
            <div style="margin-bottom:16px;">
                <label style="display:block; font-size:0.8rem; font-weight:700; margin-bottom:4px;">Catatan</label>
                <input type="text" name="notes" id="payNotes" placeholder="Opsional..." style="width:100%; padding:9px 10px; border-radius:9px; border:1.5px solid #cbd5e1; box-sizing:border-box;">
            </div>
            <div style="display:flex; justify-content:flex-end; gap:8px;">
                <button type="button" onclick="document.getElementById('paymentModal').style.display='none'" style="padding:9px 16px; border-radius:9px; border:1px solid #cbd5e1; background:white; font-weight:700; cursor:pointer;">Batal</button>
                <button type="submit" style="padding:9px 18px; border-radius:9px; border:none; background:#059669; color:white; font-weight:800; cursor:pointer;">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Detail Tanggal Hadir --}}
<div id="sessionsModal" style="display:none; position:fixed; inset:0; z-index:9999; background:rgba(15,23,42,0.55); align-items:center; justify-content:center; padding:16px;">
    <div style="background:white; border-radius:18px; width:100%; max-width:480px; padding:24px; box-shadow:0 20px 40px rgba(0,0,0,0.2);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
            <h3 style="margin:0; font-size:1.05rem; font-weight:800; color:#0f172a;">Rincian Hadir: <span id="sessCoachName"></span></h3>
            <button type="button" onclick="document.getElementById('sessionsModal').style.display='none'" style="border:none; background:#f1f5f9; width:30px; height:30px; border-radius:8px; cursor:pointer; font-weight:800;">&times;</button>
        </div>
        <div id="sessListWrap" style="max-height:300px; overflow-y:auto; font-size:0.86rem;"></div>
    </div>
</div>

<script>
function openCoachRateModal(userId, name, type, customRate) {
    document.getElementById('crCoachName').innerText = name;
    document.getElementById('crCoachType').value = type;
    document.getElementById('crCustomRate').value = customRate;
    document.getElementById('coachRateForm').action = "{{ url('/eskul-honorarium/coach') }}/" + userId;
    document.getElementById('coachRateModal').style.display = 'flex';
}
function openPaymentModal(userId, name, bonus, deduction, status, notes) {
    document.getElementById('payCoachName').innerText = name;
    document.getElementById('payBonus').value = bonus;
    document.getElementById('payDeduction').value = deduction;
    document.getElementById('payStatus').value = status;
    document.getElementById('payNotes').value = notes;
    document.getElementById('paymentForm').action = "{{ url('/eskul-honorarium/payment') }}/" + userId;
    document.getElementById('paymentModal').style.display = 'flex';
}
function openSessionsModal(name, sessions) {
    document.getElementById('sessCoachName').innerText = name;
    const wrap = document.getElementById('sessListWrap');
    if (!sessions || sessions.length === 0) {
        wrap.innerHTML = '<div style="padding:16px; text-align:center; color:#94a3b8;">Belum ada kehadiran di bulan ini.</div>';
    } else {
        let html = '<ul style="list-style:none; padding:0; margin:0;">';
        sessions.forEach((s, idx) => {
            html += `<li style="padding:8px 10px; border-bottom:1px solid #f1f5f9; display:flex; justify-content:space-between;">
                <span><strong>${idx + 1}.</strong> ${s.date}</span>
                <span style="background:#dcfce7; color:#15803d; padding:2px 8px; border-radius:6px; font-weight:700; font-size:0.76rem;">${s.type}</span>
            </li>`;
        });
        html += '</ul>';
        wrap.innerHTML = html;
    }
    document.getElementById('sessionsModal').style.display = 'flex';
}
</script>
@endsection
