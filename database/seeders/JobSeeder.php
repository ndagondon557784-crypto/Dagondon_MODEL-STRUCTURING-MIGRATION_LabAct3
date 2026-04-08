<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Job;

class JobSeeder extends Seeder
{
    public function run(): void
    {
        Job::insert([
            ['job_title' => 'Software Engineer', 'min_salary' => 30000, 'max_salary' => 60000],
            ['job_title' => 'HR Specialist', 'min_salary' => 25000, 'max_salary' => 50000],
        ]);
    }
}
