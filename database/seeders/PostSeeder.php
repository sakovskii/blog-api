<?php

namespace Database\Seeders;

use App\Models\Notification;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $posts = Post::factory()->count(20)->create();

        //notifications about a created post for all users
        $users = User::all();
        foreach ($posts as $post) {
            foreach ($users as $user) {
                Notification::create([
                    'user_id' => $user->id,
                    'post_id' => $post->id,
                    'message' => "Пользователь {$post->author->name} публиковал новый пост '$post->title'"
                ]);
            }
        }
    }
}
