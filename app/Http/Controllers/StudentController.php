<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Imports\StudentsImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Auth;

class StudentController extends Controller
{
    /**
     * Memastikan hanya Admin, Kepala Sekolah, Kurikulum, dan Tata Usaha (TU) yang dapat mengelola data siswa.
     */
    private function checkManagerRole()
    {
        $user = Auth::user();
        if (!$user || !in_array($user->role, ['admin', 'headmaster', 'curriculum', 'tu'])) {
            abort(403, 'Akses dibatasi. Manajemen data siswa hanya dapat dikelola oleh Administrator, Tata Usaha, dan Tim Kurikulum.');
        }
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        if ($user && !in_array($user->role, ['admin', 'headmaster', 'curriculum', 'tu'])) {
            return redirect()->route('dashboard')->with('error', 'Akses dibatasi. Pengelolaan data siswa dilakukan oleh Administrator, Tata Usaha, atau Tim Kurikulum.');
        }

        $status = $request->input('status', 'active');
        // Scope to active academic year only, eager load eskuls
        $baseQuery = \App\Models\Student::activeYear()->with('eskuls');

        if ($status !== 'all') {
             $baseQuery->where('status', $status);
        }

        $totalActive = (clone $baseQuery)->count();
        $totalMale = (clone $baseQuery)->where('gender', 'L')->count();
        $totalFemale = (clone $baseQuery)->where('gender', 'P')->count();
        $totalFullDay = (clone $baseQuery)->where('school_program', 'Full Day')->count();
        $totalBoarding = (clone $baseQuery)->where('school_program', 'Boarding')->count();

        $query = clone $baseQuery;

        if ($request->filled('class')) {
            $query->where('students.class', $request->class);
        }

        if ($request->has('search') && !empty($request->search)) {
            $searchRaw = $request->search;
            $search = str_replace(' ', '%', $searchRaw);

            $query->where(function($q) use ($search, $searchRaw) {
                $q->where('students.name', 'like', "%{$search}%")
                  ->orWhere('students.class', 'like', "%{$search}%")
                  ->orWhere('students.nis', 'like', "%{$searchRaw}%")
                  ->orWhere('students.nisn', 'like', "%{$searchRaw}%")
                  ->orWhere('students.father_name', 'like', "%{$search}%")
                  ->orWhere('students.mother_name', 'like', "%{$search}%")
                  ->orWhere('students.address', 'like', "%{$search}%");
            });
        }

        $perPage = (int)$request->input('per_page', 25);
        $students = $query->paginate($perPage)->withQueryString();

        $availableClasses = \App\Models\Student::activeYear()
            ->select('class')
            ->whereNotNull('class')
            ->where('class', '!=', '')
            ->distinct()
            ->orderBy('class')
            ->pluck('class');

        return view('students.index', compact(
            'students', 'status', 'totalActive', 'totalMale', 'totalFemale', 'totalFullDay', 'totalBoarding', 'availableClasses'
        ));
    }

