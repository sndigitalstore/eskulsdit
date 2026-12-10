<?php

namespace App\Http\Controllers;

use App\Models\AcademicYear;
use App\Models\ActivityLog;
use App\Models\Eskul;
use App\Models\Setting;
use App\Models\TeacherAttendance;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class EskulHonorariumController extends Controller
{
    protected static bool $tablesChecked = false;

    /**
     * Memastikan tabel pengaturan tarif dan pembayaran honorarium eskul tersedia (self-healing)
     */
    public static function ensureTablesExist(): void
    {
        if (self::$tablesChecked) {
            return;
        }
        self::$tablesChecked = true;

        try {
            if (!Schema::hasTable('eskul_honor_rates')) {
                Schema::create('eskul_honor_rates', function (Blueprint $table) {
                    $table->id();
                    $table->unsignedBigInteger('user_id')->unique();
                    $table->enum('coach_type', ['internal', 'external'])->default('internal');
                    $table->unsignedInteger('custom_rate')->nullable();
                    $table->string('notes', 255)->nullable();
                    $table->timestamps();
                });
            }

            if (!Schema::hasTable('eskul_honor_payments')) {
                Schema::create('eskul_honor_payments', function (Blueprint $table) {
                    $table->id();
                    $table->unsignedBigInteger('user_id');
                    $table->unsignedBigInteger('academic_year_id')->nullable();
                    $table->unsignedTinyInteger('month');
                    $table->unsignedSmallInteger('year');
                    $table->unsignedInteger('total_sessions')->default(0);
                    $table->unsignedInteger('rate_per_session')->default(0);
                    $table->integer('bonus')->default(0);
                    $table->integer('deduction')->default(0);
                    $table->unsignedInteger('total_amount')->default(0);
                    $table->enum('status', ['draft', 'paid'])->default('draft');
                    $table->timestamp('paid_at')->nullable();
                    $table->unsignedBigInteger('paid_by')->nullable();
                    $table->string('notes', 255)->nullable();
                    $table->timestamps();

                    $table->unique(['user_id', 'month', 'year'], 'unique_eskul_honor_payment');
                });
            }
        } catch (\Throwable $e) {
            // Ignore if schema check fails
        }
    }

    private function checkAdminAccess(): void
    {
        if (!Auth::check() || Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Fitur Honorarium Pembina Eskul hanya dapat diakses oleh Kesiswaan / Admin.');
        }
    }

    public static function getDefaultRates(): array
    {
        $internal = (int) (Setting::where('key', 'eskul_honor_internal_rate')->value('value') ?: 50000);
        $external = (int) (Setting::where('key', 'eskul_honor_external_rate')->value('value') ?: 100000);
        return [
            'internal' => $internal,
            'external' => $external,
        ];
    }

    /**
     * Hitung rekap honorarium bulanan seluruh pembina (atau 1 pembina spesifik)
     */
    public static function calculateMonthlyHonor(int $month, int $year, ?int $onlyUserId = null): array
    {
        self::ensureTablesExist();
        $defaults = self::getDefaultRates();

        $attendances = TeacherAttendance::whereMonth('date', $month)
            ->whereYear('date', $year)
            ->get();

        // Kumpulkan sesi hadir per user_id (termasuk guru pengganti jika ada)
        $sessionsByUser = [];
        foreach ($attendances as $att) {
            $st = strtolower(trim($att->status ?? ''));
            if (!empty($att->substitute_user_id)) {
                $uid = (int) $att->substitute_user_id;
                $sessionsByUser[$uid][] = [
                    'date' => $att->date,
                    'type' => 'Pengganti',
                    'note' => $att->note,
                ];
            } elseif (in_array($st, ['present', 'hadir'])) {
                $uid = (int) $att->user_id;
                $sessionsByUser[$uid][] = [
                    'date' => $att->date,
                    'type' => 'Hadir',
                    'note' => $att->note,
                ];
            }
        }

        // Daftar pembina eskul
        $coachQuery = User::where(function ($q) use ($sessionsByUser) {
            $q->whereNotNull('eskul_id');
            if (!empty($sessionsByUser)) {
                $q->orWhereIn('id', array_keys($sessionsByUser));
            }
        });
        if ($onlyUserId) {
            $coachQuery->where('id', $onlyUserId);
        }
        $coaches = $coachQuery->orderBy('name')->get();

        $ratesMap = DB::table('eskul_honor_rates')->get()->keyBy('user_id');
        $paymentsMap = DB::table('eskul_honor_payments')
            ->where('month', $month)
            ->where('year', $year)
            ->get()
            ->keyBy('user_id');

        $eskulsById = Eskul::pluck('name', 'id')->toArray();

        $rows = [];
        $grandTotalAmount = 0;
        $grandTotalSessions = 0;
        $paidCount = 0;

        foreach ($coaches as $coach) {
            $rateRow = $ratesMap->get($coach->id);
            $coachType = $rateRow ? $rateRow->coach_type : 'internal';
            $customRate = ($rateRow && $rateRow->custom_rate !== null) ? (int) $rateRow->custom_rate : null;
            $effectiveRate = $customRate !== null
                ? $customRate
                : ($coachType === 'external' ? $defaults['external'] : $defaults['internal']);

            $userSessions = $sessionsByUser[$coach->id] ?? [];
            $sessionCount = count($userSessions);
            $baseAmount = $sessionCount * $effectiveRate;

            $payment = $paymentsMap->get($coach->id);
            $bonus = $payment ? (int) $payment->bonus : 0;
            $deduction = $payment ? (int) $payment->deduction : 0;
            $status = $payment ? $payment->status : 'draft';
            $paidAt = $payment ? $payment->paid_at : null;
            $notes = $payment ? $payment->notes : ($rateRow->notes ?? null);

            $totalAmount = max(0, $baseAmount + $bonus - $deduction);

            $grandTotalAmount += $totalAmount;
            $grandTotalSessions += $sessionCount;
            if ($status === 'paid') {
                $paidCount++;
            }

            $rows[] = [
                'user'           => $coach,
                'eskul_name'     => $coach->eskul_id ? ($eskulsById[$coach->eskul_id] ?? '-') : 'Pembina / Pengganti',
                'coach_type'     => $coachType,
                'custom_rate'    => $customRate,
                'rate'           => $effectiveRate,
                'sessions_count' => $sessionCount,
                'sessions'       => $userSessions,
                'base_amount'    => $baseAmount,
                'bonus'          => $bonus,
                'deduction'      => $deduction,
                'total_amount'   => $totalAmount,
                'status'         => $status,
                'paid_at'        => $paidAt,
                'notes'          => $notes,
            ];
        }

        return [
            'rows'                 => $rows,
            'defaults'             => $defaults,
            'grand_total_amount'   => $grandTotalAmount,
            'grand_total_sessions' => $grandTotalSessions,
            'paid_count'           => $paidCount,
            'coach_count'          => count($rows),
        ];
    }

    public function index(Request $request)
    {
        $this->checkAdminAccess();
        self::ensureTablesExist();

        $month = (int) $request->input('month', date('n'));
        $year = (int) $request->input('year', date('Y'));
        $activeYear = AcademicYear::where('is_active', true)->first();

        $data = self::calculateMonthlyHonor($month, $year);

        $monthNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        return view('eskuls.honorarium.index', array_merge($data, [
            'month'      => $month,
            'year'       => $year,
            'monthNames' => $monthNames,
            'activeYear' => $activeYear,
        ]));
    }

    public function updateDefaults(Request $request)
    {
        $this->checkAdminAccess();
        $request->validate([
            'internal_rate' => 'required|integer|min:0',
            'external_rate' => 'required|integer|min:0',
        ]);

        Setting::updateOrCreate(['key' => 'eskul_honor_internal_rate'], ['value' => (string) $request->internal_rate]);
        Setting::updateOrCreate(['key' => 'eskul_honor_external_rate'], ['value' => (string) $request->external_rate]);

        ActivityLog::log('Honorarium', 'Update Tarif Default', "Mengubah tarif default honorarium eskul: Internal Rp " . number_format($request->internal_rate, 0, ',', '.') . ", Luar Rp " . number_format($request->external_rate, 0, ',', '.'));

        return back()->with('success', 'Tarif default honorarium pembina berhasil diperbarui.');
    }

    public function updateCoachRate(Request $request, User $user)
    {
        $this->checkAdminAccess();
        self::ensureTablesExist();

        $request->validate([
            'coach_type'  => 'required|in:internal,external',
            'custom_rate' => 'nullable|integer|min:0',
            'notes'       => 'nullable|string|max:255',
        ]);

        DB::table('eskul_honor_rates')->updateOrInsert(
            ['user_id' => $user->id],
            [
                'coach_type'  => $request->coach_type,
                'custom_rate' => $request->filled('custom_rate') ? (int) $request->custom_rate : null,
                'notes'       => $request->notes,
                'updated_at'  => now(),
                'created_at'  => now(),
            ]
        );

        ActivityLog::log('Honorarium', 'Update Tarif Pembina', "Mengatur tipe/tarif honorarium untuk {$user->name} ({$request->coach_type})");

        return back()->with('success', "Pengaturan tarif untuk {$user->name} berhasil disimpan.");
    }

    public function savePayment(Request $request, User $user)
    {
        $this->checkAdminAccess();
        self::ensureTablesExist();

        $request->validate([
            'month'     => 'required|integer|min:1|max:12',
            'year'      => 'required|integer|min:2020|max:2100',
            'bonus'     => 'nullable|integer|min:0',
            'deduction' => 'nullable|integer|min:0',
            'status'    => 'required|in:draft,paid',
            'notes'     => 'nullable|string|max:255',
        ]);

        $month = (int) $request->month;
        $year = (int) $request->year;
        $calc = self::calculateMonthlyHonor($month, $year, $user->id);
        $row = $calc['rows'][0] ?? null;

        $sessionsCount = $row ? $row['sessions_count'] : 0;
        $rate = $row ? $row['rate'] : 0;
        $base = $sessionsCount * $rate;
        $bonus = (int) ($request->bonus ?? 0);
        $deduction = (int) ($request->deduction ?? 0);
        $totalAmount = max(0, $base + $bonus - $deduction);
        $activeYear = AcademicYear::where('is_active', true)->first();

        DB::table('eskul_honor_payments')->updateOrInsert(
            ['user_id' => $user->id, 'month' => $month, 'year' => $year],
            [
                'academic_year_id' => $activeYear?->id,
                'total_sessions'   => $sessionsCount,
                'rate_per_session' => $rate,
                'bonus'            => $bonus,
                'deduction'        => $deduction,
                'total_amount'     => $totalAmount,
                'status'           => $request->status,
                'paid_at'          => $request->status === 'paid' ? now() : null,
                'paid_by'          => $request->status === 'paid' ? Auth::id() : null,
                'notes'            => $request->notes,
                'updated_at'       => now(),
                'created_at'       => now(),
            ]
        );

        ActivityLog::log('Honorarium', 'Update Pembayaran', "Memperbarui honorarium {$user->name} bulan {$month}/{$year} (Status: {$request->status}, Total: Rp " . number_format($totalAmount, 0, ',', '.') . ")");

        return back()->with('success', "Data honorarium {$user->name} berhasil diperbarui.");
    }

    public function print(Request $request)
    {
        $this->checkAdminAccess();
        self::ensureTablesExist();

        $month = (int) $request->input('month', date('n'));
        $year = (int) $request->input('year', date('Y'));
        $activeYear = AcademicYear::where('is_active', true)->first();

        $data = self::calculateMonthlyHonor($month, $year);

        $monthNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];

        return view('eskuls.honorarium.print', array_merge($data, [
            'month'      => $month,
            'year'       => $year,
            'monthNames' => $monthNames,
            'activeYear' => $activeYear,
        ]));
    }
}
