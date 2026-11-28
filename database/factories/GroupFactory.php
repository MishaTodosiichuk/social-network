<?php

namespace Database\Factories;

use App\Models\Group;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Group>
 */
class GroupFactory extends Factory
{
    protected $model = Group::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->words(3, true);
        $createdAt = fake()->dateTimeBetween('-30 days', 'now');

        return [
            'name' => Str::title($name),
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(6)),
            'about' => fake()->sentence(),
            'user_id' => User::factory(),
            'deleted_by' => null,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ];
    }
}
