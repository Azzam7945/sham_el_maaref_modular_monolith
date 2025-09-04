<?php

namespace Modules\Academics\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Academics\App\Models\Classroom;
use Modules\Academics\App\Models\EducationalStage;

class ClassroomSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $stages = [
            'Kindergarten' => ['kindergarten'],
            'Primary stage' => ['class 1', 'class 2', 'class 3', 'class 4', 'class 5', 'class 6'],
            'Preparatory stage' => ['class 7', 'class 8', 'class 9'],
            'Secondary stage' => ['class 10', 'class 11', 'Bachelor'],
        ];

        foreach ($stages as $stageName => $classroomNames) {
            $stage = EducationalStage::where('name', $stageName)->first();

            if (!$stage) {
                throw new \Exception("Educational stage '$stageName' not found.");
            }

            foreach ($classroomNames as $classroomName) {
                Classroom::firstOrCreate([
                    'name' => $classroomName,
                    'educational_stage_id' => $stage->id,
                ]);
            }
        }
    }
}
