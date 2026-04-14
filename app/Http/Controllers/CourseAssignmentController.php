<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CourseAssignment;
use App\Models\Course;
use App\Models\Position;
use App\Models\Employee;
use App\Models\User;
use App\Traits\PermissionTrait;

class CourseAssignmentController extends Controller
{
    use PermissionTrait;

    /**
     * List
     */
    public function index()
    {
        $this->checkPermission('Kelola Peserta Index');

        $assignments = CourseAssignment::with(['course', 'positions', 'users'])
            ->latest()
            ->paginate(10);

        return view('course_assignments.index', compact('assignments'));
    }

    /**
     * Form create
     */
    public function create()
    {
        $this->checkPermission('Kelola Peserta Create');

        $courses = Course::all();
        $positions = Position::all();
        $employees = Employee::with('user', 'position')->get();

        return view('course_assignments.create', compact('courses', 'positions', 'employees'));
    }

    /**
     * Store
     */
    public function store(Request $request)
    {
        $this->checkPermission('Kelola Peserta Create');

        $request->validate([
            'name' => 'required',
            'course_id' => 'required|exists:courses,id',
            'positions' => 'required|array'
        ]);

        $assignment = CourseAssignment::create([
            'name' => $request->name,
            'course_id' => $request->course_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'status' => true,
        ]);

        // 🔥 assign positions langsung
        $assignment->positions()->sync($request->positions);

        return redirect()
            ->route('course-assignments.index')
            ->with('success', 'Batch + Position berhasil dibuat');
    }

    /**
     * Show
     */
    public function show($id)
    {
        $this->checkPermission('Kelola Peserta Index');

        $assignment = CourseAssignment::with('positions', 'course')->findOrFail($id);
        $positions = \App\Models\Position::all();

        return view('course_assignments.show', compact('assignment', 'positions'));
    }

    /**
     * Edit
     */
    public function edit($id)
    {
        $this->checkPermission('Kelola Peserta Edit');

        $assignment = CourseAssignment::findOrFail($id);
        $courses = Course::all();
        $positions = Position::all();
        $employees = Employee::with('user', 'position')->get();

        return view('course_assignments.edit', compact('assignment', 'courses', 'positions', 'employees'));
    }

    /**
     * Update
     */
    public function update(Request $request, $id)
    {
        $this->checkPermission('Kelola Peserta Edit');

        $assignment = CourseAssignment::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'course_id' => 'required|exists:courses,id',
            'positions' => 'required|array'
        ]);

        $assignment->update([
            'name' => $request->name,
            'course_id' => $request->course_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
        ]);

        // 🔥 sync positions
        $assignment->positions()->sync($request->positions);

        return redirect()
            ->route('course-assignments.index')
            ->with('success', 'Batch berhasil diupdate');
    }

    /**
     * Delete
     */
    public function destroy($id)
    {
        $this->checkPermission('Kelola Peserta Delete');

        $assignment = CourseAssignment::findOrFail($id);
        $assignment->delete();

        return redirect()
            ->route('course-assignments.index')
            ->with('success', 'Assignment berhasil dihapus');
    }
}
