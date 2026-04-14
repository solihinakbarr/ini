<?php

// app/Http/Controllers/PermissionController.php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Permission;
use App\Traits\PermissionTrait;

class PermissionController extends Controller
{
    use PermissionTrait;

    public function index()
    {
        $this->checkPermission('Permission Index');

        $permissions = Permission::all();
        return view('permissions.index', compact('permissions'));
    }

    public function create()
    {
        $this->checkPermission('Permission Create');

        return view('permissions.create');
    }

    public function store(Request $request)
    {
        $this->checkPermission('Permission Create');

        $request->validate([
            'name' => 'required|unique:permissions,name',
        ]);

        Permission::create(['name' => $request->name]);

        return redirect()->route('permissions.index')->with('success', 'Permission berhasil ditambahkan');
    }

    public function edit($id)
    {
        $this->checkPermission('Permission Edit');

        $permission = Permission::findOrFail($id);
        return view('permissions.edit', compact('permission'));
    }

    public function update(Request $request, $id)
    {
        $this->checkPermission('Permission Edit');

        $request->validate([
            'name' => 'required|unique:permissions,name,' . $id,
        ]);

        $permission = Permission::findOrFail($id);
        $permission->update(['name' => $request->name]);

        return redirect()->route('permissions.index')->with('success', 'Permission berhasil diupdate');
    }

    public function destroy($id)
    {
        $this->checkPermission('Permission Delete');

        $permission = Permission::findOrFail($id);

        // Cek apakah permission sedang digunakan oleh role
        if ($permission->roles()->count() > 0) {
            return redirect()->route('permissions.index')->with('error', 'Permission sedang digunakan, tidak dapat dihapus');
        }

        $permission->delete();
        return redirect()->route('permissions.index')->with('success', 'Permission berhasil dihapus');
    }
}
