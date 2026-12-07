<?php

namespace Database\Seeders;

use App\Models\Council;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class CouncilSeeder extends Seeder
{
    public function run(): void
    {
        $councils = [
            [
                'start_date' => Carbon::today()->subMonths(6)->toDateString(),
                'end_date' => Carbon::today()->addYears(2)->toDateString(),
                'open' => true,
            ],
            [
                'start_date' => Carbon::today()->subYears(4)->toDateString(),
                'end_date' => Carbon::today()->subMonths(7)->toDateString(),
                'open' => true,
            ],
        ];

        foreach ($councils as $council) {
            Council::query()->firstOrCreate(
                [
                    'start_date' => $council['start_date'],
                    'end_date' => $council['end_date'],
                ],
                $council
            );
        }
    }
}
