<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;
use Spatie\Permission\Models\Permission;

/**
 * Controller for Permission resource (CRUD).
 */
class PermissionController extends Controller
{
    /**
     * Display a listing of permissions.
     */
    public function index(): View
    {
        $permissions = Permission::where('guard_name', 'web')
            ->withCount('roles')
            ->with('roles')
            ->orderBy('name')
            ->paginate(15);

        return view('permissions.index', compact('permissions'));
    }

    /**
     * Store a newly created permission.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:125|unique:permissions,name',
        ]);

        Permission::create(['name' => $validated['name'], 'guard_name' => 'web']);

        return redirect()->route('permissions.index')->with('success', 'Permission created.');
    }

    /**
     * Update the specified permission.
     */
    public function update(Request $request, Permission $permission): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:125|unique:permissions,name,' . $permission->id,
        ]);

        $permission->update(['name' => $validated['name']]);

        return redirect()->route('permissions.index')->with('success', 'Permission updated.');
    }

    /**
     * Remove the specified permission.
     */
    public function destroy(Permission $permission): RedirectResponse
    {
        try {
            $permission->delete();
            return redirect()->route('permissions.index')->with('success', 'Permission deleted.');
        } catch (\Exception $e) {
            Log::error('PermissionController@destroy: ' . $e->getMessage());
            return back()->with('error', 'Cannot delete permission. It may be assigned to roles.');
        }
    }
}
