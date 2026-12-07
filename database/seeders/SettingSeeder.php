<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $settings = [
            ['key' => 'logo', 'type' => 'general', 'value' => 'seed/logo.png'],
            ['key' => 'about_us_ar', 'type' => 'general', 'value' => 'نقابة المحامين جهة مهنية مستقلة ترعى شؤون المحامين وتدافع عن العدالة.'],
            ['key' => 'about_us_en', 'type' => 'general', 'value' => 'The Bar Association is an independent professional body that serves lawyers and upholds justice.'],
            ['key' => 'about_us_tr', 'type' => 'general', 'value' => 'Barosu, avukatları temsil eden ve adaleti savunan bağımsız bir meslek kuruluşudur.'],
            ['key' => 'short_about_us_ar', 'type' => 'general', 'value' => 'نقابة المحامين — خدمة العدالة والمحامين.'],
            ['key' => 'short_about_us_en', 'type' => 'general', 'value' => 'Bar Association — serving justice and lawyers.'],
            ['key' => 'short_about_us_tr', 'type' => 'general', 'value' => 'Barosu — adalet ve avukatlar için hizmet.'],
        ];

        foreach ($settings as $setting) {
            Setting::query()->updateOrCreate(
                ['key' => $setting['key']],
                $setting
            );
        }
    }
}
