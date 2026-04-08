<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Region;

class RegionSeeder extends Seeder
{
    public function run(): void
    {
        Region::insert([
            ['region_name' => 'Asia'],
            ['region_name' => 'Europe'],
            ['region_name' => 'North America'],
        ]);
    }
}
