<?php

// app/Http/Controllers/EmployeeController.php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Division;
use App\Models\Department;
use App\Models\Section;
use App\Models\Position;
use Illuminate\Http\Request;
use App\Traits\PermissionTrait;

class EmployeeController extends Controller
{
    use PermissionTrait;

    public function index()
    {
        $this->checkPermission('Karyawan Index');

        $employees = Employee::with(['division', 'department', 'section', 'position'])->get();
        return view('employees.index', compact('employees'));
    }

    public function create()
    {
        $this->checkPermission('Karyawan Create');

        $divisions = Division::all();
        $departments = Department::with('division')->get();
        $sections = Section::with('department')->get();
        $positions = Position::all();

        return view('employees.create', compact('divisions', 'departments', 'sections', 'positions'));
    }

    public function show($id)
    {
        $this->checkPermission('Karyawan Index');

        $employee = Employee::with(['division', 'department', 'section', 'position'])->findOrFail($id);
        return view('employees.show', compact('employee'));
    }

    public function store(Request $request)
    {
        $this->checkPermission('Karyawan Create');

        $request->validate([
            'employee_code' => 'required|unique:employees,employee_code',
            'name' => 'required',
            'email' => 'required|email|unique:employees,email',
            'phone' => 'nullable',
            'division_id' => 'required|exists:divisions,id',
            'department_id' => 'required|exists:departments,id',
            'section_id' => 'required|exists:sections,id',
            'position_id' => 'required|exists:positions,id',
            'status' => 'required|in:active,inactive,resigned,terminated',
        ]);

        Employee::create($request->all());
        return redirect()->route('employees.index')->with('success', 'Data karyawan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $this->checkPermission('Karyawan Edit');

        $employee = Employee::findOrFail($id);
        $divisions = Division::all();
        $departments = Department::with('division')->get();
        $sections = Section::with('department')->get();
        $positions = Position::all();

        return view('employees.edit', compact('employee', 'divisions', 'departments', 'sections', 'positions'));
    }

    public function update(Request $request, $id)
    {
        $this->checkPermission('Karyawan Edit');

        $request->validate([
            'employee_code' => 'required|unique:employees,employee_code,' . $id,
            'name' => 'required',
            'email' => 'required|email|unique:employees,email,' . $id,
            'phone' => 'nullable',
            'division_id' => 'required|exists:divisions,id',
            'department_id' => 'required|exists:departments,id',
            'section_id' => 'required|exists:sections,id',
            'position_id' => 'required|exists:positions,id',
            'status' => 'required|in:active,inactive,resigned,terminated',
        ]);

        $employee = Employee::findOrFail($id);
        $employee->update($request->all());
        return redirect()->route('employees.index')->with('success', 'Data karyawan berhasil diupdate');
    }

    public function destroy($id)
    {
        $this->checkPermission('Karyawan Delete');

        $employee = Employee::findOrFail($id);
        $employee->delete();
        return redirect()->route('employees.index')->with('success', 'Data karyawan berhasil dihapus');
    }

    public function getDepartmentsByDivision($division_id)
    {
        $departments = Department::where('division_id', $division_id)->get();
        return response()->json($departments);
    }

    public function getSectionsByDepartment($department_id)
    {
        $sections = Section::where('department_id', $department_id)->get();
        return response()->json($sections);
    }
}
