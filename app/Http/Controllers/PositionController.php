<?php

namespace App\Http\Controllers;

use App\Models\Position;
use Illuminate\Http\Request;
use App\Traits\PermissionTrait;

class PositionController extends Controller
{
    use PermissionTrait;

    public function index()
    {
        $this->checkPermission('Akses Nomenklatur Index');

        $positions = Position::all();
        return view('positions.index', compact('positions'));
    }

    public function create()
    {
        $this->checkPermission('Akses Nomenklatur Create');

        return view('positions.create');
    }

    public function store(Request $request)
    {
        $this->checkPermission('Akses Nomenklatur Create');

        $request->validate([
            'code' => 'required|unique:positions,code',
            'name' => 'required',
        ]);

        Position::create($request->all());
        return redirect()->route('positions.index')->with('success', 'Data berhasil ditambahkan');
    }

    public function edit($id)
    {
        $this->checkPermission('Akses Nomenklatur Edit');

        $position = Position::findOrFail($id);
        return view('positions.edit', compact('position'));
    }

    public function update(Request $request, $id)
    {
        $this->checkPermission('Akses Nomenklatur Edit');

        $request->validate([
            'code' => 'required|unique:positions,code,' . $id,
            'name' => 'required',
        ]);

        $position = Position::findOrFail($id);
        $position->update($request->all());
        return redirect()->route('positions.index')->with('success', 'Data berhasil diupdate');
    }

    public function destroy($id)
    {
        $this->checkPermission('Akses Nomenklatur Delete');

        $position = Position::findOrFail($id);
        $position->delete();
        return redirect()->route('positions.index')->with('success', 'Data berhasil dihapus');
    }
}
