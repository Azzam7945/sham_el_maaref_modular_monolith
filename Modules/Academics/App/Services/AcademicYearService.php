<?php

namespace Modules\Academics\App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Modules\Academics\App\Models\AcademicYear;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Validation\ValidationException;
use Modules\Academics\App\Models\AcademicTerm;

class AcademicYearService
{

    public function create(array $data): AcademicYear
    {
        return DB::transaction(function () use ($data) {

            if (!empty($data['is_active']) && $data['is_active']) {
                AcademicYear::where('is_active', true)->update(['is_active' => false]);
            }

            return AcademicYear::create($data);
        });
    }

    public function addTerms(int $academicYearId, array $termsData): array
    {
        $academicYear = AcademicYear::findOrFail($academicYearId);

        $activeCount = collect($termsData)
            ->filter(fn($term) => !empty($term['is_active']) && $term['is_active'])
            ->count();

        if ($activeCount > 1) {
            throw ValidationException::withMessages([
                'terms' => ['Only one term can be active per academic year.'],
            ]);
        }
        $terms = [];
        foreach ($termsData as $termData) {

            $isActive = !empty($termData['is_active']) && $termData['is_active'];

            if ($isActive) {
                AcademicTerm::where('academic_year_id', $academicYearId)
                    ->update(['is_active' => false]);
            }
            $terms[] = $academicYear->terms()->create([
                'name'       => $termData['name'],
                'start_date' => $termData['start_date'],
                'end_date'   => $termData['end_date'],
                'is_active'  => $isActive,

            ]);
        }

        return $terms;
    }


    public function update(int $id, array $data): AcademicYear
    {
        return DB::transaction(function () use ($id, $data) {
            $year = AcademicYear::findOrFail($id);

            if (!empty($data['is_active']) && $data['is_active']) {
                AcademicYear::where('id', '!=', $id)
                    ->where('is_active', true)
                    ->update(['is_active' => false]);
            }

            $year->update($data);

            return $year;
        });
    }


    public function find(int $id): AcademicYear
    {
        return AcademicYear::with('terms')->findOrFail($id);
    }


    public function getAll(): Collection
    {
        return AcademicYear::with('terms')
            ->orderByDesc('start_date')
            ->get();
    }



    public function toggleActive(int $academicYearId): AcademicYear
    {
        return DB::transaction(function () use ($academicYearId) {
            $year = AcademicYear::findOrFail($academicYearId);

            if ($year->is_active) {

                $year->is_active = false;
            } else {

                AcademicYear::where('is_active', true)->update(['is_active' => false]);
                $year->is_active = true;
            }

            $year->save();

            return $year;
        });
    }

    public function updateTerm(int $termId, array $data): AcademicTerm
    {
        $term = AcademicTerm::findOrFail($termId);
        $today = Carbon::today();

        if (array_key_exists('is_active', $data)) {
            $newStatus = (bool) $data['is_active'];

            if ($newStatus) {
                AcademicTerm::where('academic_year_id', $term->academic_year_id)
                    ->where('id', '!=', $term->id)
                    ->update(['is_active' => false]);
            } else {
                if ($term->end_date->gte($today)) {
                    throw ValidationException::withMessages([
                        'term' => 'Cannot deactivate a term before it ends.',
                    ]);
                }
            }

            $term->is_active = $newStatus;
        }

        $term->update([
            'name'       => $data['name'] ?? $term->name,
            'start_date' => $data['start_date'] ?? $term->start_date,
            'end_date'   => $data['end_date'] ?? $term->end_date,
        ]);

        return $term;
    }


    public function deleteTerm(int $termId): void
    {
        $term = AcademicTerm::findOrFail($termId);

        // if ($term->grades()->exists() || $term->schedules()->exists()) {
        //     throw ValidationException::withMessages([
        //         'term' => 'Cannot delete term with existing grades or schedules.',
        //     ]);
        // }


        $term->delete();
    }

    public function findTerm(int $termId): AcademicTerm
    {
        return AcademicTerm::with('academicYear')->findOrFail($termId);
    }

    public function getTermsByYear(int $academicYearId): Collection
    {
        $year = AcademicYear::with('terms')->findOrFail($academicYearId);
        return $year->terms;
    }

    public function toggleTermActive(int $termId): AcademicTerm
    {
        return DB::transaction(function () use ($termId) {
            $term = AcademicTerm::with('academicYear')->findOrFail($termId);
            $today = Carbon::today();

            if ($term->is_active) {
                if ($term->end_date->gte($today)) {
                    throw ValidationException::withMessages([
                        'term' => 'Cannot deactivate a term before it ends.',
                    ]);
                }

                $term->is_active = false;
            } else {

                if ($term->end_date->lt($today)) {
                    throw ValidationException::withMessages([
                        'term' => 'Cannot activate a term that has already ended.',
                    ]);
                }

                AcademicTerm::where('academic_year_id', $term->academic_year_id)
                    ->where('id', '!=', $term->id)
                    ->update(['is_active' => false]);

                $term->is_active = true;
            }

            $term->save();

            return $term;
        });
    }
}
