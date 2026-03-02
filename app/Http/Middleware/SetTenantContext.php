<?php

namespace App\Http\Middleware;

use Closure;
use App\Models\Tenant;
use Illuminate\Http\Request;

class SetTenantContext
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        abort_unless($user && $user->tenant_id, 403);

        app()->instance('tenant_id', $user->tenant_id);

        $tenant = Tenant::query()->find($user->tenant_id);
        if ($tenant) {
            app()->instance('tenant', $tenant);
        }
        if ($tenant && !empty($tenant->timezone)) {
            @date_default_timezone_set($tenant->timezone);
            config(['app.timezone' => $tenant->timezone]);
        }

        setPermissionsTeamId($user->tenant_id);

        return $next($request);
    }
}
