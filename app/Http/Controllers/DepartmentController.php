<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Division;
use Illuminate\Http\Request;
use App\Traits\PermissionTrait;

class DepartmentController extends Controller
{
    use PermissionTrait;

    public function index()
    {
        $this->checkPermission('Akses Nomenklatur Index');

        $departments = Department::with('division')->get();
        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        $this->checkPermission('Akses Nomenklatur Create');

        $divisions = Division::all();
        return view('departments.create', compact('divisions'));
    }

    public function store(Request $request)
    {
        $this->checkPermission('Akses Nomenklatur Create');

        $request->validate([
            'division_id' => 'required|exists:divisions,id',
            'code' => 'required|unique:departments,code',
            'name' => 'required',
        ]);

        Department::create($request->all());
        return redirect()->route('departments.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $this->checkPermission('Akses Nomenklatur Edit');

        $department = Department::findOrFail($id);
        $divisions = Division::all();
        return view('departments.edit', compact('department', 'divisions'));
    }

    public function update(Request $request, $id)
    {
        $this->checkPermission('Akses Nomenklatur Edit');

        $request->validate([
            'division_id' => 'required|exists:divisions,id',
            'code' => 'required|unique:departments,code,' . $id,
            'name' => 'required',
        ]);

        $department = Department::findOrFail($id);
        $department->update($request->all());
        return redirect()->route('departments.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $this->checkPermission('Akses Nomenklatur Delete');

        $department = Department::findOrFail($id);
        $department->delete();
        return redirect()->route('departments.index')->with('success', 'Data berhasil dihapus');
    }
}
