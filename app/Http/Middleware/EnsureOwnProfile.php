<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureOwnProfile
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $authUser = $request->user();
        $profileUser = $request->route('user');

        if (! $authUser) {
            abort(401);
        }

        if ($profileUser instanceof User) {
            if ((int) $authUser->id !== (int) $profileUser->id) {
                abort(403, 'You do not have permission to access this profile.');
            }
        } elseif (is_string($profileUser)) {
            if ($authUser->username !== $profileUser) {
                abort(403, 'You do not have permission to access this profile.');
            }
        }

        return $next($request);
    }
}
