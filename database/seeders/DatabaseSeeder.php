<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RegionSeeder::class,
            CountrySeeder::class,
            LocationSeeder::class,
            DepartmentSeeder::class,
            JobSeeder::class,
            EmployeeSeeder::class,
            DependentSeeder::class,
        ]);
    }
}
