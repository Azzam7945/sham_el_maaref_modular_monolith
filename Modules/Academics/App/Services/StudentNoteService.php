<?php

namespace Modules\Academics\App\Services;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Academics\App\Models\AcademicTerm;
use Modules\Academics\App\Models\AcademicYear;
use Modules\Academics\App\Models\StudentNote;
use Modules\Academics\App\Models\StudentPointLog;

class StudentNoteService
{


    public function store(array $data): StudentNote
    {
        $activeYear = AcademicYear::where('is_active', true)->first();
        $activeTerm = AcademicTerm::where('is_active', true)->first();

        if (!$activeYear || !$activeTerm) {
            throw ValidationException::withMessages([
                'academic' => 'لا توجد سنة دراسية أو فصل دراسي مفعّل حالياً.',
            ]);
        }

        $employee = Auth::user()->employee;

        if (!$employee) {
            throw ValidationException::withMessages([
                'auth' => 'المستخدم الحالي ليس مرتبطًا بحساب موظف.',
            ]);
        }

        $data['today'] = Carbon::now()->toDateString();

        return DB::transaction(function () use ($data, $activeYear, $activeTerm, $employee) {
            $note = StudentNote::create([
                'student_id'        => $data['student_id'],
                'employee_id'       => $employee->id,
                'academic_year_id'  => $activeYear->id,
                'academic_term_id'  => $activeTerm->id,
                'subject_id'        => $data['subject_id'] ?? null,
                'date'              => $data['today'],
                'type'              => $data['type'],
                'content'           => $data['content'],
            ]);

            if (isset($data['points']) && (int) $data['points'] !== 0) {
                StudentPointLog::create([
                    'student_id'        => $note->student_id,
                    'academic_year_id'  => $activeYear->id,
                    'academic_term_id'  => $activeTerm->id,
                    'point_value'       => $data['points'],
                    'source_type'       => 'note',
                    'source_id'         => $note->id,
                    'reason'            => 'نقاط بسبب ملاحظة على الطالب',
                ]);
            }

            return $note;
        });
    }

    // StudentPointLog::where('source_type', 'note')
    // ->where('source_id', $note->id)
    // ->delete();



    public function getAll(Request $request)
    {
        $query = StudentNote::with([
            'student.user',
            'student.yearRecords.classroom',
            'student.yearRecords.section',
            'employee.user',
            'academicYear',
            'academicTerm',
            'subject'
        ]);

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

        if ($request->filled('date')) {
            $query->whereDate('date', $request->date); // تاريخ محدد
        } elseif ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('date', [$request->from_date, $request->to_date]); // نطاق تاريخ
        }

        return $query->latest()->paginate(15);
    }



    public function update(int $id, array $data): ?StudentNote
    {
        $note = StudentNote::find($id);

        if (!$note) {
            return null;
        }

        DB::transaction(function () use ($note, $data) {
            $note->update([
                'date'       => $data['date'] ?? $note->date,
                'type'       => $data['type'] ?? $note->type,
                'content'    => $data['content'] ?? $note->content,
                'subject_id' => $data['subject_id'] ?? $note->subject_id,
            ]);

            if (array_key_exists('points', $data)) {
                // حذف أي نقاط مرتبطة بهذه الملاحظة مباشرة عبر source_id و source_type
                StudentPointLog::where([
                    'source_type' => 'note',
                    'source_id'   => $note->id,
                ])->delete();

                if ((int) $data['points'] !== 0) {
                    StudentPointLog::create([
                        'student_id'        => $note->student_id,
                        'academic_year_id'  => $note->academic_year_id,
                        'academic_term_id'  => $note->academic_term_id,
                        'source_type'       => 'note',
                        'source_id'         => $note->id,
                        'point_value'       => $data['points'],
                        'reason'            => 'تعديل نقاط بسبب تعديل ملاحظة',
                    ]);
                }
            }
        });

        return $note->fresh([
            'student.user',
            'student.yearRecords.classroom',
            'student.yearRecords.section',
            'employee.user',
            'academicYear',
            'academicTerm',
            'subject',
        ]);
    }



    public function delete(int $id): bool
    {
        $note = StudentNote::find($id);

        if (!$note) {
            return false;
        }

        DB::transaction(function () use ($note) {
            StudentPointLog::where([
                'student_id'        => $note->student_id,
                'academic_year_id'  => $note->academic_year_id,
                'academic_term_id'  => $note->academic_term_id,
                'source_type'       => 'note',
                'source_id'         => $note->id, // تأكد أن لديك هذا العمود لربط السجل بالملاحظة
            ])->delete();

            $note->delete();
        });

        return true;
    }


    public function findById(int $id): ?StudentNote
    {
        return StudentNote::with([
            'student.user',
            'student.yearRecords.classroom',
            'student.yearRecords.section',
            'employee.user',
            'academicYear',
            'academicTerm',
            'subject',
        ])->find($id);
    }

    public function getByStudent(int $studentId, Request $request)
    {
        $query = StudentNote::with([
            'student.user',
            'student.yearRecords.classroom',
            'student.yearRecords.section',
            'employee.user',
            'academicYear',
            'academicTerm',
            'subject',
        ])->where('student_id', $studentId);

        if ($request->filled('academic_year_id')) {
            $query->where('academic_year_id', $request->academic_year_id);
        }

        if ($request->filled('academic_term_id')) {
            $query->where('academic_term_id', $request->academic_term_id);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        return $query->latest()->get();
    }
}
