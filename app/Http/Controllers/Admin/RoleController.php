<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:admin.rbac.manage');
    }

    protected function scopedRoles()
    {
        $tenantId = getPermissionsTeamId();

        return Role::query()->where(function ($q) use ($tenantId) {
            $q->whereNull('tenant_id')->orWhere('tenant_id', $tenantId);
        });
    }

    public function index()
    {
        $roles = $this->scopedRoles()
            ->orderBy('name')
            ->withCount('users')
            ->paginate(20)
            ->withQueryString();

        return Inertia::render('Admin/Roles/Index', [
            'roles' => $roles,
        ]);
    }

    public function create()
    {
        $permissions = Permission::query()
            ->orderBy('name')
            ->get(['id', 'name']);

        return Inertia::render('Admin/Roles/Create', [
            'permissions' => $permissions,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:190'],
            'permissions' => ['array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ]);

        $role = Role::query()->create([
            'name' => $data['name'],
            'guard_name' => 'web',
        ]);

        $permissions = Permission::query()->whereIn('id', $data['permissions'] ?? [])->get();
        $role->syncPermissions($permissions);

        activity()
            ->useLog('erp')
            ->causedBy($request->user())
            ->withProperties([
                'tenant_id' => getPermissionsTeamId(),
                'role_id' => $role->id,
                'role_name' => $role->name,
                'permission_ids' => $permissions->pluck('id')->values(),
            ])
            ->log('rbac.role.created');

        return redirect()->route('admin.roles.edit', $role);
    }

    public function edit(int $role)
    {
        $role = $this->scopedRoles()->findOrFail($role);

        $permissions = Permission::query()
            ->orderBy('name')
            ->get(['id', 'name']);

        $role->load('permissions:id,name');

        return Inertia::render('Admin/Roles/Edit', [
            'role' => [
                'id' => $role->id,
                'name' => $role->name,
                'permissions' => $role->permissions->pluck('id')->values(),
            ],
            'permissions' => $permissions,
        ]);
    }

    public function update(Request $request, int $role)
    {
        $role = $this->scopedRoles()->findOrFail($role);

        $beforePermissionIds = $role->permissions()->pluck('id')->values();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:190'],
            'permissions' => ['array'],
            'permissions.*' => ['integer', 'exists:permissions,id'],
        ]);

        $role->update([
            'name' => $data['name'],
        ]);

        $permissions = Permission::query()->whereIn('id', $data['permissions'] ?? [])->get();
        $role->syncPermissions($permissions);

        activity()
            ->useLog('erp')
            ->causedBy($request->user())
            ->withProperties([
                'tenant_id' => getPermissionsTeamId(),
                'role_id' => $role->id,
                'role_name' => $role->name,
                'before_permission_ids' => $beforePermissionIds,
                'after_permission_ids' => $permissions->pluck('id')->values(),
            ])
            ->log('rbac.role.updated');

        return redirect()->route('admin.roles.edit', $role);
    }

    public function destroy(int $role)
    {
        $role = $this->scopedRoles()->findOrFail($role);
        $roleId = $role->id;
        $roleName = $role->name;
        $role->delete();

        activity()
            ->useLog('erp')
            ->causedBy(request()->user())
            ->withProperties([
                'tenant_id' => getPermissionsTeamId(),
                'role_id' => $roleId,
                'role_name' => $roleName,
            ])
            ->log('rbac.role.deleted');

        return redirect()->route('admin.roles.index');
    }
}
