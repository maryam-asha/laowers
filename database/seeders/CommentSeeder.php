<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CommentSeeder extends Seeder
{
    public function run(): void
    {
        $userId = DB::table('users')->where('email', 'demo.user@example.com')->value('id');
        $postId = Post::query()->where('title_en', 'Opening of the new lawyers training course')->value('id');

        if (!$userId || !$postId) {
            return;
        }

        Comment::query()->firstOrCreate(
            [
                'user_id' => $userId,
                'post_id' => $postId,
                'comment' => 'Excellent initiative for new lawyers.',
            ]
        );
    }
}
