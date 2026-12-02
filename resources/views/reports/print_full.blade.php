<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Lengkap Kelas {{ $class }}</title>
    <style>
        body { font-family: 'Times New Roman', serif; font-size: 10pt; color: #000; }
        /* Reset for Print */
        @media print {
            .no-print { display: none; }
            @page { margin: 1.2cm; size: A4; }
            tr { page-break-inside: avoid; }
        }
        
        /* Table Styles from Index */
        table { width: 100%; border-collapse: collapse; font-family: 'Times New Roman', serif; font-size: 9.5pt; margin-top: 15px; }
        table, th, td { border: 1px solid #333; }
        th { background-color: #f8f9fa; color: #333; font-weight: bold; text-align: center; padding: 6px; }
        td { padding: 6px; vertical-align: middle; line-height: 1.3; }
        
        .no-print { margin: 20px 0; padding: 10px; background: #eee; border: 1px solid #ddd; text-align: right; font-family: sans-serif; }
        .btn { padding: 8px 15px; cursor: pointer; background: #333; color: #fff; border: none; border-radius: 4px; font-size: 10pt; text-decoration: none; display: inline-block;}
        .btn-close { background: #d32f2f; }
        .btn-print { background: #27ae60; }

        /* Stats Box */
        .stats-box {
            background: #f8f9fa; 
            padding: 10px; 
            border: 1px solid #999; 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            font-family: 'Times New Roman', serif; 
            font-size: 10pt;
            margin-bottom: 5px;
        }
        .calistung-inline {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 8pt;
            font-weight: bold;
            background: #f8fafc;
            border: 1px solid #cbd5e1;
            padding: 2px 5px;
            border-radius: 4px;
            white-space: nowrap;
        }
        .calistung-inline span b { font-weight: 800; }
        .cal-b { color: #c2410c; }
        .cal-t { color: #15803d; }
        .cal-h { color: #1d4ed8; }
    </style>
</head>
<body>
    <div class="no-print">
        <span style="float: left; color: #666; font-style: italic;">Laporan Lengkap (Nilai & Absensi)</span>
        <button onclick="window.print()" class="btn btn-print">🖨️ Cetak / Simpan PDF</button>
        <button onclick="window.close()" class="btn btn-close">Tutup</button>
    </div>

    <!-- KOP SURAT RESMI -->
    <div class="print-header" style="font-family: 'Times New Roman', serif; margin-bottom: 20px;">
        <table style="border: none; width: 100%; margin-top: 0;">
            <tr style="border: none;">
                <td style="border: none; width: 80px; vertical-align: middle; padding: 0;">
                    <img src="{{ asset('logo.png') }}" style="height: 70px; width: auto;">
                </td>
                <td style="border: none; text-align: left; vertical-align: middle; padding-left: 15px;">
                    <h3 style="margin: 0; font-size: 11pt; font-weight: bold; color: #555; text-transform: uppercase; letter-spacing: 1px;">AN NADZIR ISLAMIC SCHOOL</h3>
                    <h2 style="margin: 0; font-size: 20pt; font-weight: bold; color: #333; line-height: 1.2;">SDIT AN NADZIR</h2>
                    <p style="margin: 2px 0 5px 0; font-size: 8.5pt; color: #555;">Bendungan Karet Cisirih, Kp. Cukang RT.09/RW.02, Desa Kamasan, Kecamatan Cinangka, Kabupaten Serang, Provinsi Banten 42167</p>
                    <p style="margin: 5px 0 0; font-size: 12pt; color: #000; text-transform: uppercase; letter-spacing: 1px; font-weight: bold;">Laporan Evaluasi Ekstrakurikuler Siswa</p>
                    <p style="margin: 0; font-size: 11pt; color: #555;">
                        @php
                            $semesterText = 'Semester 1 & 2';
                            if ($period == '1') $semesterText = 'Semester 1';
                            if ($period == '2') $semesterText = 'Semester 2';
                        @endphp
                        {{ $semesterText }} | Tahun Pelajaran {{ $yearName }}
                    </p>
                </td>
                <td style="border: none; text-align: right; vertical-align: middle;">
                    <div style="font-family: sans-serif; font-size: 16pt; font-weight: bold; border: 2px solid #333; padding: 5px 20px; border-radius: 8px; display: inline-block;">
                        KELAS {{ $class }}
                    </div>
                </td>
            </tr>
        </table>
        <div style="border-bottom: 4px solid #3498db; margin-top: 15px; margin-bottom: 2px;"></div>
        <div style="border-bottom: 1px solid #3498db; margin-bottom: 15px;"></div>
    </div>

    <!-- Stats -->
    <div class="stats-box">
        <div style="text-align: left;">
            <strong style="display: block;">Statistik Kelas {{ $class }}</strong>
            <span>Total Siswa: {{ $students->count() }} orang</span>
        </div>
        <div style="text-align: center;">
             @php
                $totalEskuls = \App\Models\Eskul::whereHas('students', function($q) use ($class) {
                    $q->where('class', $class);
                })->count();
            @endphp
            <strong style="display: block;">Jumlah Eskul: {{ $totalEskuls }}</strong>
        </div>
        <div style="text-align: right; max-width: 40%;">
             @php
                $activeEskuls = \App\Models\Eskul::whereHas('students', function($q) use ($class) {
                    $q->where('class', $class);
                })->pluck('name')->take(3);
            @endphp
            <span>Eskul: {{ $activeEskuls->implode(', ') }}{{ $totalEskuls > 3 ? ', dll' : '' }}</span>
        </div>
    </div>

    <!-- Main Table -->
    @php
        $hasCalistungFull = false;
        $formatFullGradeHtml = function($grade) use (&$hasCalistungFull) {
            if (!$grade || $grade->score === null || $grade->score === '') {
                return '-';
            }

            $raw = trim((string) $grade->score);
            $calData = null;

            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                if (isset($decoded['reading']) || isset($decoded['writing']) || isset($decoded['counting'])) {
                    $calData = [
                        'B' => $decoded['reading'] ?? '-',
                        'T' => $decoded['writing'] ?? '-',
                        'H' => $decoded['counting'] ?? '-',
                    ];
                } else {
                    $items = [];
                    foreach ($decoded as $k => $v) {
                        $items[] = e($k) . ':' . e($v);
                    }
                    return '<span class="calistung-inline">' . implode(' | ', $items) . '</span>';
                }
            } elseif (str_contains($raw, ':') || str_contains($raw, '|')) {
                $parts = preg_split('/[|,]/', $raw);
                $parsed = [];
                foreach ($parts as $part) {
                    $sub = explode(':', $part, 2);
                    if (count($sub) === 2) {
                        $k = strtoupper(trim($sub[0]));
                        $v = trim($sub[1]);
                        if (in_array($k, ['B', 'READING', 'MEMBACA'])) $parsed['B'] = $v;
                        elseif (in_array($k, ['T', 'WRITING', 'MENULIS'])) $parsed['T'] = $v;
                        elseif (in_array($k, ['H', 'COUNTING', 'BERHITUNG'])) $parsed['H'] = $v;
                    }
                }
                if (!empty($parsed)) {
                    $calData = [
                        'B' => $parsed['B'] ?? '-',
                        'T' => $parsed['T'] ?? '-',
                        'H' => $parsed['H'] ?? '-',
                    ];
                } else {
                    return '<span class="calistung-inline">' . e($raw) . '</span>';
                }
            }

            if ($calData !== null) {
                $hasCalistungFull = true;
                return '<span class="calistung-inline">'
                    . '<span class="cal-b">B:<b>' . e($calData['B']) . '</b></span>'
                    . '<span class="cal-t">T:<b>' . e($calData['T']) . '</b></span>'
                    . '<span class="cal-h">H:<b>' . e($calData['H']) . '</b></span>'
                    . '</span>';
            }

            if (strlen($raw) > 3) {
                return '<span style="font-size: 8pt;">' . e($raw) . '</span>';
            }
            return '<b>' . e($raw) . '</b>';
        };
    @endphp
    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 25%; text-align: left;">Nama Lengkap</th>
                <th style="width: 15%; text-align: left;">Ekstrakurikuler</th>
                <th style="width: 10%;">Sm 1</th>
                <th style="width: 10%;">Sm 2</th>
                <!-- Attendance Stats -->
                <th style="width: 5%;">H</th>
                <th style="width: 5%;">S</th>
                <th style="width: 5%;">I</th>
                <th style="width: 5%;">A</th>
                
                <th style="width: 15%; text-align: left;">Prestasi & Penghargaan</th>
                <th style="width: 10%; text-align: left;">Pembina / Jadwal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($students as $index => $student)
                @php
                    // Merge Current Eskuls + Historical Eskuls from Grades + Attendance
                    $currentEskuls = $student->eskuls;
                    $historicalEskuls = $student->grades->map(function($grade) {
                        return $grade->eskul;
                    })->filter(); // remove nulls if any grade has no eskul
                    
                    $attendanceEskuls = \App\Models\Eskul::whereIn('id', \App\Models\Attendance::where('student_id', $student->id)
                        ->where('academic_year_id', $yearId)
                        ->pluck('eskul_id')
                        ->toArray())->get();
                    
                    // Combine and Unique by ID
                    $allEskuls = $currentEskuls->merge($historicalEskuls)->merge($attendanceEskuls)->unique('id')->sortBy('name');
                @endphp

                @if($allEskuls->isEmpty())
                <tr>
                    <td style="text-align: center;">{{ $index + 1 }}</td>
                    <td style="white-space: nowrap;">{{ $student->name }}</td>
                    <td style="color: #999;">-</td>
                    <td style="text-align: center;">-</td>
                    <td style="text-align: center;">-</td>
                    <td>-</td>
                    <td>-</td>
                    <td>-</td>
                    <td>-</td>
                    <td>-</td>
                </tr>
                @else
                    @foreach($allEskuls as $i => $eskul)
                        @php
                            $grade1 = $student->grades->where('eskul_id', $eskul->id)->where('type', 'sas1')->first();
                            $grade2 = $student->grades->where('eskul_id', $eskul->id)->where('type', 'sas2')->first();

                            // Calculate Attendance
                            $attQuery = \App\Models\Attendance::where('student_id', $student->id)
                                ->where('eskul_id', $eskul->id)
                                ->where(function($q) use ($yearId) {
                                    $q->where('academic_year_id', $yearId)->orWhereNull('academic_year_id');
                                });

                            if ($period != 'all') {
                                $attQuery->where(function($q) use ($period) {
                                    $q->where('semester', $period)->orWhereNull('semester');
                                });
                            }

                            $attendanceCounts = $attQuery
                                ->selectRaw('status, count(*) as count')
                                ->groupBy('status')
                                ->pluck('count', 'status');
                            
                            $h = $attendanceCounts['present'] ?? 0;
                            $s = $attendanceCounts['sick'] ?? 0;
                            $i_perm = $attendanceCounts['permission'] ?? 0;
                            $a = $attendanceCounts['absent'] ?? 0;

                            // Helper for formatting (Copied logic)
                            // We need to redefine or pass helper. 
                            // Since this is a new file, we define specific helpers here or use raw php
                        @endphp
                        <tr>
                            @if($loop->first)
                                <td rowspan="{{ $allEskuls->count() }}" style="vertical-align: middle; text-align: center;">{{ $index + 1 }}</td>
                                <td rowspan="{{ $allEskuls->count() }}" style="vertical-align: middle;">
                                    <strong>{{ $student->name }}</strong>
                                </td>
                            @endif
                            <td>{{ $eskul->name }}</td>
                            
                            <!-- Grades -->
                            <td style="text-align: center; white-space: nowrap;">
                                {!! $formatFullGradeHtml($grade1) !!}
                            </td>
                            <td style="text-align: center; white-space: nowrap;">
                                {!! $formatFullGradeHtml($grade2) !!}
                            </td>
                            
                            <!-- Attendance -->
                            <td style="text-align: center;">{{ $h }}</td>
                            <td style="text-align: center;">{{ $s }}</td>
                            <td style="text-align: center;">{{ $i_perm }}</td>
                            <td style="text-align: center;">{{ $a }}</td>

                            <td style="vertical-align: top; padding: 4px;">
                                @php
                                    $studentAchievements = \App\Models\Achievement::where('student_id', $student->id)
                                        ->where(function($q) use ($yearId) {
                                            $q->where('academic_year_id', $yearId)->orWhereNull('academic_year_id');
                                        });
                                    
                                    if ($period != 'all') {
                                        $studentAchievements->where('semester', $period);
                                    }

                                    $achieved = $studentAchievements->orderBy('date', 'desc')->get();
                                @endphp
                                
                                @if($achieved->isEmpty())
                                    <span style="color: #ccc; font-size: 7pt;">-</span>
                                @else
                                    <div style="font-size: 7.5pt; color: #2c3e50; line-height: 1.1;">
                                        @foreach($achieved as $ach)
                                            <div style="margin-bottom: 2px;">
                                                • <b>{{ $ach->name }}</b> 
                                                <span style="color: #7f8c8d;">({{ $ach->level }})</span>
                                                @if($period == 'all')
                                                    <small style="border: 0.5px solid #ccc; padding: 0 2px; border-radius: 2px;">Sm {{ $ach->semester }}</small>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </td>

                            <td style="font-size: 8pt; color: #555;">
                                @php
                                    // Determine which semester data to show. If 'all', use '2' (latest/active) or logic based on current date.
                                    // Or better: Show both if different? For now, let's follow user request to match the semester context.
                                    // If period is specific (1 or 2), use it. If 'all', use 2 (final report usually reflects end state).
                                    $effSem = ($period == 'all') ? '2' : $period;
                                    $iName = $eskul->getInstructorAt($yearId, $effSem);
                                    $sSched = $eskul->getScheduleAt($yearId, $effSem);
                                @endphp
                                {{ $iName ?? '-' }}
                                @if($sSched)
                                <br><span style="color: #2980b9;">{{ $sSched }}</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                @endif
            @endforeach
        </tbody>
    </table>

    @if($hasCalistungFull)
        <div style="font-family: Arial, Helvetica, sans-serif; font-size: 8pt; color: #475569; margin-top: 6px;">
            <strong>Keterangan Nilai Calistung:</strong>
            <span class="cal-b"><b>B</b></span> = Membaca &nbsp;|&nbsp;
            <span class="cal-t"><b>T</b></span> = Menulis &nbsp;|&nbsp;
            <span class="cal-h"><b>H</b></span> = Berhitung
        </div>
    @endif
    
    <!-- Footer Tanda Tangan -->
    @php
        $headmasterSetting = \App\Models\Setting::where('key', 'headmaster_name')->value('value');
        $headmasterUser = \App\Models\User::where('role', 'headmaster')->first();
        $headmasterName = !empty($headmasterSetting) ? $headmasterSetting : ($headmasterUser ? $headmasterUser->name : 'Nur\'asiah, S.Pd.I');
        $currentDateIndo = \Carbon\Carbon::now()->isoFormat('D MMMM Y');
    @endphp
    <div style="margin-top: 30px; display: flex; justify-content: space-between; font-family: 'Times New Roman', serif; font-size: 10pt;">
        <div style="text-align: center; width: 220px;">
            <p style="margin-bottom: 50px;">Mengetahui,<br><b>Kepala SDIT AN NADZIR</b></p>
            <p style="font-weight: bold; text-decoration: underline; margin-bottom: 2px;">
                {{ $headmasterName }}
            </p>
        </div>
        <div style="text-align: center; width: 220px;">
            <p style="margin-bottom: 50px;">Cinangka, {{ $currentDateIndo }}<br><b>Wali Kelas {{ $class }}</b></p>
            <p style="font-weight: bold; text-decoration: underline; margin-bottom: 2px;">
                {{ $homeroomTeacherName ?? '_________________________' }}
            </p>
        </div>
    </div>
    
    <div style="text-align: right; font-size: 8pt; color: #aaa; margin-top: 20px;">
        Dicetak pada: {{ date('d/m/Y H:i') }}
    </div>
</body>
</html>
