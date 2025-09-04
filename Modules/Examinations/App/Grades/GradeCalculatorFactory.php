<?php

namespace Modules\Examinations\App\Grades;

use Modules\Users\App\Models\Student;
use Modules\Examinations\App\Grades\Calculators\GradeOneCalculator;
use Modules\Examinations\App\Grades\Calculators\GradeTwoCalculator;
use Modules\Examinations\App\Grades\Calculators\GradeThreeCalculator;
use Modules\Examinations\App\Grades\Contracts\GradeCalculatorInterface;

class GradeCalculatorFactory
{
    public static function make(Student $student, $yearRecord): GradeCalculatorInterface
    {
        $classroomNumber = $yearRecord->classroom->numeric_name;
        return match ($classroomNumber) {
            1 => new GradeOneCalculator($student, $yearRecord),
            2 => new GradeOneCalculator($student, $yearRecord),
            3 => new GradeOneCalculator($student, $yearRecord),
            4 => new GradeOneCalculator($student, $yearRecord),
            5 => new GradeTwoCalculator($student, $yearRecord),
            6 => new GradeTwoCalculator($student, $yearRecord),
            7 => new GradeThreeCalculator($student, $yearRecord),
            8 => new GradeThreeCalculator($student, $yearRecord),
            default => throw new \Exception("No calculator for student ID {$student->id}"),
        };
    }
}
