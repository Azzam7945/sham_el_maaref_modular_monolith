<?php

namespace Modules\Academics\App\Services;

use Exception;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Modules\Academics\App\Models\Classroom;
use Modules\Academics\App\Models\Subject;
use Modules\Examinations\App\Models\MarkType;

class SubjectService
{


    // public function addSubject(array $data): Subject
    // {

    //     $classId = $data['classroom_id'];
    //     $classroom = Classroom::find($classId);
    //     if (!$classroom) {
    //         throw new Exception("Class does not exist.");
    //     }

    //     $subject =  Subject::create([
    //         'name' => $data['name'],
    //     ]);
    //     $classroom->subjects()->attach($subject->id);
    //     return $subject;
    // }


    // public function getSubjects($classId)
    // {

    //     $classroom = Classroom::findOrFail($classId);

    //     return $classroom->subjects;
    // }



    public function getAllSubjects(): Collection
    {
        return Subject::with('classrooms')->get();
    }


    public function getActiveSubjects(): Collection
    {
        return Subject::where('is_active', true)->with('classrooms')->get();
    }


    public function createSubjects(array $subjectsData): array
    {
        $created = [];

        foreach ($subjectsData as $data) {
            $data['is_active'] = $data['is_active'] ?? true;

            $created[] = Subject::create([
                'name' => $data['name'],
                'is_active' => $data['is_active'],
            ]);
        }

        return $created;
    }



    public function deleteSubject(int $id)
    {
        $subject = Subject::findOrFail($id);

        if ($subject->classrooms()->count() > 0) {
            return response()->json(['message' => 'لا يمكن حذف المادة لأنها مرتبطة بصفوف.'], 422);
        }

        $subject->delete();
    }

    public function updateSubject(int $id, array $data): Subject
    {
        $subject = Subject::findOrFail($id);

        $subject->update($data);

        return $subject;
    }

    public function toggleStatus(int $id): Subject
    {
        $subject = Subject::findOrFail($id);
        $subject->update(['is_active' => !$subject->is_active]);
        return $subject;
    }


    public function getSubjectClassroomsWithMark(int $subjectId)
    {
        $subject = Subject::with('classrooms')->findOrFail($subjectId);

        $markTypes = MarkType::all();

        return $subject->classrooms->map(function ($classroom) use ($markTypes) {
            $totalMark = $classroom->pivot->total_mark;

            return [
                'classroom_id' => $classroom->id,
                'classroom_name' => $classroom->name,
                'total_mark' => $totalMark,
                'mark_types' => $markTypes->map(function ($type) use ($totalMark) {
                    return [
                        'id' => $type->id,
                        'name' => $type->name,
                        'name_ar' => $type->name_ar ?? null,
                        'weight' => $type->weight,
                        'mark_value' => round(($type->weight / 100) * $totalMark, 2),
                        'is_exam' => $type->is_exam,
                    ];
                }),
            ];
        });
    }
}
