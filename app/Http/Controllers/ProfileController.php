<?php

namespace App\Http\Controllers;

use App\Data\UserData;
use App\Http\Requests\ProfileImagesUpdateRequest;
use App\Http\Requests\ProfileUpdateRequest;
use App\Models\User;
use App\Services\Profile\ProfileImageService\ProfileImageServiceInterface;
use App\Services\Profile\ProfileUpdateService\ProfileUpdateServiceInterface;
use App\Support\BannerPayload;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Inertia\Inertia;
use Inertia\Response;

class ProfileController extends Controller
{
    public function __construct(
        private readonly ProfileImageServiceInterface  $profileImageService,
        private readonly ProfileUpdateServiceInterface $profileUpdateService,
    ) {}

    /**
     * Display the user's profile form.
     */
    public function show(User $user): Response
    {
        return Inertia::render('Profile/Show', [
            'user' => UserData::fromModel($user),
        ]);
    }

    public function edit(Request $request): Response
    {
        return Inertia::render('Profile/Edit', [
            'mustVerifyEmail' => $request->user() instanceof MustVerifyEmail,
            'status' => session('status'),
        ]);
    }

    public function updateImages(ProfileImagesUpdateRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $this->profileImageService->updateImages($user, [
            'cover' => $request->file('cover'),
            'avatar' => $request->file('avatar'),
        ]);

        return back()->with(
            'banner',
            BannerPayload::success(
                title: 'Images updated',
                message: 'Profile images updated successfully.',
            )->toArray(),
        );
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        $updatedUser = $this->profileUpdateService->update(
            $user,
            $request->validated(),
        );

        return to_route('profile.show', $updatedUser)->with(
            'banner',
            BannerPayload::success(
                title: 'Profile saved',
                message: 'Profile information updated successfully.',
            )->toArray(),
        );
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
