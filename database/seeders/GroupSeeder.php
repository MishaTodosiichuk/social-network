<?php

namespace Database\Seeders;

use App\Models\Group;
use App\Models\User;
use Illuminate\Database\Seeder;

class GroupSeeder extends Seeder
{
    public function run(): void
    {
        $owner = User::query()->first() ?? User::factory()->create();

        $groups = [
            [
                'name' => 'Laravel & PHP Developers',
                'about' => 'Архітектура, патерни, тестування та продуктивність у Laravel.',
            ],
            [
                'name' => 'Vue, Inertia & TypeScript',
                'about' => 'Компоненти, композибли, типізація та плавний UX на фронтенді.',
            ],
            [
                'name' => 'Backend & System Design',
                'about' => 'Черги, бази даних, транзакції, інтеграції та масштабування.',
            ],
            [
                'name' => 'Bucharest Tech & Travel',
                'about' => 'Мітапи, спільнота та нотатки з поїздок.',
            ],
        ];

        foreach ($groups as $groupData) {
            Group::factory()->create([
                ...$groupData,
                'user_id' => $owner->uuid,
            ]);
        }

        Group::factory()
            ->count(6)
            ->create([
                'user_id' => $owner->uuid,
            ]);
    }
}
