<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Country;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
        Country::insert([
            ['country_name' => 'Philippines', 'region_id' => 1],
            ['country_name' => 'Germany', 'region_id' => 2],
            ['country_name' => 'United States', 'region_id' => 3],
        ]);
    }
}