    public function backup()
    {
        $this->checkManagerRole();

        $activeYear = \App\Models\AcademicYear::where('is_active', true)->first();
        if (!$activeYear) {
            return back()->with('error', 'Tidak ada tahun ajaran aktif untuk dibackup.');
        }

        $filename = 'Backup_Data_Siswa_' . str_replace(['/', ' '], '_', $activeYear->name) . '_' . date('Ymd_His') . '.xlsx';
        
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\ActiveYearBackup($activeYear->id), $filename);
    }

    public function create()
    {
        $this->checkManagerRole();

        $activeYear = \App\Models\AcademicYear::where('is_active', true)->first();
        $allEskuls = collect();
        if ($activeYear) {
            $allEskuls = \App\Models\Eskul::where('academic_year_id', $activeYear->id)->orderBy('name')->get();
        }
        if ($allEskuls->isEmpty()) {
            $allEskuls = \App\Models\Eskul::orderBy('name')->get();
        }
        return view('students.create', compact('allEskuls'));
    }

    public function store(Request $request)
    {
        $this->checkManagerRole();

        // Get active year first so we can validate NIS uniqueness within active year
        $activeYear = \App\Models\AcademicYear::where('is_active', true)->first();
        if (!$activeYear) {
            return back()->withErrors(['msg' => 'Tidak ada tahun ajaran aktif. Silakan hubungi admin.'])->withInput();
        }

        $validated = $request->validate([
            'nis' => [
                'required', 'string', 'max:30',
                // NIS must be unique within the active academic year only
                Rule::unique('students', 'nis')->where('academic_year_id', $activeYear->id),
            ],
            'nisn' => 'nullable|string|max:30',
            'name' => 'required|string|max:255',
            'class' => 'required|string|max:50',
            'gender' => 'nullable|string|max:10',
            'birth_place_date' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:1000',
            'previous_school' => 'nullable|string|max:255',
            'father_name' => 'nullable|string|max:255',
            'mother_name' => 'nullable|string|max:255',
            'father_job' => 'nullable|string|max:255',
            'mother_job' => 'nullable|string|max:255',
            'father_phone' => 'nullable|string|max:50',
            'mother_phone' => 'nullable|string|max:50',
            'parent_phone' => 'nullable|string|max:50',
            'admission_date' => 'nullable|string|max:100',
            'school_program' => 'nullable|string|max:50',
            'eskul_1_id' => 'nullable|exists:eskuls,id',
            'eskul_name' => 'nullable|string|max:255',
            'instructor_name' => 'nullable|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ]);

        // Auto-create/find SchoolClass so it stays registered
        $className = trim($validated['class']);
        \App\Models\SchoolClass::firstOrCreate(['name' => $className]);

        // Check if student with same name and class already exists in active year
        $studentObject = \App\Models\Student::activeYear()
                                      ->where('name', $validated['name'])
                                      ->where('class', $className)
                                      ->first();

        // If student exists, check if they are already enrolled in THIS YEAR
        if ($studentObject) {
             // Check pivot for YEAR only
             $isEnrolled = \Illuminate\Support\Facades\DB::table('student_eskul')
                ->where('student_id', $studentObject->id)
                ->where('academic_year_id', $activeYear->id)
                ->exists();

             if ($isEnrolled) {
                  return back()->withErrors(['name' => 'Siswa tersebut sudah terdaftar di tahun ajaran ini!'])->withInput();
             } else {
                  // Not enrolled in this year yet. We will proceed to ENROLL them.
                  $student = $studentObject;
             }
        } else {
             // Create new student (academic_year_id auto-filled by model boot event)
             $photoPath = null;
             if ($request->hasFile('photo')) {
                 $photoPath = \App\Services\ImageOptimizer::optimizeAndStore($request->file('photo'), 'students', 800, 82);
             }

             $student = \App\Models\Student::create([
                'academic_year_id' => $activeYear->id,
                'nis' => $validated['nis'],
                'nisn' => $validated['nisn'] ?? null,
                'name' => $validated['name'],
                'class' => $className,
                'gender' => $validated['gender'] ?? null,
                'birth_place_date' => $validated['birth_place_date'] ?? null,
                'address' => $validated['address'] ?? null,
                'previous_school' => $validated['previous_school'] ?? null,
                'father_name' => $validated['father_name'] ?? null,
                'mother_name' => $validated['mother_name'] ?? null,
                'father_job' => $validated['father_job'] ?? null,
                'mother_job' => $validated['mother_job'] ?? null,
                'father_phone' => $validated['father_phone'] ?? null,
                'mother_phone' => $validated['mother_phone'] ?? null,
                'parent_phone' => $validated['parent_phone'] ?? ($validated['father_phone'] ?? ($validated['mother_phone'] ?? null)),
                'admission_date' => $validated['admission_date'] ?? null,
                'school_program' => $validated['school_program'] ?? null,
                'photo' => $photoPath,
            ]);
        }

        // Handle Eskul attachment (if dropdown selected or custom name typed)
        if (!empty($validated['eskul_1_id'])) {
            $student->eskuls()->attach($validated['eskul_1_id'], [
                'academic_year_id' => $activeYear->id,
                'semester' => $activeYear->active_semester ?? '1'
            ]);
        } elseif (!empty($validated['eskul_name'])) {
            $eskul = \App\Models\Eskul::firstOrCreate(
                [
                    'name' => trim($validated['eskul_name']),
                    'academic_year_id' => $activeYear->id
                ],
                ['instructor_name' => $validated['instructor_name'] ?? null]
            );
            
            if (!empty($validated['instructor_name']) && $eskul->wasRecentlyCreated === false) {
                 $eskul->update(['instructor_name' => $validated['instructor_name']]);
            }

            $student->eskuls()->attach($eskul->id, [
                'academic_year_id' => $activeYear->id,
                'semester' => $activeYear->active_semester ?? '1'
            ]);
        }

        \App\Models\ActivityLog::log('Students', 'Create', "Menambahkan siswa: {$student->name} (Kelas {$student->class})");

        $redirectUrl = ($request->input('from') === 'dashboard' || (Auth::check() && Auth::user()->role === 'tu'))
            ? route('dashboard')
            : route('students.index');
        return redirect($redirectUrl)->with('success', 'Data siswa berhasil ditambahkan!');
    }

    public function store_bulk(Request $request)
    {
        $this->checkManagerRole();

        $data = $request->input('bulk_data');
        if (!$data) {
            return back()->withErrors(['bulk_data' => 'Data kosong!']);
        }

        $rows = explode("\n", $data);
        $count = 0;

        $activeYear = \App\Models\AcademicYear::where('is_active', true)->first();
        if (!$activeYear) {
               return back()->withErrors(['msg' => 'Tidak ada tahun ajaran aktif.']);
        }

        foreach ($rows as $row) {
            $row = trim($row);
            if (empty($row)) continue;

            // Format: Name [TAB] Class [TAB] Eskul [TAB] Instructor
            $cols = explode("\t", $row);
            
            if (count($cols) >= 3) {
                $name = trim($cols[0]);
                $class = trim($cols[1]);
                
                // Validate Class
                if (!\App\Models\SchoolClass::where('name', $class)->exists()) {
                     continue; // Skip invalid classes
                }

                $eskulName = trim($cols[2]);
                $instructorName = isset($cols[3]) ? trim($cols[3]) : null;

                // Check for existing student
                // Match existing student in active year only
                $existingStudent = \App\Models\Student::activeYear()
                    ->where('name', $name)->where('class', $class)->first();
                
                if ($existingStudent) {
                    $student = $existingStudent;
                    
                    // Check if already enrolled in this YEAR
                    $isEnrolled = \Illuminate\Support\Facades\DB::table('student_eskul')
                        ->where('student_id', $student->id)
                        ->where('academic_year_id', $activeYear->id)
                        ->exists();

                    if ($isEnrolled) {
                        // Skip strictly to avoid duplicates in same year
                        continue;
                    }
                } else {
                    $student = \App\Models\Student::create([
                        'academic_year_id' => $activeYear->id,
                        'name' => $name,
                        'class' => $class,
                    ]);
                }

                $eskul = \App\Models\Eskul::firstOrCreate(
                    [
                        'name' => $eskulName,
                        'academic_year_id' => $activeYear->id
                    ],
                    ['instructor_name' => $instructorName]
                );

                if ($instructorName && $eskul->wasRecentlyCreated === false) {
                    $eskul->update(['instructor_name' => $instructorName]);
                }

                $student->eskuls()->attach($eskul->id, [
                    'academic_year_id' => $activeYear->id,
                    'semester' => $activeYear->active_semester ?? '1'
                ]);
                
                $count++;
            }
        }

        \App\Models\ActivityLog::log('Students', 'Import', "Menambahkan {$count} siswa baru melalui Input Masal (Paste Excel).");
        return redirect()->route('students.index')->with('success', "$count data siswa berhasil diimport!");
    }

    public function importExcel(Request $request)
    {
        $this->checkManagerRole();

        // Increase time limit and memory limit to handle large backups/imports
        ini_set('memory_limit', '512M');
        set_time_limit(300);

        $request->validate([
            'file' => 'required|file',
            'update_mode' => 'nullable|in:fill_empty,overwrite',
        ]);

        $file = $request->file('file');
        $extension = strtolower($file->getClientOriginalExtension());
        if (!in_array($extension, ['xlsx', 'xls', 'csv'])) {
            return back()->with('error', 'Format file harus berupa Excel (.xlsx, .xls) atau CSV (.csv).');
        }

        try {
            $sheetNames = [];
            try {
                $readerType = ($extension === 'xls') ? 'Xls' : (($extension === 'csv') ? 'Csv' : 'Xlsx');
                $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReader($readerType);
                if (method_exists($reader, 'listWorksheetNames')) {
                    $sheetNames = $reader->listWorksheetNames($file->getRealPath());
                }
            } catch (\Throwable $t) {
                try {
                    $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReaderForFile($file->getRealPath());
                    if (method_exists($reader, 'listWorksheetNames')) {
                        $sheetNames = $reader->listWorksheetNames($file->getRealPath());
                    }
                } catch (\Throwable $t2) {
                    $sheetNames = [];
                }
            }

            // Read all sheets as array
            $data = Excel::toArray(new \stdClass, $file);
            
            $updateMode = $request->input('update_mode', 'fill_empty');
            $counts = \App\Imports\StudentsImport::processArrays($data, $sheetNames, [
                'update_mode' => $updateMode,
            ]);

            session([
                'last_imported_students' => $counts['student_list'] ?? [],
                'last_import_batch' => [
                    'time' => now()->translatedFormat('d M Y, H:i') . ' WIB',
                    'file' => $file->getClientOriginalName(),
                    'created' => $counts['students_created'] ?? 0,
                    'updated' => $counts['students_updated'] ?? 0,
                    'unchanged' => $counts['students_unchanged'] ?? 0,
                    'total' => count($counts['student_list'] ?? []),
                ]
            ]);
            
            \App\Models\ActivityLog::log(
                'Students',
                'Import',
                "Import Masal file '{$file->getClientOriginalName()}': {$counts['students_created']} baru, {$counts['students_updated']} dilengkapi, {$counts['students_unchanged']} tidak berubah."
            );
            
            $parts = [];
            $parts[] = "<strong>{$counts['students_created']}</strong> Siswa Baru ditambahkan";
            $parts[] = "<strong>{$counts['students_updated']}</strong> Biodata Siswa dilengkapi / diperbarui";
            if (!empty($counts['students_unchanged'])) {
                $parts[] = "<strong>{$counts['students_unchanged']}</strong> Siswa sudah lengkap (tidak berubah)";
            }
            if (!empty($counts['attendance'])) $parts[] = "{$counts['attendance']} Rekap Absensi Siswa";
            if (!empty($counts['grades'])) $parts[] = "{$counts['grades']} Data Nilai";
            if (!empty($counts['achievements'])) $parts[] = "{$counts['achievements']} Data Prestasi";
            if (!empty($counts['teacher_attendance'])) $parts[] = "{$counts['teacher_attendance']} Absensi Guru";

            $msg = "Import Data Siswa Berhasil!<br>- " . implode('<br>- ', $parts);

            $redirect = $request->input('redirect_to') === 'dashboard'
                ? redirect()->route('dashboard')
                : redirect()->route('students.index');

            $warnings = \App\Imports\StudentsImport::$warnings;
            if (!empty($warnings)) {
                $warningMsg = implode("<br>", array_map(function($w) { return "• " . htmlspecialchars($w); }, $warnings));
                return $redirect
                    ->with('success', $msg)
                    ->with('warning_html', $warningMsg);
            }

            return $redirect->with('success', $msg);
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal import: ' . $e->getMessage());
        }
    }

    public function downloadTemplate()
    {
        $this->checkManagerRole();
        return Excel::download(new \App\Exports\ImportTemplateExport(), 'template-import-siswa.xlsx');
    }

    public function edit(\App\Models\Student $student)
    {
        $this->checkManagerRole();

        // Contextualize: Only load eskuls for the active academic year
        $activeYear = \App\Models\AcademicYear::where('is_active', true)->first();
        
        if ($activeYear) {
            $student->load(['eskuls' => function($q) use ($activeYear) {
                 $q->wherePivot('academic_year_id', $activeYear->id);
            }]);
        } else {
            $student->setRelation('eskuls', collect());
        }

        // Get the first eskul (assuming 1 main eskul for now to simplify edit form)
        $currentEskul = $student->eskuls->first();
        $allEskuls = \App\Models\Eskul::orderBy('name')->get();
        return view('students.edit', compact('student', 'currentEskul', 'allEskuls'));
    }

    public function update(Request $request, \App\Models\Student $student)
    {
        $this->checkManagerRole();

        $validated = $request->validate([
            // NIS unique within same academic year, excluding self
            'nis' => [
                'required', 'string', 'max:30',
                Rule::unique('students', 'nis')
                    ->where('academic_year_id', $student->academic_year_id)
                    ->ignore($student->id),
            ],
            'nisn' => 'nullable|string|max:30',
            'name' => 'required|string|max:255',
            'class' => 'required|string|max:50',
            'gender' => 'nullable|string|max:10',
            'birth_place_date' => 'nullable|string|max:255',
            'address' => 'nullable|string|max:1000',
            'previous_school' => 'nullable|string|max:255',
            'father_name' => 'nullable|string|max:255',
            'mother_name' => 'nullable|string|max:255',
            'father_job' => 'nullable|string|max:255',
            'mother_job' => 'nullable|string|max:255',
            'father_phone' => 'nullable|string|max:50',
            'mother_phone' => 'nullable|string|max:50',
            'parent_phone' => 'nullable|string|max:50',
            'admission_date' => 'nullable|string|max:100',
            'school_program' => 'nullable|string|max:50',
            'eskul_1_id' => 'nullable|exists:eskuls,id',
            'eskul_2_id' => 'nullable|exists:eskuls,id',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
            'last_sync' => 'nullable|string'
        ]);

        // Auto-create/find SchoolClass so it stays registered
        $className = trim($validated['class']);
        \App\Models\SchoolClass::firstOrCreate(['name' => $className]);

        // LOCKING CHECK: If student was updated after form was loaded
        if ($request->filled('last_sync') && $student->updated_at->format('Y-m-d H:i:s') != $request->last_sync) {
             return back()->with('error', 'DATA GAGAL DISIMPAN: Siswa ini baru saja diperbarui oleh Admin lain. Silakan Refresh halaman untuk melihat data terbaru.');
        }

        $updateData = [
            'nis' => $validated['nis'],
            'nisn' => $validated['nisn'] ?? $student->nisn,
            'name' => $validated['name'],
            'class' => $className,
            'gender' => $validated['gender'] ?? $student->gender,
            'birth_place_date' => $validated['birth_place_date'] ?? $student->birth_place_date,
            'address' => $validated['address'] ?? $student->address,
            'previous_school' => $validated['previous_school'] ?? $student->previous_school,
            'father_name' => $validated['father_name'] ?? $student->father_name,
            'mother_name' => $validated['mother_name'] ?? $student->mother_name,
            'father_job' => $validated['father_job'] ?? $student->father_job,
            'mother_job' => $validated['mother_job'] ?? $student->mother_job,
            'father_phone' => $validated['father_phone'] ?? $student->father_phone,
            'mother_phone' => $validated['mother_phone'] ?? $student->mother_phone,
            'parent_phone' => $validated['parent_phone'] ?? ($validated['father_phone'] ?? ($validated['mother_phone'] ?? $student->parent_phone)),
            'admission_date' => $validated['admission_date'] ?? $student->admission_date,
            'school_program' => $validated['school_program'] ?? $student->school_program,
        ];

        // Process photo if present
        if ($request->hasFile('photo')) {
            if ($student->photo) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($student->photo);
            }
            $updateData['photo'] = \App\Services\ImageOptimizer::optimizeAndStore($request->file('photo'), 'students', 800, 82);
        }

        $student->update($updateData);

        // Sync IDs - Eskul hanya bisa diubah oleh Admin, bukan TU
        $activeYear = \App\Models\AcademicYear::where('is_active', true)->first();
        if (!$activeYear) {
             return back()->with('error', 'Tidak ada tahun ajaran aktif.');
        }

        if (Auth::user()->role !== 'tu') {
            // Remove existing choices for THIS year to overwrite (Transfer)
            \Illuminate\Support\Facades\DB::table('student_eskul')
                ->where('student_id', $student->id)
                ->where('academic_year_id', $activeYear->id)
                ->delete();

            // Attach Eskul 1 if provided
            if (!empty($validated['eskul_1_id'])) {
                $student->eskuls()->attach($validated['eskul_1_id'], [
                     'academic_year_id' => $activeYear->id,
                     'semester' => $activeYear->active_semester ?? '1'
                ]);
            }

            // Attach Eskul 2 if provided and different
            if (!empty($validated['eskul_2_id']) && $validated['eskul_2_id'] != $validated['eskul_1_id']) {
                $student->eskuls()->attach($validated['eskul_2_id'], [
                     'academic_year_id' => $activeYear->id,
                     'semester' => $activeYear->active_semester ?? '1'
                ]);
            }
        }
        
        \App\Models\ActivityLog::log('Students', 'Update', "Memperbarui data siswa: {$student->name} (Kelas {$student->class})");

        $redirectUrl = ($request->input('from') === 'dashboard' || (Auth::check() && Auth::user()->role === 'tu'))
            ? route('dashboard')
            : route('students.index');
        return redirect($redirectUrl)->with('success', 'Data siswa dan pilihan eskul berhasil diperbarui!');
    }

    public function destroy(\App\Models\Student $student)
    {
        $this->checkManagerRole();

        \App\Models\ActivityLog::log('Students', 'Delete', "Menghapus data siswa: {$student->name}");
        
        // Manually delete related data to ensure clean slate
        \App\Models\Attendance::where('student_id', $student->id)->delete();
        \App\Models\Grade::where('student_id', $student->id)->delete();
        \App\Models\Achievement::where('student_id', $student->id)->delete();
        $student->eskuls()->detach();
        $student->delete();
        
        return back()->with('success', 'Data siswa berhasil dihapus!');
    }

    public function destroy_bulk(Request $request)
    {
        $this->checkManagerRole();

        $ids = $request->input('ids');

        if (empty($ids) || count($ids) == 0) {
            return redirect()->route('students.index')->with('error', 'Tidak ada data yang dipilih untuk dihapus.');
        }

        foreach ($ids as $id) {
            $student = \App\Models\Student::find($id);
            if ($student) {
                // Manually delete related data to ensure clean slate
                \App\Models\Attendance::where('student_id', $student->id)->delete();
                \App\Models\Grade::where('student_id', $student->id)->delete();
                \App\Models\Achievement::where('student_id', $student->id)->delete();
                $student->eskuls()->detach();
                $student->delete();
            }
        }

        \App\Models\ActivityLog::log('Students', 'Delete', "Menghapus " . count($ids) . " data siswa secara masal.");

        return back()->with('success', count($ids) . ' data siswa berhasil dihapus secara masal!');
    }

    public function show(\App\Models\Student $student)
    {
        // Find all student records belonging to this NIS to construct history
        $allRecords = \App\Models\Student::where('nis', $student->nis)
            ->with(['eskuls', 'grades'])
            ->get();

        // Extract all unique academic year IDs across all records
        $yearIds = $allRecords->pluck('academic_year_id')->unique();

        $academicYears = \App\Models\AcademicYear::whereIn('id', $yearIds)
            ->orderBy('name', 'desc')
            ->get();
            
        $history = [];
        
        foreach ($academicYears as $year) {
            // Find the student record for this specific academic year
            $recordForYear = $allRecords->where('academic_year_id', $year->id)->first();
            if (!$recordForYear) continue;

            $eskuls = $recordForYear->eskuls;
                
            $yearData = [];
            foreach ($eskuls as $eskul) {
                // Get grades from the loaded collection
                $sas1 = $recordForYear->grades
                    ->where('eskul_id', $eskul->id)
                    ->where('academic_year_id', $year->id)
                    ->where('type', 'sas1')
                    ->first();
                    
                $sas2 = $recordForYear->grades
                    ->where('eskul_id', $eskul->id)
                    ->where('academic_year_id', $year->id)
                    ->where('type', 'sas2')
                    ->first();
                    
                $yearData[] = [
                    'class' => $recordForYear->class,
                    'eskul' => $eskul,
                    'sas1' => $sas1 ? $sas1->score : '-',
                    'sas2' => $sas2 ? $sas2->score : '-',
                ];
            }
            
            if (!empty($yearData)) {
                $history[$year->name] = $yearData;
            }
        }

        // Fetch all achievements associated with all historical records of this student
        $achievements = \App\Models\Achievement::whereIn('student_id', $allRecords->pluck('id'))
            ->orderBy('date', 'desc')
            ->get();

        return view('students.show', compact('student', 'history', 'achievements'));
    }

    public function card(\App\Models\Student $student)
    {
        $activeYear = \App\Models\AcademicYear::where('is_active', true)->first();
        if ($activeYear) {
            $student->load(['eskuls' => function($q) use ($activeYear) {
                 $q->wherePivot('academic_year_id', $activeYear->id);
            }]);
        }
        return view('students.card', compact('student', 'activeYear'));
    }

    public function portfolio(\App\Models\Student $student)
    {
        $activeYear = \App\Models\AcademicYear::where('is_active', true)->first();

        // Load eskuls for active year
        if ($activeYear) {
            $student->load(['eskuls' => function($q) use ($activeYear) {
                $q->wherePivot('academic_year_id', $activeYear->id);
            }]);
        } else {
            $student->setRelation('eskuls', collect());
        }

        // Grades for active year
        $grades = \App\Models\Grade::where('student_id', $student->id)
            ->with('eskul')
            ->when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))
            ->get();

        // Achievements (all time)
        $achievements = \App\Models\Achievement::where('student_id', $student->id)
            ->orderBy('date', 'desc')
            ->get();

        // Attendance summary
        $attendances = \App\Models\Attendance::where('student_id', $student->id)
            ->when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))
            ->get();
        $attendanceSummary = [
            'hadir' => $attendances->where('status', 'hadir')->count(),
            'sakit' => $attendances->where('status', 'sakit')->count(),
            'izin'  => $attendances->where('status', 'izin')->count(),
            'alpha' => $attendances->where('status', 'alpha')->count(),
            'total' => $attendances->count(),
        ];

        // Tahfidz records
        $tahfidzGroup = $student->tahfidzGroup($activeYear?->id);
        $tahfidzRecords = [];
        if ($tahfidzGroup) {
            $tahfidzRecords = \App\Models\TahfidzRecord::where('student_id', $student->id)
                ->where('mentoring_group_id', $tahfidzGroup->id)
                ->orderBy('created_at', 'desc')
                ->get();
        }

        // Tilawati attendance
        $tilawatiGroup = $student->tilawatiGroup($activeYear?->id);

        // Munaqosah registrations
        $munaqosahRegs = \App\Models\MunaqosahRegistration::where('student_id', $student->id)
            ->orderBy('created_at', 'desc')
            ->get();

        // Character
        $characterCases = \App\Models\CharacterCase::where('student_id', $student->id)
            ->when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))
            ->orderBy('date', 'desc')->get();
        $characterAppreciations = \App\Models\CharacterAppreciation::where('student_id', $student->id)
            ->when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))
            ->orderBy('date', 'desc')->get();

        // School settings
        $settings = \App\Models\Setting::pluck('value', 'key');

        return view('students.portfolio', compact(
            'student', 'activeYear', 'grades', 'achievements',
            'attendanceSummary', 'tahfidzRecords', 'tahfidzGroup',
            'tilawatiGroup', 'munaqosahRegs',
            'characterCases', 'characterAppreciations', 'settings'
        ));
    }

    public function assignGrade6Tahfidz(Request $request)
    {
        $this->checkManagerRole();

        $activeYear = \App\Models\AcademicYear::where('is_active', true)->first();
        if (!$activeYear) {
            return back()->with('error', 'Tidak ada tahun ajaran aktif.');
        }

        // Find or create Eskul "Kelompok Tahfidz" for active year
        $tahfidzEskul = \App\Models\Eskul::firstOrCreate([
            'name' => 'Kelompok Tahfidz',
            'academic_year_id' => $activeYear->id,
        ], [
            'instructor_name' => 'Tim Tahfidz',
            'target_group' => 'sesi_4',
        ]);

        $students = \App\Models\Student::activeYear()
            ->where('class', 'like', '6%')
            ->where(function($q) {
                $q->where('status', '!=', 'graduated')->orWhereNull('status');
            })
            ->get();

        $enrolledCount = 0;
        foreach ($students as $student) {
            // Check if already enrolled in Tahfidz for active year & semester 2
            $exists = \Illuminate\Support\Facades\DB::table('student_eskul')
                ->where('student_id', $student->id)
                ->where('academic_year_id', $activeYear->id)
                ->where('semester', '2')
                ->where('eskul_id', $tahfidzEskul->id)
                ->exists();

            if (!$exists) {
                // Clear any other choices for semester 2 if present
                \Illuminate\Support\Facades\DB::table('student_eskul')
                    ->where('student_id', $student->id)
                    ->where('academic_year_id', $activeYear->id)
                    ->where('semester', '2')
                    ->delete();

                $student->eskuls()->attach($tahfidzEskul->id, [
                    'academic_year_id' => $activeYear->id,
                    'semester' => '2'
                ]);
                $enrolledCount++;
            }
        }

        \App\Models\ActivityLog::log('Students', 'Assign', "Memplotting {$enrolledCount} siswa Kelas 6 ke Kelompok Tahfidz Semester 2");

        return back()->with('success', "Berhasil mem-plotting {$enrolledCount} siswa Kelas 6 ke Kelompok Tahfidz untuk Semester 2!");
    }

    /**
     * Export siswa dengan biodata tidak lengkap ke Excel.
     * ?filter=missing_nisn|missing_gender|missing_parent|missing_phone|missing_birth|missing_address|missing_program|missing_prev_school|all_incomplete
     */
    public function exportIncomplete(Request $request)
    {
        $this->checkManagerRole();

        $filter = $request->input('filter', 'all_incomplete');
        $activeYear = \App\Models\AcademicYear::where('is_active', true)->first();
        if (!$activeYear) {
            return back()->with('error', 'Tidak ada tahun ajaran aktif.');
        }

        $query = \App\Models\Student::activeYear()->active()->orderBy('class')->orderBy('name');

        switch ($filter) {
            case 'missing_nisn':
                $query->where(function($q) { $q->whereNull('nisn')->orWhere('nisn',''); });
                $title = 'Siswa Belum Ada NISN';
                break;
            case 'missing_gender':
                $query->where(function($q) { $q->whereNull('gender')->orWhere('gender',''); });
                $title = 'Siswa Belum Ada Jenis Kelamin';
                break;
            case 'missing_parent':
                $query->where(function($q) {
                    $q->where(function($q2) { $q2->whereNull('father_name')->orWhere('father_name',''); })
                      ->where(function($q2) { $q2->whereNull('mother_name')->orWhere('mother_name',''); });
                });
                $title = 'Siswa Belum Ada Data Orang Tua';
                break;
            case 'missing_phone':
                $query->where(function($q) {
                    $q->where(function($q2) { $q2->whereNull('father_phone')->orWhere('father_phone',''); })
                      ->where(function($q2) { $q2->whereNull('mother_phone')->orWhere('mother_phone',''); })
                      ->where(function($q2) { $q2->whereNull('parent_phone')->orWhere('parent_phone',''); });
                });
                $title = 'Siswa Belum Ada No. HP Orang Tua';
                break;
            case 'missing_birth':
                $query->where(function($q) { $q->whereNull('birth_place_date')->orWhere('birth_place_date',''); });
                $title = 'Siswa Belum Ada Tempat/Tgl Lahir';
                break;
            case 'missing_address':
                $query->where(function($q) { $q->whereNull('address')->orWhere('address',''); });
                $title = 'Siswa Belum Ada Alamat';
                break;
            case 'missing_program':
                $query->where(function($q) { $q->whereNull('school_program')->orWhere('school_program',''); });
                $title = 'Siswa Belum Ada Program (Full Day/Boarding)';
                break;
            case 'missing_prev_school':
                $query->where(function($q) { $q->whereNull('previous_school')->orWhere('previous_school',''); });
                $title = 'Siswa Belum Ada Asal Sekolah';
                break;
            default: // all_incomplete
                $query->where(function($q) {
                    $q->where(function($q2) { $q2->whereNull('nisn')->orWhere('nisn',''); })
                      ->orWhere(function($q2) { $q2->whereNull('gender')->orWhere('gender',''); })
                      ->orWhere(function($q2) { $q2->whereNull('birth_place_date')->orWhere('birth_place_date',''); })
                      ->orWhere(function($q2) { $q2->whereNull('father_name')->orWhere('father_name',''); })
                      ->orWhere(function($q2) { $q2->whereNull('mother_name')->orWhere('mother_name',''); });
                });
                $title = 'Semua Siswa Biodata Tidak Lengkap';
                break;
        }

        $students = $query->get();

        $year = $activeYear->name;
        $filename = str_replace(['/', '\\', ' '], '_', $title) . '_' . str_replace(['/', '\\', ' '], '_', $year) . '_' . date('Ymd') . '.xlsx';

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\IncompleteStudentsExport($students, $title, $year),
            $filename
        );
    }
}
