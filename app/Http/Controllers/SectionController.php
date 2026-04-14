<?php

namespace App\Http\Controllers;

use App\Models\Section;
use App\Models\Department;
use Illuminate\Http\Request;
use App\Traits\PermissionTrait;

class SectionController extends Controller
{
    use PermissionTrait;

    public function index()
    {
        $this->checkPermission('Akses Nomenklatur Index');

        $sections = Section::with('department')->get();
        return view('sections.index', compact('sections'));
    }

    public function create()
    {
        $this->checkPermission('Akses Nomenklatur Create');

        $departments = Department::with('division')->get();
        return view('sections.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $this->checkPermission('Akses Nomenklatur Create');

        $request->validate([
            'department_id' => 'required|exists:departments,id',
            'code' => 'required|unique:sections,code',
            'name' => 'required',
        ]);

        Section::create($request->all());
        return redirect()->route('sections.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $this->checkPermission('Akses Nomenklatur Edit');

        $section = Section::findOrFail($id);
        $departments = Department::with('division')->get();
        return view('sections.edit', compact('section', 'departments'));
    }

    public function update(Request $request, $id)
    {
        $this->checkPermission('Akses Nomenklatur Edit');

        $request->validate([
            'department_id' => 'required|exists:departments,id',
            'code' => 'required|unique:sections,code,' . $id,
            'name' => 'required',
        ]);

        $section = Section::findOrFail($id);
        $section->update($request->all());
        return redirect()->route('sections.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $this->checkPermission('Akses Nomenklatur Delete');

        $section = Section::findOrFail($id);
        $section->delete();
        return redirect()->route('sections.index')->with('success', 'Data berhasil dihapus');
    }
}
