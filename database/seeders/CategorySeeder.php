<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name_ar' => 'أخبار', 'name_en' => 'News', 'name_tr' => 'Haberler', 'open' => true],
            ['name_ar' => 'فعاليات', 'name_en' => 'Events', 'name_tr' => 'Etkinlikler', 'open' => true],
            ['name_ar' => 'إعلانات', 'name_en' => 'Announcements', 'name_tr' => 'Duyurular', 'open' => true],
            ['name_ar' => 'قوانين', 'name_en' => 'Legislation', 'name_tr' => 'Mevzuat', 'open' => true],
        ];

        foreach ($categories as $category) {
            Category::query()->firstOrCreate(
                ['name_en' => $category['name_en']],
                $category
            );
        }
    }
}
