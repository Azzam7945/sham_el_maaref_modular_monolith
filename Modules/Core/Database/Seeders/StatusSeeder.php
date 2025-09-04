<?php

namespace Modules\Core\Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $statuses = [
            ['title' => 'pending'],
            ['title' => 'approved'],
            ['title' => 'rejected'],
            ['title' => 'completed'],
            ['title' => 'available'],
            ['title' => 'confirmed'],


        ];

        DB::table('statuses')->insert($statuses);
    }
 }

