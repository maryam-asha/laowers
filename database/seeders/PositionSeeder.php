<?php

namespace Database\Seeders;

use App\Models\Position;
use Illuminate\Database\Seeder;

class PositionSeeder extends Seeder
{
    public function run(): void
    {
        $positions = [
            ['name_ar' => 'رئيس مجلس', 'name_en' => 'Bar President', 'name_tr' => 'Kurul Başkanı'],
            ['name_ar' => 'نائب نقيب', 'name_en' => 'Vice President', 'name_tr' => 'Başkan Yardımcısı'],
            ['name_ar' => 'أمين سر', 'name_en' => 'Secretary', 'name_tr' => 'Sekreter'],
            ['name_ar' => 'أمين صندوق', 'name_en' => 'Treasurer', 'name_tr' => 'Sayman'],
            ['name_ar' => 'عضو مجلس', 'name_en' => 'Council Member', 'name_tr' => 'Kurul Üyesi'],
            ['name_ar' => 'عضو لجنة', 'name_en' => 'Committee Member', 'name_tr' => 'Komite Üyesi'],
            ['name_ar' => 'محامٍ', 'name_en' => 'Lawyer', 'name_tr' => 'Avukat'],
        ];

        foreach ($positions as $position) {
            Position::query()->firstOrCreate(
                ['name_en' => $position['name_en']],
                $position
            );
        }
    }
}
