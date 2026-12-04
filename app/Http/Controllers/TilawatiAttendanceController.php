<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\MentoringGroup;
use App\Models\Student;
use App\Models\TilawatiAttendance;
use App\Models\TilawatiSession;
use App\Models\MunaqisyExaminer;
use App\Models\MunaqisySchedule;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class TilawatiAttendanceController extends Controller
{
    protected static bool $tableChecked = false;

    /**
     * Memastikan tabel tilawati_sessions dan tilawati_attendances ada secara otomatis (self-healing)
     */
    public static function ensureTableExists(): void
    {
        if (self::$tableChecked) {
            return;
        }
        self::$tableChecked = true;

        try {
            if (!Schema::hasTable('tilawati_sessions')) {
                Schema::create('tilawati_sessions', function (Blueprint $table) {
                    $table->id();
                    $table->unsignedBigInteger('mentoring_group_id');
                    $table->unsignedBigInteger('academic_year_id')->nullable();
                    $table->string('semester', 5)->nullable();
                    $table->date('session_date');
                    $table->string('jilid', 50)->default('Jilid 1');
                    $table->unsignedSmallInteger('peraga_page_start')->default(1);
                    $table->unsignedSmallInteger('peraga_page_end')->default(4); // Acuan 4 Halaman Alat Peraga (fleksibel)
                    $table->unsignedSmallInteger('buku_page')->default(1);        // Acuan 1 Halaman Buku Tilawati (fleksibel)
                    $table->unsignedSmallInteger('buku_page_end')->nullable();    // Untuk percepatan > 1 halaman
                    $table->text('notes')->nullable();
                    $table->unsignedBigInteger('recorded_by')->nullable();
                    $table->timestamps();

                    $table->unique(['mentoring_group_id', 'session_date'], 'unique_tilawati_group_session');
                    $table->index(['mentoring_group_id', 'session_date']);
                    $table->index('academic_year_id');
                });
            } else {
                if (!Schema::hasColumn('tilawati_sessions', 'buku_page_end')) {
                    Schema::table('tilawati_sessions', function (Blueprint $table) {
                        $table->unsignedSmallInteger('buku_page_end')->nullable()->after('buku_page');
                    });
                }
                if (!Schema::hasColumn('tilawati_sessions', 'semester')) {
                    Schema::table('tilawati_sessions', function (Blueprint $table) {
                        $table->string('semester', 5)->nullable()->after('academic_year_id');
                    });
                }
            }

            if (!Schema::hasTable('tilawati_attendances')) {
                Schema::create('tilawati_attendances', function (Blueprint $table) {
                    $table->id();
                    $table->unsignedBigInteger('tilawati_session_id')->nullable();
                    $table->unsignedBigInteger('mentoring_group_id');
                    $table->unsignedBigInteger('student_id');
                    $table->unsignedBigInteger('academic_year_id')->nullable();
                    $table->string('semester', 5)->nullable();
                    $table->date('session_date');
                    $table->enum('status', ['hadir', 'sakit', 'izin', 'alpha'])->default('hadir');
                    $table->string('jilid', 50)->default('Jilid 1');
                    $table->string('peraga_pages', 50)->nullable();
                    $table->unsignedSmallInteger('buku_page')->nullable();
                    $table->unsignedSmallInteger('buku_page_end')->nullable();
                    $table->decimal('score', 5, 2)->nullable();
                    $table->boolean('is_passed')->default(true);
                    $table->enum('action', ['lanjut', 'ulang'])->default('lanjut');
                    $table->string('tugas_besok')->nullable();
                    $table->text('notes')->nullable();
                    $table->unsignedBigInteger('recorded_by')->nullable();
                    $table->timestamps();

                    $table->unique(['mentoring_group_id', 'student_id', 'session_date'], 'unique_tilawati_attendance');
                    $table->index(['mentoring_group_id', 'session_date']);
                    $table->index(['student_id', 'session_date']);
                    $table->index('academic_year_id');
                });
            } else {
                if (!Schema::hasColumn('tilawati_attendances', 'buku_page_end')) {
                    Schema::table('tilawati_attendances', function (Blueprint $table) {
                        $table->unsignedSmallInteger('buku_page_end')->nullable()->after('buku_page');
                    });
                }
                if (!Schema::hasColumn('tilawati_attendances', 'semester')) {
                    Schema::table('tilawati_attendances', function (Blueprint $table) {
                        $table->string('semester', 5)->nullable()->after('academic_year_id');
                    });
                }
            }
        } catch (\Throwable $e) {
            // Silently continue if schema manipulation fails
        }
    }

    /**
     * Memeriksa hak akses user ke kelompok Tilawati
     */
    private function checkGroupAccess(MentoringGroup $group, bool $mustBeMentor = false): void
    {
        $user = Auth::user();
        if ($user->role === 'teacher') {
            $isMentor = ($group->mentor_user_id == $user->id) || (trim(strtolower($group->mentor_name ?? '')) == trim(strtolower($user->name)));
            if ($mustBeMentor) {
                if (!$isMentor) {
                    abort(403, 'Akses ditolak. Anda bukan pembimbing kelompok Tilawati ini.');
                }
            } else {
                $isHomeroom = !empty($user->homeroom_class);
                $hasStudentInClass = false;
                if ($isHomeroom) {
                    $hasStudentInClass = $group->students()->where('class', $user->homeroom_class)->exists();
                }
                if (!$isMentor && !$hasStudentInClass) {
                    abort(403, 'Akses ditolak. Anda tidak memiliki akses ke kelompok Tilawati ini.');
                }
            }
        }
    }

    /**
     * Terapkan filter periode (tanggal / bulan / semester) pada query TilawatiSession atau TilawatiAttendance
     */
    public static function applyPeriodFilter($query, string $filterMode, ?string $filterDate, ?int $filterMonth, ?int $filterYear, ?string $filterSemester)
    {
        if ($filterMode === 'date' && !empty($filterDate)) {
            $query->whereDate('session_date', $filterDate);
        } elseif ($filterMode === 'month' && !empty($filterMonth) && !empty($filterYear)) {
            $query->whereMonth('session_date', $filterMonth)
                  ->whereYear('session_date', $filterYear);
        } elseif ($filterMode === 'semester' && !empty($filterSemester)) {
            $sem = (string) $filterSemester;
            $query->where(function ($q) use ($sem) {
                $q->where('semester', $sem)
                  ->orWhere(function ($sub) use ($sem) {
                      $sub->whereNull('semester');
                      if ($sem === '1') {
                          $sub->whereMonth('session_date', '>=', 7);
                      } else {
                          $sub->whereMonth('session_date', '<=', 6);
                      }
                  });
            });
        }
        return $query;
    }

    /**
     * Hitung statistik ketercapaian kelompok Tilawati secara akurat & akuntabel
     */
    public static function computeGroupStats(MentoringGroup $group, $yearId = null, array $filters = []): array
    {
        $filterMode     = $filters['filter_mode'] ?? 'all';
        $filterDate     = $filters['filter_date'] ?? null;
        $filterMonth    = isset($filters['filter_month']) ? (int) $filters['filter_month'] : null;
        $filterYear     = isset($filters['filter_year']) ? (int) $filters['filter_year'] : null;
        $filterSemester = $filters['filter_semester'] ?? null;

        $sessionsQuery = TilawatiSession::where('mentoring_group_id', $group->id)
            ->when($yearId, fn($q) => $q->where('academic_year_id', $yearId));
        self::applyPeriodFilter($sessionsQuery, $filterMode, $filterDate, $filterMonth, $filterYear, $filterSemester);
        $sessions = $sessionsQuery->orderBy('session_date', 'desc')->get();

        $attQuery = TilawatiAttendance::where('mentoring_group_id', $group->id)
            ->when($yearId, fn($q) => $q->where('academic_year_id', $yearId));
        self::applyPeriodFilter($attQuery, $filterMode, $filterDate, $filterMonth, $filterYear, $filterSemester);
        $attendances = $attQuery->get();

        $totalSessions = $sessions->count();
        $totalRecords  = $attendances->count();
        $hadirCount    = $attendances->where('status', 'hadir')->count();
        $sakitCount    = $attendances->where('status', 'sakit')->count();
        $izinCount     = $attendances->where('status', 'izin')->count();
        $alphaCount    = $attendances->where('status', 'alpha')->count();

        $hadirAtts     = $attendances->where('status', 'hadir');
        $passedCount   = $hadirAtts->where('is_passed', true)->count();
        $repeatCount   = $hadirAtts->where('is_passed', false)->count();

        $scoredAtts    = $hadirAtts->filter(fn($a) => $a->score !== null);
        $avgScore      = $scoredAtts->isNotEmpty() ? round($scoredAtts->avg('score'), 1) : 0;

        $attendanceRate = $totalRecords > 0 ? round(($hadirCount / $totalRecords) * 100) : 0;
        $passingRate    = $hadirCount > 0 ? round(($passedCount / $hadirCount) * 100) : 0;

        $latestSession = $sessions->first();
        $latestPosition = $latestSession
            ? ($latestSession->jilid . ' • Peraga ' . $latestSession->peraga_label . ' • Buku ' . $latestSession->buku_label)
            : ($group->target_level ?: 'Belum ada sesi');

        return [
            'total_sessions'   => $totalSessions,
            'total_students'   => $group->students()->count(),
            'total_records'    => $totalRecords,
            'hadir_count'      => $hadirCount,
            'sakit_count'      => $sakitCount,
            'izin_count'       => $izinCount,
            'alpha_count'      => $alphaCount,
            'attendance_rate'  => $attendanceRate,
            'passed_count'     => $passedCount,
            'repeat_count'     => $repeatCount,
            'passing_rate'     => $passingRate,
            'avg_score'        => $avgScore,
            'latest_session'   => $latestSession,
            'latest_position'  => $latestPosition,
        ];
    }

    /**
     * Format pesan WhatsApp hasil pembelajaran harian Tilawati untuk dibagikan ke grup mentoring
     */
    public static function generateWhatsappMessage(
        MentoringGroup $group,
        string $date,
        string $jilid,
        int $peragaStart,
        int $peragaEnd,
        int $bukuStart,
        int $bukuEnd,
        array $studentsSummary,
        ?string $mentorName = null
    ): string {
        $formattedDate = \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y');
        $peragaCount = max(1, $peragaEnd - $peragaStart + 1);
        $bukuCount = max(1, $bukuEnd - $bukuStart + 1);
        $peragaStr = $peragaEnd > $peragaStart ? "Hal {$peragaStart} - {$peragaEnd}" : "Hal {$peragaStart}";
        $bukuStr = $bukuEnd > $bukuStart ? "Hal {$bukuStart} - {$bukuEnd}" : "Hal {$bukuStart}";

        $hadirCount = 0;
        $passedCount = 0;
        $repeatCount = 0;
        foreach ($studentsSummary as $s) {
            if (($s['status'] ?? '') === 'hadir') {
                $hadirCount++;
                if (($s['action'] ?? 'lanjut') === 'lanjut') {
                    $passedCount++;
                } else {
                    $repeatCount++;
                }
            }
        }
        $passPct = $hadirCount > 0 ? round(($passedCount / $hadirCount) * 100) : 0;

        $waMessage = "*REKAPAN PEMBELAJARAN TILAWATI SDIT AN NADZIR*\n";
        $waMessage .= "━━━━━━━━━━━━━━━━━━━━━\n";
        $waMessage .= "📖 *Kelompok:* {$group->name}\n";
        $waMessage .= "👨‍🏫 *Pembimbing:* " . ($mentorName ?: ($group->mentor_name ?: '-')) . "\n";
        $waMessage .= "📅 *Hari, Tanggal:* {$formattedDate}\n";
        $waMessage .= "📚 *Tingkat / Jilid:* {$jilid}\n";
        $waMessage .= "📋 *Materi Hari Ini:*\n";
        $waMessage .= "   • Alat Peraga: *{$peragaStr}* ({$peragaCount} Halaman)\n";
        $waMessage .= "   • Buku Tilawati: *{$bukuStr}* ({$bukuCount} Halaman)\n";
        $waMessage .= "─────────────────────\n";
        $waMessage .= "📊 *Statistik Ketercapaian:*\n";
        $waMessage .= "• Hadir: {$hadirCount} siswa\n";
        $waMessage .= "• Lanjut (≥ 70%): {$passedCount} siswa ({$passPct}%)\n";
        if ($repeatCount > 0) {
            $waMessage .= "• Mengulang (< 70%): {$repeatCount} siswa\n";
        }
        $waMessage .= "─────────────────────\n";
        $waMessage .= "*Catatan Evaluasi Siswa:*\n";

        foreach ($studentsSummary as $idx => $s) {
            $no = $idx + 1;
            if (($s['status'] ?? '') === 'hadir') {
                $badge = ($s['action'] ?? 'lanjut') === 'lanjut' ? '✅ Lanjut' : '🔄 Mengulang';
                $scoreText = isset($s['score']) && $s['score'] !== null ? " (Nilai: {$s['score']})" : "";
                $waMessage .= "{$no}. *{$s['name']}*: {$badge}{$scoreText}\n";
                if (!empty($s['notes'])) {
                    $waMessage .= "   _Catatan: {$s['notes']}_\n";
                }
            } else {
                $stLabel = strtoupper($s['status'] ?? '-');
                $waMessage .= "{$no}. *{$s['name']}*: ⚠️ {$stLabel}\n";
            }
        }

        $waMessage .= "━━━━━━━━━━━━━━━━━━━━━\n";
        $waMessage .= "Barakallahu Fiikum. Mohon Ayah/Bunda mendampingi ananda muroja'ah bacaan di rumah.\n";

        return $waMessage;
    }

    /**
     * Halaman Riwayat Sesi & Rekapan Filter (Per Tanggal, Bulan, Semester) Tilawati Kelompok
     */
    public function index(Request $request, MentoringGroup $group)
    {
        self::ensureTableExists();
        $this->checkGroupAccess($group);

        $activeYear = AcademicYear::where('is_active', true)->first();
        $yearId = $request->input('year_id', $activeYear?->id);

        $filterMode     = $request->input('filter_mode', 'all'); // all | date | month | semester
        $filterDate     = $request->input('filter_date', date('Y-m-d'));
        $filterMonth    = (int) $request->input('filter_month', date('n'));
        $filterYear     = (int) $request->input('filter_year', date('Y'));
        $filterSemester = $request->input('filter_semester', (string) ($activeYear->active_semester ?? '1'));

        $sessionsQuery = TilawatiSession::where('mentoring_group_id', $group->id)
            ->when($yearId, fn($q) => $q->where('academic_year_id', $yearId))
            ->withCount([
                'attendances as total_students',
                'attendances as hadir_count' => fn($q) => $q->where('status', 'hadir'),
                'attendances as passed_count' => fn($q) => $q->where('status', 'hadir')->where('is_passed', true),
                'attendances as repeat_count' => fn($q) => $q->where('status', 'hadir')->where('is_passed', false),
            ]);

        self::applyPeriodFilter($sessionsQuery, $filterMode, $filterDate, $filterMonth, $filterYear, $filterSemester);
        $sessions = $sessionsQuery->orderBy('session_date', 'desc')->get();

        $groupStats = self::computeGroupStats($group, $yearId, [
            'filter_mode'     => $filterMode,
            'filter_date'     => $filterDate,
            'filter_month'    => $filterMonth,
            'filter_year'     => $filterYear,
            'filter_semester' => $filterSemester,
        ]);

        // Detail per siswa sesuai filter aktif
        $students = $group->students()->orderBy('class')->orderBy('name')->get();
        $attQuery = TilawatiAttendance::where('mentoring_group_id', $group->id)
            ->when($yearId, fn($q) => $q->where('academic_year_id', $yearId));
        self::applyPeriodFilter($attQuery, $filterMode, $filterDate, $filterMonth, $filterYear, $filterSemester);
        $filteredAttendances = $attQuery->orderBy('session_date', 'asc')->get()->groupBy('student_id');

        $studentRecaps = [];
        foreach ($students as $st) {
            $stAtts = $filteredAttendances->get($st->id, collect());
            $hadir  = $stAtts->where('status', 'hadir')->count();
            $sakit  = $stAtts->where('status', 'sakit')->count();
            $izin   = $stAtts->where('status', 'izin')->count();
            $alpha  = $stAtts->where('status', 'alpha')->count();
            $passed = $stAtts->where('status', 'hadir')->where('is_passed', true)->count();
            $repeat = $stAtts->where('status', 'hadir')->where('is_passed', false)->count();
            $scored = $stAtts->where('status', 'hadir')->filter(fn($a) => $a->score !== null);
            $avg    = $scored->isNotEmpty() ? round($scored->avg('score'), 1) : '-';
            $rate   = $hadir > 0 ? round(($passed / $hadir) * 100) : 0;
            $first  = $stAtts->first();
            $last   = $stAtts->last();

            $studentRecaps[$st->id] = [
                'hadir'        => $hadir,
                'sakit'        => $sakit,
                'izin'         => $izin,
                'alpha'        => $alpha,
                'passed'       => $passed,
                'repeat'       => $repeat,
                'avg_score'    => $avg,
                'passing_rate' => $rate,
                'first_pos'    => $first ? "{$first->jilid} ({$first->buku_label})" : '-',
                'last_pos'     => $last ? "{$last->jilid} ({$last->buku_label})" : '-',
            ];
        }

        $monthNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        $academicYears = AcademicYear::orderBy('name', 'desc')->get();
        $selectedYear = AcademicYear::find($yearId);
        $totalSiswa = $students->count();

        // Cek apakah ada jadwal munaqosah aktif untuk pendaftaran 1 kelompok
        $munaqosahSchedules = MunaqisySchedule::with('examiner.user')
            ->where('status', '!=', 'inactive')
            ->whereIn('exam_type', ['all', 'tilawati'])
            ->orderBy('day_name')
            ->get();

        $examiners = MunaqisyExaminer::with('user')->where('status', 'active')->get();

        return view('tilawati.attendance_index', compact(
            'group', 'sessions', 'academicYears', 'selectedYear', 'yearId', 'totalSiswa',
            'munaqosahSchedules', 'examiners', 'groupStats', 'students', 'studentRecaps',
            'filterMode', 'filterDate', 'filterMonth', 'filterYear', 'filterSemester', 'monthNames'
        ));
    }

    /**
     * Form Input Sesi Pertemuan Harian (4 Halaman Alat Peraga + 1 Halaman Buku Tilawati)
     */
    public function create(Request $request, MentoringGroup $group)
    {
        self::ensureTableExists();
        $this->checkGroupAccess($group, true);

        $activeYear = AcademicYear::where('is_active', true)->first();
        $yearId = $request->input('year_id', $activeYear?->id);
        $date = $request->input('date', date('Y-m-d'));

        $students = $group->students()->orderBy('class')->orderBy('name')->get();

        // Cek apakah sudah ada sesi di tanggal ini
        $existingSession = TilawatiSession::where('mentoring_group_id', $group->id)
            ->where('session_date', $date)
            ->first();

        $existingAttendances = TilawatiAttendance::where('mentoring_group_id', $group->id)
            ->where('session_date', $date)
            ->get()
            ->keyBy('student_id');

        // Deteksi jilid kelompok & halaman terakhir
        $jilid = $group->target_level ?: 'Jilid 1';
        if ($existingSession) {
            $jilid = $existingSession->jilid;
            $peragaStart = $existingSession->peraga_page_start;
            $peragaEnd = $existingSession->peraga_page_end;
            $bukuPage = $existingSession->buku_page;
            $bukuPageEnd = $existingSession->buku_page_end ?: $bukuPage;
        } else {
            // Ambil sesi terakhir kelompok ini untuk auto-increment halaman
            $lastSession = TilawatiSession::where('mentoring_group_id', $group->id)
                ->where('session_date', '<', $date)
                ->orderBy('session_date', 'desc')
                ->first();

            if ($lastSession) {
                $jilid = $lastSession->jilid;
                // Acuan default: 4 halaman alat peraga dan 1 halaman buku (fleksibel saat pengisian)
                $peragaStart = $lastSession->peraga_page_end + 1;
                $peragaEnd = $peragaStart + 3;
                $lastBukuEnd = $lastSession->buku_page_end ?: $lastSession->buku_page;
                $bukuPage = $lastBukuEnd + 1;
                $bukuPageEnd = $bukuPage;
            } else {
                $peragaStart = 1;
                $peragaEnd = 4;
                $bukuPage = 1;
                $bukuPageEnd = 1;
            }
        }

        $academicYears = AcademicYear::orderBy('name', 'desc')->get();

        return view('tilawati.attendance_form', compact(
            'group', 'students', 'existingSession', 'existingAttendances', 'date', 'yearId',
            'academicYears', 'jilid', 'peragaStart', 'peragaEnd', 'bukuPage', 'bukuPageEnd'
        ));
    }

    /**
     * Simpan / Update Sesi Pertemuan Harian Tilawati & Evaluasi Siswa
     */
    public function store(Request $request, MentoringGroup $group)
    {
        self::ensureTableExists();
        $this->checkGroupAccess($group, true);

        $request->validate([
            'session_date'       => 'required|date',
            'academic_year_id'   => 'required|exists:academic_years,id',
            'jilid'              => 'required|string|max:50',
            'peraga_page_start'  => 'required|integer|min:1',
            'peraga_page_end'    => 'required|integer|min:1|gte:peraga_page_start',
            'buku_page'          => 'required|integer|min:1',
            'buku_page_end'      => 'nullable|integer|min:1|gte:buku_page',
            'session_notes'      => 'nullable|string',
            'attendance'         => 'required|array',
            'attendance.*.status'=> 'required|in:hadir,sakit,izin,alpha',
            'attendance.*.score' => 'nullable|numeric|min:0|max:100',
            'attendance.*.notes' => 'nullable|string|max:500',
        ]);

        $date = $request->session_date;
        $yearId = $request->academic_year_id;
        $activeYearObj = AcademicYear::find($yearId);
        $semester = $request->input('semester') ?: ($activeYearObj?->active_semester ?? ((int) date('n', strtotime($date)) >= 7 ? '1' : '2'));
        $userId = Auth::id();
        $jilid = $request->jilid;
        $peragaStart = (int) $request->peraga_page_start;
        $peragaEnd = (int) $request->peraga_page_end;
        $bukuPage = (int) $request->buku_page;
        $bukuPageEnd = $request->filled('buku_page_end') ? (int) $request->buku_page_end : $bukuPage;
        $peragaStr = $peragaEnd > $peragaStart ? "Hal {$peragaStart} - {$peragaEnd}" : "Hal {$peragaStart}";
        $bukuStr = $bukuPageEnd > $bukuPage ? "Hal {$bukuPage} - {$bukuPageEnd}" : "Hal {$bukuPage}";

        DB::beginTransaction();
        try {
            // 1. Simpan Header Sesi Tilawati
            $session = TilawatiSession::updateOrCreate(
                [
                    'mentoring_group_id' => $group->id,
                    'session_date'       => $date,
                ],
                [
                    'academic_year_id'   => $yearId,
                    'semester'           => (string) $semester,
                    'jilid'              => $jilid,
                    'peraga_page_start'  => $peragaStart,
                    'peraga_page_end'    => $peragaEnd,
                    'buku_page'          => $bukuPage,
                    'buku_page_end'      => $bukuPageEnd,
                    'notes'              => $request->session_notes,
                    'recorded_by'        => $userId,
                ]
            );

            $studentsSummary = [];

            // 2. Simpan Evaluasi Siswa
            foreach ($request->attendance as $studentId => $data) {
                $status = $data['status'];
                $score = isset($data['score']) && trim($data['score']) !== '' ? (float) $data['score'] : null;
                $studentNotes = trim($data['notes'] ?? '');

                // Aturan Kelulusan Pertemuan Tilawati:
                // Skor >= 70% => LANJUT
                // Skor < 70% => MENGULANG
                $isPassed = ($score !== null) ? ($score >= 70) : true;
                $action = $isPassed ? 'lanjut' : 'ulang';

                // Rekomendasi Tugas Besok
                if ($action === 'lanjut') {
                    $nextPeragaStart = $peragaEnd + 1;
                    $nextPeragaEnd = $nextPeragaStart + 3;
                    $nextBuku = $bukuPageEnd + 1;
                    $tugasBesok = "Lanjut ke Peraga Hal {$nextPeragaStart}-{$nextPeragaEnd}, Buku {$jilid} Hal {$nextBuku}";
                } else {
                    $tugasBesok = "Mengulang Peraga {$peragaStr}, Buku {$jilid} {$bukuStr}";
                }

                TilawatiAttendance::updateOrCreate(
                    [
                        'mentoring_group_id' => $group->id,
                        'student_id'         => $studentId,
                        'session_date'       => $date,
                    ],
                    [
                        'tilawati_session_id'=> $session->id,
                        'academic_year_id'   => $yearId,
                        'semester'           => (string) $semester,
                        'status'             => $status,
                        'jilid'              => $jilid,
                        'peraga_pages'       => $peragaStr,
                        'buku_page'          => $bukuPage,
                        'buku_page_end'      => $bukuPageEnd,
                        'score'              => $score,
                        'is_passed'          => $isPassed,
                        'action'             => $action,
                        'tugas_besok'        => $tugasBesok,
                        'notes'              => $studentNotes !== '' ? $studentNotes : null,
                        'recorded_by'        => $userId,
                    ]
                );

                $st = Student::find($studentId);
                if ($st) {
                    $studentsSummary[] = [
                        'name' => $st->name,
                        'status' => $status,
                        'score' => $score,
                        'action' => $action,
                        'notes' => $studentNotes,
                    ];
                }
            }

            DB::commit();

            ActivityLog::log('Tilawati', 'Input Sesi', "Pembimbing menginput pertemuan Tilawati kelompok {$group->name} tanggal {$date}: Peraga {$peragaStr}, Buku {$bukuStr}");

            $formattedDate = \Carbon\Carbon::parse($date)->translatedFormat('l, d F Y');
            $waMessage = self::generateWhatsappMessage(
                $group,
                $date,
                $jilid,
                $peragaStart,
                $peragaEnd,
                $bukuPage,
                $bukuPageEnd,
                $studentsSummary,
                Auth::user()->name
            );

            $waPayload = [
                'group_name'   => $group->name,
                'session_date' => $date,
                'message'      => $waMessage,
                'wa_url'       => "https://api.whatsapp.com/send?text=" . urlencode($waMessage),
            ];

            if ($request->input('redirect_to') === 'workspace') {
                return redirect()->route('tilawati-groups.index', [
                    'group_id'   => $group->id,
                    'date'       => $date,
                    'open_share' => 1,
                ])
                ->with('success', "Alhamdulillah! Pertemuan Tilawati tanggal {$formattedDate} berhasil disimpan.")
                ->with('tilawati_wa_share', $waPayload);
            }

            return redirect()->route('tilawati.attendance.session', ['group' => $group->id, 'date' => $date])
                ->with('success', "Alhamdulillah! Pertemuan Tilawati tanggal {$formattedDate} berhasil disimpan.")
                ->with('tilawati_wa_share', $waPayload);

        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->withInput()->with('error', 'Gagal menyimpan data pertemuan: ' . $e->getMessage());
        }
    }

    /**
     * Tampilan Detail Sesi Pertemuan Tilawati
     */
    public function showSession(Request $request, MentoringGroup $group)
    {
        self::ensureTableExists();
        $this->checkGroupAccess($group);

        $date = $request->input('date', date('Y-m-d'));
        $session = TilawatiSession::where('mentoring_group_id', $group->id)
            ->where('session_date', $date)
            ->first();

        $attendances = TilawatiAttendance::with('student')
            ->where('mentoring_group_id', $group->id)
            ->where('session_date', $date)
            ->get();

        if (!$session && $attendances->isEmpty()) {
            return redirect()->route('tilawati.attendance.create', ['group' => $group->id, 'date' => $date])
                ->with('info', "Belum ada rekapan sesi pada tanggal {$date}. Silakan isi form di bawah ini.");
        }

        $hadirCount = $attendances->where('status', 'hadir')->count();
        $passedCount = $attendances->where('status', 'hadir')->where('is_passed', true)->count();
        $repeatCount = $attendances->where('status', 'hadir')->where('is_passed', false)->count();

        $summaryList = $attendances->map(function ($a) {
            return [
                'name'   => $a->student?->name ?? '-',
                'status' => $a->status,
                'score'  => $a->score,
                'action' => $a->action,
                'notes'  => $a->notes,
            ];
        })->values()->toArray();

        $waMessage = self::generateWhatsappMessage(
            $group,
            $date,
            $session?->jilid ?? ($group->target_level ?: 'Jilid 1'),
            (int) ($session?->peraga_page_start ?? 1),
            (int) ($session?->peraga_page_end ?? 4),
            (int) ($session?->buku_page ?? 1),
            (int) ($session?->buku_page_end ?: ($session?->buku_page ?? 1)),
            $summaryList,
            $group->mentor_name
        );

        $waShare = [
            'group_name'   => $group->name,
            'session_date' => $date,
            'message'      => $waMessage,
            'wa_url'       => "https://api.whatsapp.com/send?text=" . urlencode($waMessage),
        ];

        return view('tilawati.attendance_session', compact(
            'group', 'session', 'attendances', 'date', 'hadirCount', 'passedCount', 'repeatCount', 'waShare'
        ));
    }

    /**
     * Hapus Sesi Pertemuan Tilawati
     */
    public function destroySession(Request $request, MentoringGroup $group)
    {
        self::ensureTableExists();
        $this->checkGroupAccess($group, true);

        $date = $request->input('date');
        if (!$date) {
            return back()->with('error', 'Tanggal sesi tidak valid.');
        }

        DB::beginTransaction();
        try {
            TilawatiAttendance::where('mentoring_group_id', $group->id)
                ->where('session_date', $date)
                ->delete();

            TilawatiSession::where('mentoring_group_id', $group->id)
                ->where('session_date', $date)
                ->delete();

            DB::commit();
            return redirect()->route('tilawati.attendance.index', $group->id)
                ->with('success', "Sesi pertemuan Tilawati tanggal {$date} berhasil dihapus.");
        } catch (\Throwable $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal menghapus sesi: ' . $e->getMessage());
        }
    }

    /**
     * Rekap Bulanan Tilawati: Matriks kehadiran, ketuntasan (Lanjut/Ulang), dan progress per halaman
     */
    public function monthly(Request $request, MentoringGroup $group)
    {
        self::ensureTableExists();
        $this->checkGroupAccess($group);

        $activeYear = AcademicYear::where('is_active', true)->first();
        $yearId = $request->input('year_id', $activeYear?->id);
        $month = (int) $request->input('month', date('n'));
        $year = (int) $request->input('year', date('Y'));

        $academicYears = AcademicYear::orderBy('name', 'desc')->get();
        $students = $group->students()->orderBy('class')->orderBy('name')->get();

        // Ambil semua sesi dalam bulan tersebut
        $sessions = TilawatiSession::where('mentoring_group_id', $group->id)
            ->whereMonth('session_date', $month)
            ->whereYear('session_date', $year)
            ->orderBy('session_date')
            ->get();

        $sessionDates = $sessions->pluck('session_date')->map(fn($d) => $d->format('Y-m-d'))->toArray();

        // Ambil absensi dan nilai siswa pada tanggal-tanggal tersebut
        $attendances = TilawatiAttendance::where('mentoring_group_id', $group->id)
            ->whereIn('session_date', $sessionDates)
            ->get()
            ->groupBy('student_id');

        // Kalkulasi Statistik Bulanan per Siswa
        $studentStats = [];
        foreach ($students as $st) {
            $stAtts = $attendances->get($st->id, collect());
            $totalPresent = $stAtts->where('status', 'hadir')->count();
            $totalPassed = $stAtts->where('status', 'hadir')->where('is_passed', true)->count();
            $totalRepeat = $stAtts->where('status', 'hadir')->where('is_passed', false)->count();
            $totalSessions = count($sessionDates);
            $percentage = $totalSessions > 0 ? round(($totalPassed / $totalSessions) * 100) : 0;
            
            // Posisi halaman terakhir
            $lastAtt = $stAtts->sortByDesc('session_date')->first();
            $lastPosition = $lastAtt ? "{$lastAtt->jilid} {$lastAtt->buku_label}" : "-";

            $studentStats[$st->id] = [
                'present' => $totalPresent,
                'passed'  => $totalPassed,
                'repeat'  => $totalRepeat,
                'percentage' => $percentage,
                'last_position' => $lastPosition,
            ];
        }

        $monthNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        return view('tilawati.monthly_recap', compact(
            'group', 'students', 'sessions', 'attendances', 'month', 'year', 'yearId',
            'academicYears', 'monthNames', 'studentStats'
        ));
    }

    /**
     * Rekap Semester Tilawati: Capaian Jilid awal vs akhir & Deteksi Lulus Jilid 6 untuk Munaqosah
     */
    public function semester(Request $request, MentoringGroup $group)
    {
        self::ensureTableExists();
        $this->checkGroupAccess($group);

        $activeYear = AcademicYear::where('is_active', true)->first();
        $yearId = $request->input('year_id', $activeYear?->id);
        $semester = $request->input('semester', '1'); // 1 = Ganjil, 2 = Genap

        $academicYears = AcademicYear::orderBy('name', 'desc')->get();
        $students = $group->students()->orderBy('class')->orderBy('name')->get();

        // Ambil semua absensi semester ini (dengan filter semester yang akurat)
        $attQuery = TilawatiAttendance::where('mentoring_group_id', $group->id)
            ->when($yearId, fn($q) => $q->where('academic_year_id', $yearId));
        self::applyPeriodFilter($attQuery, 'semester', null, null, null, (string) $semester);
        $attendances = $attQuery->orderBy('session_date')->get()->groupBy('student_id');

        $sessQuery = TilawatiSession::where('mentoring_group_id', $group->id)
            ->when($yearId, fn($q) => $q->where('academic_year_id', $yearId));
        self::applyPeriodFilter($sessQuery, 'semester', null, null, null, (string) $semester);
        $totalSessions = $sessQuery->count();

        $studentRecaps = [];
        $readyForMunaqosahCount = 0;

        foreach ($students as $st) {
            $stAtts = $attendances->get($st->id, collect());
            $firstAtt = $stAtts->first();
            $lastAtt = $stAtts->last();

            $initialPosition = $firstAtt ? "{$firstAtt->jilid} {$firstAtt->buku_label}" : ($group->target_level ?: 'Jilid 1');
            $finalPosition = $lastAtt ? "{$lastAtt->jilid} {$lastAtt->buku_label}" : $initialPosition;

            $totalPresent = $stAtts->where('status', 'hadir')->count();
            $totalPassed = $stAtts->where('status', 'hadir')->where('is_passed', true)->count();
            $totalRepeat = $stAtts->where('status', 'hadir')->where('is_passed', false)->count();

            $rate = $totalPresent > 0 ? round(($totalPassed / $totalPresent) * 100) : 0;

            // Deteksi Tuntas Jilid 6 (Siap Munaqosah Tilawati)
            // Kriteria: Berada di Jilid 6 dengan capaian halaman >= 40 atau kelompok target Jilid 6 dengan rata-rata lanjut tinggi
            $isJilid6 = stripos($finalPosition, 'Jilid 6') !== false || stripos($group->target_level ?? '', 'Jilid 6') !== false;
            $isMunaqosahReady = $isJilid6 && ($rate >= 70 || ($lastAtt && $lastAtt->buku_page >= 35));

            if ($isMunaqosahReady) {
                $readyForMunaqosahCount++;
            }

            $studentRecaps[$st->id] = [
                'initial'   => $initialPosition,
                'final'     => $finalPosition,
                'present'   => $totalPresent,
                'passed'    => $totalPassed,
                'repeat'    => $totalRepeat,
                'rate'      => $rate,
                'is_ready'  => $isMunaqosahReady,
            ];
        }

        // Ambil penguji dan jadwal munaqosah untuk modal kolektif
        $munaqosahSchedules = MunaqisySchedule::with('examiner.user')
            ->where('status', '!=', 'inactive')
            ->whereIn('exam_type', ['all', 'tilawati'])
            ->orderBy('day_name')
            ->get();

        $examiners = MunaqisyExaminer::with('user')->where('status', 'active')->get();

        return view('tilawati.semester_recap', compact(
            'group', 'students', 'totalSessions', 'studentRecaps', 'yearId', 'semester',
            'academicYears', 'readyForMunaqosahCount', 'munaqosahSchedules', 'examiners'
        ));
    }

    /**
     * Cetak Lembar Rekap Sesi Pertemuan
     */
    public function printSession(Request $request, MentoringGroup $group)
    {
        self::ensureTableExists();
        $this->checkGroupAccess($group);

        $date = $request->input('date', date('Y-m-d'));
        $session = TilawatiSession::where('mentoring_group_id', $group->id)
            ->where('session_date', $date)
            ->firstOrFail();

        $attendances = TilawatiAttendance::with('student')
            ->where('mentoring_group_id', $group->id)
            ->where('session_date', $date)
            ->get();

        return view('tilawati.print_session', compact('group', 'session', 'attendances', 'date'));
    }

    /**
     * Cetak Lembar Rekap Bulanan
     */
    public function printMonthly(Request $request, MentoringGroup $group)
    {
        self::ensureTableExists();
        $this->checkGroupAccess($group);

        $activeYear = AcademicYear::where('is_active', true)->first();
        $yearId = $request->input('year_id', $activeYear?->id);
        $month = (int) $request->input('month', date('n'));
        $year = (int) $request->input('year', date('Y'));

        $students = $group->students()->orderBy('class')->orderBy('name')->get();
        $sessions = TilawatiSession::where('mentoring_group_id', $group->id)
            ->whereMonth('session_date', $month)
            ->whereYear('session_date', $year)
            ->orderBy('session_date')
            ->get();

        $sessionDates = $sessions->pluck('session_date')->map(fn($d) => $d->format('Y-m-d'))->toArray();
        $attendances = TilawatiAttendance::where('mentoring_group_id', $group->id)
            ->whereIn('session_date', $sessionDates)
            ->get()
            ->groupBy('student_id');

        $monthNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        return view('tilawati.print_monthly', compact(
            'group', 'students', 'sessions', 'attendances', 'month', 'year', 'monthNames'
        ));
    }
}
