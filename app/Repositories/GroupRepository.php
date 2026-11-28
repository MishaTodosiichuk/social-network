<?php

namespace App\Repositories;

use App\Contracts\GroupRepositoryInterface;
use App\Models\Group;

class GroupRepository implements GroupRepositoryInterface
{
    public function findIdByUuid(string $uuid): ?int
    {
        return Group::query()
            ->where('uuid', $uuid)
            ->value('id');
    }
}
