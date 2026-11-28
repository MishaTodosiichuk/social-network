<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $authors = User::query()->count() >= 5
            ? User::query()->take(8)->get()
            : User::factory()->count(8)->create();

        if ($authors->isEmpty()) {
            $authors = User::factory()->count(8)->create();
        }

        $totalPosts = 45;
        $baseTime = Carbon::now();

        for ($i = 0; $i < $totalPosts; $i++) {
            $author = $authors[$i % $authors->count()];
            $timestamp = $baseTime->copy()->subMinutes(($totalPosts - $i) * 15);

            Post::query()->create([
                'body' => fake()->paragraphs(random_int(1, 3), true),
                'user_id' => $author->id,
                'group_id' => null,
                'deleted_by' => null,
                'created_at' => $timestamp,
                'updated_at' => $timestamp,
            ]);
        }
    }
}
