<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\Course;
use Illuminate\Http\Request;

class ProgramController extends Controller
{
    public function index($course)
    {
        $course = Course::findOrFail($course);

        // lebih clean pakai relasi
        $programs = $course->programs;

        return view('programs.index', compact('course', 'programs'));
    }

    public function create($course)
    {
        $course = Course::findOrFail($course);

        return view('programs.create', compact('course'));
    }

    public function store(Request $request, $course)
    {
        $course = Course::findOrFail($course);

        $request->validate([
            'name' => 'required',
            'category' => 'required',
        ]);

        $program = Program::create([
            'course_id' => $course->id,
            'name' => $request->name,
            'category' => $request->category,
        ]);

        return redirect()->route('courses.show', $course->id)
            ->with('success', 'Program berhasil diupdate');
    }

    public function show($course, $program)
    {
        $course = Course::findOrFail($course);

        $program = Program::with('trainings')
            ->where('course_id', $course->id)
            ->findOrFail($program);

        return view('programs.show', compact('course', 'program'));
    }

    public function edit($course, $program)
    {
        $course = Course::findOrFail($course);

        $program = Program::where('course_id', $course->id)
            ->findOrFail($program);

        return view('programs.edit', compact('course', 'program'));
    }

    public function update(Request $request, $course, $program)
    {
        $course = Course::findOrFail($course);

        $program = Program::where('course_id', $course->id)
            ->findOrFail($program);

        $request->validate([
            'name' => 'required',
            'category' => 'required',
        ]);

        $program->update($request->only('name', 'category'));

        return redirect()->route('courses.show', $course->id)
            ->with('success', 'Program berhasil diupdate');
    }

    public function destroy($course, $program)
    {
        $course = Course::findOrFail($course);

        $program = Program::where('course_id', $course->id)
            ->findOrFail($program);

        $program->delete();

        return redirect()->route('courses.show', $course->id)
            ->with('success', 'Program berhasil dihapus');
    }
}
