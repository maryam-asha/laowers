<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            PermissionSeeder::class,
            AdminSeeder::class,
            SettingSeeder::class,
            LocationSeeder::class,
            CategorySeeder::class,
            PositionSeeder::class,
            CouncilSeeder::class,
            MemberSeeder::class,
            PostSeeder::class,
            LawSeeder::class,
            QuestionSeeder::class,
            UserSeeder::class,
            CommentSeeder::class,
            NoteSeeder::class,
        ]);
    }
}
