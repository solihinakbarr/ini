<?php

// app/Http/Controllers/RoleController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use App\Traits\PermissionTrait;

class RoleController extends Controller
{
    use PermissionTrait;

    public function index()
    {
        $this->checkPermission('Role Index');

        $roles = Role::all();
        $permissions = Permission::all(); // Tambahkan ini
        return view('roles.index', compact('roles', 'permissions'));
    }

    public function create()
    {
        $this->checkPermission('Role Create');

        $permissions = Permission::all();
        return view('roles.create', compact('permissions'));
    }

    public function store(Request $request)
    {
        $this->checkPermission('Role Create');

        $request->validate([
            'name' => 'required|unique:roles,name',
            'permissions' => 'array'
        ]);

        $role = Role::create(['name' => $request->name]);

        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        }

        return redirect()->route('roles.index')->with('success', 'Role berhasil ditambahkan');
    }

    public function edit($id)
    {
        $this->checkPermission('Role Edit');

        $role = Role::findOrFail($id);
        $permissions = Permission::all();
        $rolePermissions = $role->permissions->pluck('name')->toArray();

        return view('roles.edit', compact('role', 'permissions', 'rolePermissions'));
    }

    public function update(Request $request, $id)
    {
        $this->checkPermission('Role Edit');

        $request->validate([
            'name' => 'required|unique:roles,name,' . $id,
            'permissions' => 'array'
        ]);

        $role = Role::findOrFail($id);
        $role->update(['name' => $request->name]);

        if ($request->has('permissions')) {
            $role->syncPermissions($request->permissions);
        } else {
            $role->syncPermissions([]);
        }

        return redirect()->route('roles.index')->with('success', 'Role berhasil diupdate');
    }

    public function destroy($id)
    {
        $this->checkPermission('Role Delete');

        $role = Role::findOrFail($id);

        $defaultRoles = ['Superadmin', 'Administrator', 'Trainer', 'Employee', 'User'];

        if (in_array($role->name, $defaultRoles)) {
            return redirect()->route('roles.index')->with('error', 'Role default tidak dapat dihapus');
        }

        $role->delete();
        return redirect()->route('roles.index')->with('success', 'Role berhasil dihapus');
    }

    public function updatePermissions(Request $request, $id)
    {
        $this->checkPermission('Role Edit');

        $role = Role::findOrFail($id);
        $permissions = $request->permissions ?? [];

        $role->syncPermissions($permissions);

        return redirect()->route('roles.index')
            ->with('success', 'Permission untuk role ' . $role->name . ' berhasil diupdate');
    }
}
