<?php

// app/Http/Controllers/UserController.php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Employee;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;
use App\Traits\PermissionTrait;

class UserController extends Controller
{
    use PermissionTrait;

    public function index()
    {
        $this->checkPermission('User Index');

        $users = User::with(['employee', 'roles'])->get();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        $this->checkPermission('User Create');

        $employees = Employee::doesntHave('user')->get();
        $roles = Role::all();
        return view('users.create', compact('employees', 'roles'));
    }

    public function store(Request $request)
    {
        $this->checkPermission('User Create');

        $request->validate([
            'employee_id' => 'required|exists:employees,id|unique:users,employee_id',
            'roles' => 'array'
        ]);

        $employee = Employee::findOrFail($request->employee_id);

        $user = User::create([
            'username' => $employee->employee_code,
            'password' => Hash::make('password123'),
            'employee_id' => $employee->id,
        ]);

        if ($request->has('roles')) {
            $user->syncRoles($request->roles);
        } else {
            $user->syncRoles(['Employee']);
        }

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan. Password default: password123');
    }

    public function edit($id)
    {
        $this->checkPermission('User Edit');

        $user = User::with('roles')->findOrFail($id);
        $employees = Employee::all();
        $roles = Role::all();
        $userRoles = $user->roles->pluck('name')->toArray();

        return view('users.edit', compact('user', 'employees', 'roles', 'userRoles'));
    }

    public function update(Request $request, $id)
    {
        $this->checkPermission('User Edit');

        $request->validate([
            'employee_id' => 'required|exists:employees,id|unique:users,employee_id,' . $id,
            'roles' => 'array'
        ]);

        $employee = Employee::findOrFail($request->employee_id);
        $user = User::findOrFail($id);

        $data = [
            'username' => $employee->employee_code,
            'employee_id' => $employee->id,
        ];

        $user->update($data);

        if ($request->has('roles')) {
            $user->syncRoles($request->roles);
        } else {
            $user->syncRoles([]);
        }

        return redirect()->route('users.index')->with('success', 'User berhasil diupdate');
    }

    public function destroy($id)
    {
        $this->checkPermission('User Delete');

        $user = User::findOrFail($id);

        $defaultUsers = ['admin', 'superadmin'];

        if (in_array($user->username, $defaultUsers)) {
            return redirect()->route('users.index')->with('error', 'User default tidak dapat dihapus');
        }

        $user->delete();
        return redirect()->route('users.index')->with('success', 'User berhasil dihapus');
    }

    public function show($id)
    {
        $this->checkPermission('User Index');

        $user = User::with(['employee', 'roles', 'employee.division', 'employee.department', 'employee.section', 'employee.position'])->findOrFail($id);
        return view('users.show', compact('user'));
    }

    public function resetPassword($id)
    {
        $this->checkPermission('User Edit');

        $user = User::findOrFail($id);
        $user->password = Hash::make('password123');
        $user->save();

        return redirect()->route('users.index')->with('success', 'Password berhasil direset menjadi: password123');
    }

    public function getEmployee($id)
    {
        $employee = Employee::findOrFail($id);
        return response()->json([
            'employee_code' => $employee->employee_code,
        ]);
    }
}
