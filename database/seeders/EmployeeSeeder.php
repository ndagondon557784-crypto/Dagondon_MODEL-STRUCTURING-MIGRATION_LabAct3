<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Employee;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        Employee::insert([
            [
                'first_name' => 'Juan',
                'last_name' => 'Dela Cruz',
                'email' => 'juan@example.com',
                'phone_number' => '09171234567',
                'hire_date' => '2024-01-15',
                'job_id' => 1,
                'salary' => 40000,
                'manager_id' => null,
                'department_id' => 1,
            ],
            [
                'first_name' => 'Anna',
                'last_name' => 'Schmidt',
                'email' => 'anna@example.com',
                'phone_number' => '030123456',
                'hire_date' => '2024-02-01',
                'job_id' => 2,
                'salary' => 35000,
                'manager_id' => 1,
                'department_id' => 2,
            ],
        ]);
    }
}
