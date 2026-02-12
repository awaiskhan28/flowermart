<?php

namespace Database\Seeders;

use App\Models\City;
use Illuminate\Database\Seeder;


class CitySeeder extends Seeder
{
    public function run()
    {
        $cities = [
            'Abu Dhabi',
            'Dubai',
            'Sharjah',
            'Ajman',
            'Umm Al Quwain',
            'Ras Al Khaimah',
            'Fujairah',
        ];

        foreach ($cities as $name) {
            City::firstOrCreate(['name' => $name]);
        }
    }
}
