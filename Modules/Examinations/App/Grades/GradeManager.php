<?php

namespace Modules\Examinations\App\Grades;

use Modules\Users\App\Models\Student;
use Modules\Examinations\App\Grades\GradeCalculatorFactory;

class GradeManager
{
    /**
     * Return all certificate data for a student
     */
    public function getCertificateData(int $studentId, int $yearId)
    {

        $student = Student::with(['yearRecords.classroom.subjects'])
            ->findOrFail($studentId);

        $yearRecord = $student->yearRecords
            ->where('academic_year_id', $yearId)
            ->first();

        if (!$yearRecord) {
            throw new \Exception("Student not enrolled in year ID {$yearId}");
        }

        $calculator = GradeCalculatorFactory::make($student, $yearRecord);

        $results = $calculator->calculate();

        return $results;
    }
}
