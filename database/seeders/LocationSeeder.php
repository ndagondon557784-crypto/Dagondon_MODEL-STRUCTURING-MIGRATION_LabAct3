<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Location;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        Location::insert([
            ['street_address' => '123 Main St', 'postal_code' => '8000', 'city' => 'Davao', 'state_province' => 'Davao Region', 'country_id' => 1],
            ['street_address' => '456 Berlin Rd', 'postal_code' => '10115', 'city' => 'Berlin', 'state_province' => 'Berlin', 'country_id' => 2],
        ]);
    }
}
