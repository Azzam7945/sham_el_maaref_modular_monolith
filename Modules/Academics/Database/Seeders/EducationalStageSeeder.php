<?php

namespace Modules\Academics\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Academics\App\Models\EducationalStage;

class EducationalStageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $stages = [
            'Kindergarten',
            'Primary stage',
            'Preparatory stage',
            'Secondary stage',
        ];

        foreach ($stages as $stage) {


            EducationalStage::firstOrCreate(['name'=>$stage]);
        }
    }

}
