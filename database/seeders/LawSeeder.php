<?php

namespace Database\Seeders;

use App\Models\Law;
use Illuminate\Database\Seeder;

class LawSeeder extends Seeder
{
    public function run(): void
    {
        $laws = [
            [
                'name_ar' => 'قانون تنظيم مهنة المحاماة',
                'name_en' => 'Law regulating the legal profession',
                'name_tr' => 'Avukatlık mesleğini düzenleyen kanun',
                'description_ar' => 'ينظم شروط ممارسة المهنة وحقوق المحامين وواجباتهم.',
                'description_en' => 'Regulates practice requirements and the rights and duties of lawyers.',
                'description_tr' => 'Meslek şartlarını ve avukatların hak ile yükümlülüklerini düzenler.',
                'file' => 'seed/laws/profession.pdf',
                'open' => true,
            ],
            [
                'name_ar' => 'نظام أتعاب المحاماة',
                'name_en' => 'Legal fees regulations',
                'name_tr' => 'Avukatlık ücretleri yönetmeliği',
                'description_ar' => 'يحدد ضوابط الأتعاب والعقود المهنية بين المحامي والموكل.',
                'description_en' => 'Sets the rules for fees and professional contracts between lawyer and client.',
                'description_tr' => 'Avukat ile müvekkil arasındaki ücret ve sözleşme kurallarını belirler.',
                'file' => 'seed/laws/fees.pdf',
                'open' => true,
            ],
        ];

        foreach ($laws as $law) {
            Law::withoutEvents(function () use ($law) {
                Law::query()->updateOrCreate(
                    ['name_en' => $law['name_en']],
                    $law
                );
            });
        }
    }
}
