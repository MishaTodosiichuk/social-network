<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\PasswordUpdateRequest;
use App\Services\Profile\PasswordUpdateService\PasswordUpdateServiceInterface;
use App\Support\BannerPayload;
use Illuminate\Http\RedirectResponse;

class PasswordController extends Controller
{
    public function __construct(
        private readonly PasswordUpdateServiceInterface $passwordUpdateService,
    ) {}

    /**
     * Update the user's password.
     */
    public function update(PasswordUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        $updatedUser = $this->passwordUpdateService->update(
            $user,
            $request->validated('password'),
        );

        return to_route('profile.show', $updatedUser)->with(
            'banner',
            BannerPayload::success(
                title: 'Password updated',
                message: 'Password updated successfully.',
            )->toArray(),
        );
    }
}
