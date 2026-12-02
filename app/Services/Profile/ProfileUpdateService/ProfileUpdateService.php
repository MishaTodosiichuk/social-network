<?php

namespace App\Services\Profile\ProfileUpdateService;

use App\Models\User;
use App\Repositories\UserProfileRepository\UserProfileRepositoryInterface;
use RuntimeException;
use Throwable;

readonly class ProfileUpdateService implements ProfileUpdateServiceInterface
{
    public function __construct(
        private UserProfileRepositoryInterface $userProfileRepository,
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
