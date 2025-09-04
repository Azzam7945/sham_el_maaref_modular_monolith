<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\Users\App\Models\User;
use Illuminate\Support\Facades\Hash;
class LibsSeeder extends Seeder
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

        
    
    }
}
