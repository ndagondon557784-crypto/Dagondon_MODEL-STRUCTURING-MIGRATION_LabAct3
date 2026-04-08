<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Department;

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        Department::insert([
            ['department_name' => 'IT', 'location_id' => 1],
            ['department_name' => 'HR', 'location_id' => 2],
        ]);
    }
}
