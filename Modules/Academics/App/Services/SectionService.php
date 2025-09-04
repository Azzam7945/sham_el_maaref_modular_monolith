<?php

namespace Modules\Academics\App\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Modules\Academics\App\Models\Classroom;
use Modules\Academics\App\Models\Section;

class SectionService
{

    public function addSections(int $classroomId, array $sectionsData): array
    {
        $classroom = Classroom::findOrFail($classroomId);

        $created = [];

        foreach ($sectionsData as $data) {
            $section = Section::create([
                'name' => $data['name'],
                'classroom_id' => $classroom->id,
                'is_active' => $data['is_active'] ?? true,
            ]);

            $created[] = $section;
        }

        return $created;
    }



    public function  getSections($classId)
    {
        $classroom = Classroom::findOrFail($classId);

        $user = Auth::user();

        if ($user->hasRole('admin') || $user->hasRole('record_supervisor')) {

            return $classroom->sections;
        }

        if ($user->hasRole('class_supervisor')) {
            return $classroom->sections()->where('is_active', true)->get();
        }

        abort(403, __('You are not authorized to view these sections.'));
    }


    public function getAllSections(int $classroomId)
    {
        $classroom = Classroom::findOrFail($classroomId);

        return $classroom->sections()
        ->withCount([
            'studentYearRecords as students_count' => function (Builder $query) {
                $query->whereHas('academicYear', function ($q) {
                    $q->where('is_active', true);
                });
            }
        ])
        ->get();

    }

    public function getActiveSections(int $classroomId)
    {
        $classroom = Classroom::findOrFail($classroomId);
        return $classroom->sections()->where('is_active', true)->withCount([
            'studentYearRecords as students_count' => function (Builder $query) {
                $query->whereHas('academicYear', function ($q) {
                    $q->where('is_active', true);
                });
            }
        ])->get();
    }



    public function updateSection(int $id, array $data): Section
    {
        $section = Section::findOrFail($id);
        $section->update($data);
        return $section;
    }

    public function deleteSection(int $id): void
    {
        $section = Section::findOrFail($id);

        if ($section->studentYearRecords()->exists()) {
            throw new \Exception('لا يمكن حذف الشعبة لوجود طلاب مسجلين فيها.');
        }


        if ($section->schedules()->exists()) {
            throw new \Exception('لا يمكن حذف الشعبة لأنها مرتبطة بجدول حصص.');
        }

        $section->delete();
    }


    public function toggleSectionStatus(int $id): Section
    {
        $section = Section::findOrFail($id);

        $section->update(['is_active' => !$section->is_active]);

        return $section;
    }
}
