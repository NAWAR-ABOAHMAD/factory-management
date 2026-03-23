<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetPermissionTeamFromAuthUser
{
    /**
     * Spatie teams: use authenticated user's tenant, or 0 for system (super admin) context.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()) {
            setPermissionsTeamId($request->user()->tenant_id ?? 0);
        } else {
            setPermissionsTeamId(null);
        }

        return $next($request);
    }
}
