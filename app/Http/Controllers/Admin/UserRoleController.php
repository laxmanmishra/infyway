<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Spatie\Permission\Models\Role;

class UserRoleController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:admin.users.manage');
    }

    public function index(Request $request)
    {
        $users = User::query()
            ->with(['roles:id,name'])
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        $tenantId = getPermissionsTeamId();
        $roles = Role::query()
            ->where(function ($q) use ($tenantId) {
                $q->whereNull('tenant_id')->orWhere('tenant_id', $tenantId);
            })
            ->orderBy('name')
            ->get(['id', 'name']);

        return Inertia::render('Admin/Users/Index', [
            'users' => $users,
            'roles' => $roles,
        ]);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'roles' => ['array'],
            'roles.*' => ['integer', 'exists:roles,id'],
        ]);

        $beforeRoleIds = $user->roles->pluck('id')->values();

        $tenantId = getPermissionsTeamId();
        $roles = Role::query()
            ->whereIn('id', $data['roles'] ?? [])
            ->where(function ($q) use ($tenantId) {
                $q->whereNull('tenant_id')->orWhere('tenant_id', $tenantId);
            })
            ->get();
        $user->syncRoles($roles);

        activity()
            ->useLog('erp')
            ->causedBy($request->user())
            ->performedOn($user)
            ->withProperties([
                'tenant_id' => $tenantId,
                'user_id' => $user->id,
                'before_role_ids' => $beforeRoleIds,
                'after_role_ids' => $roles->pluck('id')->values(),
            ])
            ->log('rbac.user_roles.updated');

        return back();
    }
}
