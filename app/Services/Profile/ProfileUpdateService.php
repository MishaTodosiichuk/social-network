<?php

namespace App\Services\Profile;

use App\Contracts\ProfileUpdateServiceInterface;
use App\Contracts\UserProfileRepositoryInterface;
use App\Models\User;
use RuntimeException;
use Throwable;

class ProfileUpdateService implements ProfileUpdateServiceInterface
{
    public function __construct(
        private readonly UserProfileRepositoryInterface $userProfileRepository,
    ) {}

    public function update(User $user, array $data): User
    {
        try {
            return $this->userProfileRepository->updateProfile($user, $data);
        } catch (Throwable $exception) {
            report($exception);

            throw new RuntimeException('Не вдалося оновити дані профілю. Спробуйте ще раз.', 0, $exception);
        }
    }
}
