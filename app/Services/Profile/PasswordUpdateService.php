<?php

namespace App\Services\Profile;

use App\Contracts\PasswordUpdateServiceInterface;
use App\Contracts\UserPasswordRepositoryInterface;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use RuntimeException;
use Throwable;

class PasswordUpdateService implements PasswordUpdateServiceInterface
{
    public function __construct(
        private readonly UserPasswordRepositoryInterface $userPasswordRepository,
    ) {}

    public function update(User $user, string $plainPassword): User
    {
        try {
            $hashedPassword = Hash::make($plainPassword);

            return $this->userPasswordRepository->updatePassword($user, $hashedPassword);
        } catch (Throwable $exception) {
            report($exception);

            throw new RuntimeException('Could not update password. Please try again.', 0, $exception);
        }
    }
}
