<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar Honorarium Pembina Eskul - {{ $monthNames[$month] }} {{ $year }}</title>
    <style>
        @page { size: A4 landscape; margin: 10mm 14mm; }
        body { font-family: 'Times New Roman', serif; font-size: 10pt; color: #000; margin: 0; padding: 0; background: #f1f5f9; }
        .no-print { background: #1e293b; color: white; padding: 12px 24px; display: flex; justify-content: space-between; align-items: center; font-family: sans-serif; }
        .btn { padding: 8px 16px; border-radius: 6px; border: none; font-weight: bold; cursor: pointer; }
        .page { width: 297mm; min-height: 210mm; margin: 16px auto; background: white; padding: 10mm 14mm; box-sizing: border-box; box-shadow: 0 0 15px rgba(0,0,0,0.08); }
        .kop { border-bottom: 3px double #000; padding-bottom: 8px; margin-bottom: 14px; display: flex; align-items: center; gap: 14px; }
        .kop img { width: 62px; }
        .kop-text { flex: 1; text-align: center; }
        .kop-text h1 { margin: 0; font-size: 15pt; text-transform: uppercase; }
        .kop-text h2 { margin: 2px 0 0; font-size: 12pt; }
        .kop-text p { margin: 2px 0 0; font-size: 8.5pt; font-style: italic; }
        .title { text-align: center; margin-bottom: 14px; }
        .title h3 { margin: 0; font-size: 12pt; text-decoration: underline; text-transform: uppercase; }
        .title p { margin: 4px 0 0; font-size: 9.5pt; }
        table.data { width: 100%; border-collapse: collapse; font-family: Arial, sans-serif; font-size: 8.5pt; margin-bottom: 20px; }
        table.data th, table.data td { border: 1px solid #333; padding: 6px 6px; }
        table.data th { background: #f1f5f9; text-align: center; font-weight: bold; }
        .sig-wrap { display: flex; justify-content: space-between; padding: 0 30px; margin-top: 24px; page-break-inside: avoid; }
        .sig-col { width: 230px; text-align: center; display: flex; flex-direction: column; }
        .sig-col p { margin: 0; font-size: 9.5pt; }
        .sig-space { height: 60px; margin-top: auto; }
        @media print { .no-print { display: none; } .page { width: 100%; margin: 0; padding: 0; } }
    </style>
</head>
<body>
    <div class="no-print">
        <strong>Pratinjau Cetak Daftar Honorarium Pembina Eskul</strong>
        <div>
            <button onclick="window.print()" class="btn" style="background:#10b981; color:white;">Cetak / PDF</button>
            <button onclick="window.close()" class="btn" style="background:#475569; color:white; margin-left:6px;">Tutup</button>
        </div>
    </div>

    <div class="page">
        <div class="kop">
            <img src="{{ asset('logo.png') }}" alt="Logo" onerror="this.style.display='none'">
            <div class="kop-text">
                <h1>AN NADZIR ISLAMIC SCHOOL</h1>
                <h2>SDIT AN NADZIR</h2>
                <p>Bendungan Karet Cisirih, Kp. Cukang RT.09/RW.02, Desa Kamasan, Kecamatan Cinangka, Kabupaten Serang, Provinsi Banten 42167</p>
            </div>
        </div>

        <div class="title">
            <h3>DAFTAR HONORARIUM PEMBINA EKSTRAKURIKULER</h3>
            <p>Bulan: <strong>{{ $monthNames[$month] }} {{ $year }}</strong> &bull; Tahun Pelajaran {{ $activeYear->name ?? '-' }}</p>
        </div>

        <table class="data">
            <thead>
                <tr>
                    <th style="width:30px;">No</th>
                    <th>Nama Pembina</th>
                    <th>Ekstrakurikuler</th>
                    <th style="width:65px;">Tipe</th>
                    <th style="width:50px;">Hadir</th>
                    <th style="width:85px;">Tarif / Sesi</th>
                    <th style="width:95px;">Total Honor</th>
                    <th style="width:85px;">Tanda Tangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rows as $i => $row)
                <tr>
                    <td style="text-align:center;">{{ $i + 1 }}</td>
                    <td><strong>{{ $row['user']->name }}</strong></td>
                    <td>{{ $row['eskul_name'] }}</td>
                    <td style="text-align:center;">{{ $row['coach_type'] === 'external' ? 'Luar' : 'Internal' }}</td>
                    <td style="text-align:center;">{{ $row['sessions_count'] }}x</td>
                    <td style="text-align:right;">Rp {{ number_format($row['rate'], 0, ',', '.') }}</td>
                    <td style="text-align:right;"><strong>Rp {{ number_format($row['total_amount'], 0, ',', '.') }}</strong></td>
                    <td style="height:24px;"></td>
                </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr style="background:#f8fafc; font-weight:bold;">
                    <td colspan="4" style="text-align:right;">TOTAL KESELURUHAN</td>
                    <td style="text-align:center;">{{ $grand_total_sessions }}x</td>
                    <td></td>
                    <td style="text-align:right;">Rp {{ number_format($grand_total_amount, 0, ',', '.') }}</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>

        @php
            $headmasterSetting = \App\Models\Setting::where('key', 'headmaster_name')->value('value');
            $headmasterUser = \App\Models\User::where('role', 'headmaster')->first();
            $headmasterName = !empty($headmasterSetting) ? $headmasterSetting : ($headmasterUser ? $headmasterUser->name : 'Nur\'asiah, S.Pd.I');
        @endphp
        <div class="sig-wrap">
            <div class="sig-col">
                <p>Mengetahui,</p>
                <p><strong>Kepala Sekolah</strong></p>
                <div class="sig-space"></div>
                <p><strong><u>{{ $headmasterName }}</u></strong></p>
            </div>
            <div class="sig-col">
                <p>Cinangka, {{ now()->translatedFormat('d F Y') }}</p>
                <p><strong>Koordinator Ekstrakurikuler,</strong></p>
                <div class="sig-space"></div>
                <p><strong><u>Najibudin, S.Pd</u></strong></p>
            </div>
        </div>
    </div>
</body>
</html>
