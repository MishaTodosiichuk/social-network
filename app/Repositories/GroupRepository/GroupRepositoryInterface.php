<?php

namespace App\Repositories\GroupRepository;

interface GroupRepositoryInterface
{
    public function findIdByUuid(string $uuid): ?int;
}
