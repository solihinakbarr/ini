<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use App\Traits\PermissionTrait;

class CourseController extends Controller
{
    use PermissionTrait;

    public function index()
    {
        $this->checkPermission('Kelas Index');

        // Hanya tampilkan course yang visible by user
        $courses = Course::with('programs.trainings')
            ->visibleByUser()
            ->get();

        return view('courses.index', compact('courses'));
    }

    public function create()
    {
        $this->checkPermission('Kelas Create');
        return view('courses.create');
    }

    public function store(Request $request)
    {
        $this->checkPermission('Kelas Create');

        $request->validate([
            'code' => 'required|unique:courses,code',
            'name' => 'required',
            'level' => 'required|in:beginner,intermediate,advanced,expert',
            'status' => 'required|in:active,inactive,draft',
            'description' => 'nullable',
        ]);

        Course::create($request->all());
        return redirect()->route('courses.index')->with('success', 'Course berhasil ditambahkan');
    }

    public function edit($id)
    {
        $this->checkPermission('Kelas Edit');

        $course = Course::visibleByUser()->findOrFail($id);
        return view('courses.edit', compact('course'));
    }

    public function update(Request $request, $id)
    {
        $this->checkPermission('Kelas Edit');

        $request->validate([
            'code' => 'required|unique:courses,code,' . $id,
            'name' => 'required',
            'level' => 'required|in:beginner,intermediate,advanced,expert',
            'status' => 'required|in:active,inactive,draft',
            'description' => 'nullable',
        ]);

        $course = Course::visibleByUser()->findOrFail($id);
        $course->update($request->all());
        return redirect()->route('courses.index')->with('success', 'Course berhasil diupdate');
    }

    public function destroy($id)
    {
        $this->checkPermission('Kelas Delete');

        $course = Course::visibleByUser()->findOrFail($id);
        $course->delete();
        return redirect()->route('courses.index')->with('success', 'Course berhasil dihapus');
    }

    public function show($id)
    {
        $course = Course::with(['programs' => function ($q) {
            $q->visibleByUser();
        }, 'programs.trainings' => function ($q) {
            $q->visibleByUser();
        }])
            ->visibleByUser()
            ->findOrFail($id);

        return view('courses.show', compact('course'));
    }
}
