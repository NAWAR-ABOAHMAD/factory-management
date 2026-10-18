<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

final class AuthRedirect
{
    public static function panelUrl(?User $user): string
    {
        if (! $user) {
            return url('/');
        }

        if ($user->isSuperAdmin()) {
            return url('/admin');
        }

        if ($user->tenant_id) {
            return url('/factory');
        }

        return url('/');
    }

    public static function afterLogin(Request $request, User $user): Response
    {
        $fallback = self::panelUrl($user);
        $intended = $request->session()->pull('url.intended');
        $path = $intended ? (parse_url($intended, PHP_URL_PATH) ?: '') : '';

        if (! $intended || in_array($path, ['/login', '/register', '/dashboard'], true)) {
            $intended = $fallback;
        }

        return Inertia::location($intended);
    }
}
