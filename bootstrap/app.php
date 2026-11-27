<?php

use App\Http\Middleware\HandleInertiaRequests;
use App\Support\BannerPayload;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
        ]);

        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->renderable(function (Throwable $exception, Request $request) {
            if ($exception instanceof ValidationException || ! $request->is('profile*')) {
                return null;
            }

            report($exception);

            $banner = BannerPayload::fromThrowable(
                $exception,
                fallbackMessage: 'Something went wrong. Please try again.',
            );

            return back()
                ->withInput()
                ->with('banner', $banner->toArray());
        });
    })->create();
