<?php

namespace App\Http\Controllers;

use App\Models\Division;
use Illuminate\Http\Request;
use App\Traits\PermissionTrait;

class DivisionController extends Controller
{
    use PermissionTrait;

    public function index()
    {
        $this->checkPermission('Akses Nomenklatur Index');

        $divisions = Division::all();
        return view('divisions.index', compact('divisions'));
    }

    public function create()
    {
        $this->checkPermission('Akses Nomenklatur Create');

        return view('divisions.create');
    }

    public function store(Request $request)
    {
        $this->checkPermission('Akses Nomenklatur Create');

        $request->validate([
            'code' => 'required|unique:divisions,code',
            'name' => 'required',
        ]);

        Division::create($request->all());
        return redirect()->route('divisions.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $this->checkPermission('Akses Nomenklatur Edit');

        $division = Division::findOrFail($id);
        return view('divisions.edit', compact('division'));
    }

    public function update(Request $request, $id)
    {
        $this->checkPermission('Akses Nomenklatur Edit');

        $request->validate([
            'code' => 'required|unique:divisions,code,' . $id,
            'name' => 'required',
        ]);

        $division = Division::findOrFail($id);
        $division->update($request->all());
        return redirect()->route('divisions.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $this->checkPermission('Akses Nomenklatur Delete');

        $division = Division::findOrFail($id);
        $division->delete();
        return redirect()->route('divisions.index')->with('success', 'Data berhasil dihapus');
    }
}
