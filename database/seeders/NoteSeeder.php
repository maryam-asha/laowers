<?php

namespace Database\Seeders;

use App\Models\Note;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NoteSeeder extends Seeder
{
    public function run(): void
    {
        $userId = DB::table('users')->where('email', 'demo.user@example.com')->value('id');
        if (!$userId) {
            return;
        }

        Note::query()->firstOrCreate(
            [
                'user_id' => $userId,
                'phone' => '+963911111111',
                'subject' => 'Request for membership documents clarification.',
            ]
        );
    }
}
