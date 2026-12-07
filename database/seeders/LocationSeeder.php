<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            ['name_ar' => 'دمشق', 'name_en' => 'Damascus', 'name_tr' => 'Şam'],
            ['name_ar' => 'حلب', 'name_en' => 'Aleppo', 'name_tr' => 'Halep'],
            ['name_ar' => 'اللاذقية', 'name_en' => 'Latakia', 'name_tr' => 'Lazkiye'],
            ['name_ar' => 'حمص', 'name_en' => 'Homs', 'name_tr' => 'Humus'],
        ];

        foreach ($locations as $location) {
            Location::query()->firstOrCreate(
                ['name_en' => $location['name_en']],
                $location
            );
        }
    }
}
