<?php

namespace Modules\Examinations\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MarkTypeSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('mark_types')->insert([
            [
                'name' => 'Oral',
                'weight' => 10.00,
                'is_exam' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Homework & Worksheets',
                'weight' => 10.00,
                'is_exam' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Activities & Initiatives',
                'weight' => 20.00,
                'is_exam' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Quiz',
                'weight' => 20.00,
                'is_exam' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Term Exam',
                'weight' => 40.00,
                'is_exam' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}


