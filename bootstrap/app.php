<?php

use App\Http\Middleware\EnsureFactoryMember;
use App\Http\Middleware\ForceInertiaExternalRedirect;
use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\SetPermissionTeamFromAuthUser;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            SetPermissionTeamFromAuthUser::class,
            HandleInertiaRequests::class,
            ForceInertiaExternalRedirect::class,
        ]);

        $middleware->redirectGuestsTo('/login');
        $middleware->redirectUsersTo(function ($request) {
            $user = $request->user();
            if ($user?->isSuperAdmin()) {
                return '/admin';
            }
            if ($user?->tenant_id) {
                return '/factory';
            }

            return '/';
        });

        $middleware->alias([
            'factory.member' => EnsureFactoryMember::class,
            'permission' => PermissionMiddleware::class,
            'role' => RoleMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
