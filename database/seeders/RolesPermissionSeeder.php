<?php

namespace Database\Seeders;

use Modules\Users\App\Models\User;
use  Modules\Academics\App\Models\Classroom;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Modules\Core\App\Models\Status;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesPermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'first_name' => 'saleh',
            'last_name' => 'lala',
            'email' => 'saleh@example.com',
            'phone' => '1234567890',
            'is_active' => true,
            'image' => null, 
            'birthday' => '2000-01-01',
            'device_token' => null,
            'email_verified_at' => now(),
            'password' => Hash::make('password123'), 
        ]);



        User::create([
            'first_name' => 'omar',
            'last_name' => 'lala',
            'email' => 'omar@example.com',
            'phone' => '1234567891',
            'is_active' => true,
            'image' => null, 
            'birthday' => '2015-01-01',
            'device_token' => null,
            'email_verified_at' => now(),
            'password' => Hash::make('password123'), 
        ]);


$classrooms = [


            'kindergarten',
            'class 1',
            'class 2',
            'class 3',
            'class 4',
            'class 5',
            'class 6',
            'class 7',
            'class 8',
            'class 9',
            'class 10',
            'class 11',
            'Bachelor'
        ];

        foreach($classrooms as $classroomName){
            Classroom::firstOrCreate(['name'=>$classroomName]);
        }

}
}
