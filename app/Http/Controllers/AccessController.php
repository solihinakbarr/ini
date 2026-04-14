<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Traits\PermissionTrait;

class AccessController extends Controller
{
    use PermissionTrait;

    public function index()
    {
        $this->checkPermission('Role Edit');

        $roles = Role::with('permissions')->get();
        $permissions = Permission::orderBy('name')->get();

        // Kelompokkan permission berdasarkan prefix
        $groupedPermissions = [];
        foreach ($permissions as $permission) {
            $parts = explode(' ', $permission->name);
            $group = ucfirst($parts[0]);
            $groupedPermissions[$group][] = $permission;
        }
        ksort($groupedPermissions);

        return view('access.index', compact('roles', 'groupedPermissions'));
    }

    public function update(Request $request)
    {
        $this->checkPermission('Role Edit');

        $role = Role::findOrFail($request->role_id);
        $permissions = $request->permissions ?? [];

        $role->syncPermissions($permissions);

        return response()->json(['success' => true, 'message' => 'Permission berhasil diupdate']);
    }
}
