<?php

namespace Modules\Academics\App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Academics\App\Models\AcademicTerm;
use Modules\Academics\App\Models\AcademicYear;
use Modules\Academics\App\Models\StudentWarning;

class StudentWarningService
{
    public function store(array $data): StudentWarning
    {
        return DB::transaction(function () use ($data) {

            $employee = auth()->user()->employee;

            if (!$employee) {
                throw ValidationException::withMessages([
                    'auth' => ['المستخدم الحالي لا يملك حساب موظف.']
                ]);
            }

            $activeYear = AcademicYear::where('is_active', true)->first();
            $activeTerm = AcademicTerm::where('is_active', true)->first();

            if (!$activeYear || !$activeTerm) {
                throw ValidationException::withMessages([
                    'academic' => 'لا توجد سنة دراسية أو فصل دراسي مفعّل حالياً.',
                ]);
            }

            return StudentWarning::create([
                'student_id'        => $data['student_id'],
                'employee_id'       => $employee->id,
                'academic_year_id'  => $activeYear->id,
                'academic_term_id'  => $activeTerm->id,
                'type'              => $data['type'],
                'date'              => now()->toDateString(),
                'reason'            => $data['reason'],
                'level'             => $data['level'],
            ]);
        });
    }

    public function getAll(Request $request)
    {
        $query = StudentWarning::query();

        if ($request->filled('student_id')) {
            $query->where('student_id', $request->student_id);
        }

        if ($request->filled('academic_year_id')) {
            $query->where('academic_year_id', $request->academic_year_id);
        }

        if ($request->filled('academic_term_id')) {
            $query->where('academic_term_id', $request->academic_term_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        return $query->latest()->get()/*->paginate(15)*/;
    }

    public function findById(int $id): ?StudentWarning
    {
        return StudentWarning::find($id);
    }
    public function update(int $id, array $data): ?StudentWarning
    {
        return DB::transaction(function () use ($id, $data) {
            $warning = StudentWarning::find($id);
            if (!$warning) {
                return null;
            }

            $warning->update($data);

            return $warning;
        });
    }

    public function delete(int $id): bool
    {
        $warning = StudentWarning::find($id);

        if (!$warning) {
            return false;
        }

        return $warning->delete();
    }


    public function getByStudent(int $studentId, Request $request)
    {
        $query = StudentWarning::with([
            'student.user',
            'student.yearRecords.classroom',
            'student.yearRecords.section',
            'employee.user',
            'academicYear',
            'academicTerm'
        ])
            ->where('student_id', $studentId);

        if ($request->filled('academic_year_id')) {
            $query->where('academic_year_id', $request->academic_year_id);
        }

        if ($request->filled('academic_term_id')) {
            $query->where('academic_term_id', $request->academic_term_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        return $query->latest()->paginate(15);
    }
}
