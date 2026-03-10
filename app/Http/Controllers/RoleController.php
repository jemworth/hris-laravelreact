<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreRoleRequest;
use App\Http\Requests\UpdateRoleRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

/**
 * Controller for Role resource (create, edit, matrix sync, delete).
 */
class RoleController extends Controller
{
    /** Roles that cannot be deleted. */
    protected const PROTECTED_ROLES = ['admin', 'hr', 'employee'];

    /**
     * Display roles index with permissions matrix.
     */
    public function index(): View
    {
        $roles = Role::where('guard_name', 'web')->with('permissions')->orderBy('name')->get();
        $permissions = Permission::where('guard_name', 'web')->orderBy('name')->get();
        $permissionModules = config('permissions.modules', []);
        $permByName = $permissions->keyBy('name');
        $rolePermIds = [];
        foreach ($roles as $role) {
            $rolePermIds[$role->id] = $role->permissions->pluck('id')->toArray();
        }

        return view('roles.index', compact('roles', 'permissions', 'permissionModules', 'permByName', 'rolePermIds'));
    }

    /**
     * Sync permissions for all roles from the matrix form.
     */
    public function syncPermissions(Request $request): RedirectResponse
    {
        $request->validate([
            'roles' => 'nullable|array',
            'roles.*' => 'nullable|array',
            'roles.*.*' => 'exists:permissions,id',
        ]);

        $roles = Role::where('guard_name', 'web')->get();
        foreach ($roles as $role) {
            $permIds = $request->input("roles.{$role->id}", []);
            $permIds = is_array($permIds) ? $permIds : [];
            $role->syncPermissions(
                empty($permIds) ? [] : Permission::whereIn('id', $permIds)->pluck('name')
            );
        }

        return redirect()->route('roles.index')->with('success', 'Permissions updated for all roles.');
    }

    /**
     * Show the form for creating a new role.
     */
    public function create(): View
    {
        $permissions = Permission::where('guard_name', 'web')->orderBy('name')->get();
        $permissionModules = config('permissions.modules', []);

        return view('roles.create', compact('permissions', 'permissionModules'));
    }

    /**
     * Store a newly created role.
     */
    public function store(StoreRoleRequest $request): RedirectResponse
    {
        $role = Role::create(['name' => $request->validated('name'), 'guard_name' => 'web']);
        $permIds = $request->validated('permissions', []);
        if (! empty($permIds)) {
            $role->syncPermissions(Permission::whereIn('id', $permIds)->pluck('name'));
        }

        return redirect()->route('roles.index')->with('success', 'Role created successfully.');
    }

    /**
     * Show the form for editing the specified role.
     */
    public function edit(Role $role): View
    {
        $role->load('permissions');
        $permissions = Permission::where('guard_name', 'web')->orderBy('name')->get();
        $permissionModules = config('permissions.modules', []);

        return view('roles.edit', compact('role', 'permissions', 'permissionModules'));
    }

    /**
     * Update the specified role.
     */
    public function update(UpdateRoleRequest $request, Role $role): RedirectResponse
    {
        $role->update(['name' => $request->validated('name')]);
        $permIds = $request->validated('permissions', []);
        $role->syncPermissions(
            ! empty($permIds) ? Permission::whereIn('id', $permIds)->pluck('name') : []
        );

        return redirect()->route('roles.index')->with('success', 'Role updated successfully.');
    }

    /**
     * Remove the specified role.
     */
    public function destroy(Role $role): RedirectResponse
    {
        if (in_array($role->name, self::PROTECTED_ROLES, true)) {
            return redirect()->route('roles.index')->with('error', 'System roles (admin, hr, employee) cannot be deleted.');
        }

        $role->delete();

        return redirect()->route('roles.index')->with('success', 'Role deleted successfully.');
    }
}
