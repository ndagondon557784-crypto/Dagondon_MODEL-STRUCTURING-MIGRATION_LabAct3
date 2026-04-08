<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Dependent;

class DependentSeeder extends Seeder
{
    public function run(): void
    {
        Dependent::insert([
            ['first_name' => 'Maria', 'last_name' => 'Dela Cruz', 'relationship' => 'Spouse', 'employee_id' => 1],
            ['first_name' => 'Peter', 'last_name' => 'Schmidt', 'relationship' => 'Child', 'employee_id' => 2],
        ]);
    }
}
