<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\Academics\Database\Seeders\ClassroomSeeder;
use Modules\Core\Database\Seeders\StatusSeeder;
use Modules\Users\Database\Seeders\RolePermissionSeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            LibsSeeder::class,
            RolePermissionSeeder::class,
            ClassroomSeeder::class,
            StatusSeeder::class

        ]);

    }
}
