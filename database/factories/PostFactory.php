<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    protected $model = Post::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $createdAt = fake()->dateTimeBetween('-30 days', 'now');

        return [
            'body' => fake()->paragraphs(random_int(1, 3), true),
            'user_id' => User::factory(),
            'group_id' => null,
            'deleted_by' => null,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ];
    }
}
