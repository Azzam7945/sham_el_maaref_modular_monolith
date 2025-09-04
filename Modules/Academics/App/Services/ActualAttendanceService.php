<?php

namespace Modules\Academics\App\Services;

use Carbon\Carbon;
use Modules\Academics\App\Models\AcademicTerm;
use Modules\Academics\App\Models\AcademicYear;
use Modules\Academics\App\Models\ActualAttendancePeriod;

class ActualAttendanceService
{

    public function store(array $data): ActualAttendancePeriod
    {

        $activeYear = AcademicYear::where('is_active', true)->first();
        $activeTerm = AcademicTerm::where('is_active', true)->first();

        if (!$activeYear || !$activeTerm) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'academic' => ['لا توجد سنة دراسية أو فصل دراسي مفعّل حالياً.']
            ]);
        }

        $startDate = Carbon::parse($data['start_date'])->startOfDay();
        $endDate = Carbon::parse($data['end_date'])->startOfDay();
        $termStart = Carbon::parse($activeTerm->start_date)->startOfDay();
        $termEnd = Carbon::parse($activeTerm->end_date)->startOfDay();

        if ($startDate->gt($endDate)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'date_order' => ['يجب أن يكون تاريخ البداية أقدم من أو يساوي تاريخ النهاية.']
            ]);
        }

        if ($startDate->lt($termStart) || $endDate->gt($termEnd)) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'date_range' => ['يجب أن تكون فترة الحضور ضمن أو مساوية لفترة الفصل الدراسي المفعّل.']
            ]);
        }


        $exists = ActualAttendancePeriod::where('academic_term_id', $activeTerm->id)->exists();

        if ($exists) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'duplicate' => ['تم إنشاء دوام فعلي مسبقاً لهذا الفصل الدراسي.']
            ]);
        }
        return ActualAttendancePeriod::create([
            'academic_year_id'  => $activeYear->id,
            'academic_term_id'  => $activeTerm->id,
            'start_date'        => $data['start_date'],
            'end_date'          => $data['end_date'],
            'days_count'        => $data['days_count'],
        ]);
    }

    public function update(int $id, array $data): ActualAttendancePeriod
    {
        $period = ActualAttendancePeriod::findOrFail($id);

        $period->update([
            'start_date'  => $data['start_date'] ?? $period->start_date,
            'end_date'    => $data['end_date'] ?? $period->end_date,
            'days_count'  => $data['days_count'] ?? $period->days_count,
        ]);

        return $period;
    }

    public function all(): \Illuminate\Support\Collection
    {
        return ActualAttendancePeriod::orderByDesc('start_date')->get();
    }
}
