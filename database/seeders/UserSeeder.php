<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        if (! Schema::hasColumn('users', 'google_id')) {
            $this->command?->warn('Skipped UserSeeder: users table schema does not match this project (missing google_id).');

            return;
        }

        $users = [
            [
                'google_id' => 'seed-google-1001',
                'name' => 'Demo User',
                'email' => 'demo.user@example.com',
                'image' => null,
                'open' => true,
            ],
            [
                'google_id' => 'seed-google-1002',
                'name' => 'Fatima Ali',
                'email' => 'fatima.user@example.com',
                'image' => null,
                'open' => true,
            ],
        ];

        foreach ($users as $user) {
            DB::table('users')->updateOrInsert(
                ['email' => $user['email']],
                array_merge($user, [
                    'created_at' => now(),
                    'updated_at' => now(),
                ])
            );
        }
    }
}
