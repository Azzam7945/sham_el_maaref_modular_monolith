<?php

namespace Modules\Academics\App\Services;

use Modules\Academics\App\Models\AcademicTerm;
use Modules\Academics\App\Models\AcademicYear;
use Modules\Academics\App\Models\Holiday;

class HolidayService
{
    public function store(array $holidaysData): array
    {
        $activeYear = AcademicYear::where('is_active', true)->first();
        $activeTerm = AcademicTerm::where('is_active', true)->first();

        if (!$activeYear || !$activeTerm) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'academic' => ['لا توجد سنة دراسية أو فصل دراسي مفعّل حالياً.']
            ]);
        }

        $inserted = [];

        foreach ($holidaysData as $data) {
            $holiday = Holiday::create([
                'date' => $data['date'],
                'name' => $data['name'],
                'academic_year_id' => $activeYear->id,
                'academic_term_id' => $activeTerm->id,
                // 'type' => $data['type'] ?? 'official',
            ]);
            $inserted[] = $holiday;
        }

        return $inserted;
    }


    public function update(int $id, array $data): Holiday
    {
        $holiday = Holiday::findOrFail($id);
        $holiday->update($data);
        return $holiday;
    }

    public function delete(int $id): void
    {
        $holiday = Holiday::findOrFail($id);
        $holiday->delete();
    }

    public function all(): \Illuminate\Support\Collection
    {
        return Holiday::orderBy('date')->get();
    }
}
