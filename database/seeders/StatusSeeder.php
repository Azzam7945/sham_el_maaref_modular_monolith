<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\Core\App\Models\Status;

class StatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
    Status::create([
        'title' => 'Pending'
    
        ]);
    
        Status::create([
        'title' => 'Borrowed'
        
        ]);
    
        Status::create([
        'title' => 'Returned'
            
        ]);
    
        Status::create([
            'title' => 'Rejected'
                
        ]);
    
        Status::create([
            'title' => 'Approved'
                
        ]);
    
    }
}
