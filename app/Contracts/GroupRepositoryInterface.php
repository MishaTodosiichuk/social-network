<?php

namespace App\Contracts;

interface GroupRepositoryInterface
{
    public function findIdByUuid(string $uuid): ?int;
}
