<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TilawatiSession extends Model
{
    use HasFactory;

    protected $table = 'tilawati_sessions';

    protected $fillable = [
        'mentoring_group_id',
        'academic_year_id',
        'semester',
        'session_date',
        'jilid',
        'peraga_page_start',
        'peraga_page_end',
        'buku_page',
        'buku_page_end',
        'notes',
        'recorded_by',
    ];

    protected $casts = [
        'session_date' => 'date',
        'peraga_page_start' => 'integer',
        'peraga_page_end' => 'integer',
        'buku_page' => 'integer',
        'buku_page_end' => 'integer',
    ];

    public function getBukuLabelAttribute(): string
    {
        $start = (int) ($this->buku_page ?? 1);
        $end = (int) ($this->buku_page_end ?: $start);
        return $end > $start ? "Hal {$start} - {$end}" : "Hal {$start}";
    }

    public function getPeragaLabelAttribute(): string
    {
        $start = (int) ($this->peraga_page_start ?? 1);
        $end = (int) ($this->peraga_page_end ?: $start);
        return $end > $start ? "Hal {$start} - {$end}" : "Hal {$start}";
    }

    public function mentoringGroup()
    {
        return $this->belongsTo(MentoringGroup::class, 'mentoring_group_id');
    }

    public function academicYear()
    {
        return $this->belongsTo(AcademicYear::class, 'academic_year_id');
    }

    public function recorder()
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function attendances()
    {
        return $this->hasMany(TilawatiAttendance::class, 'tilawati_session_id');
    }
}
