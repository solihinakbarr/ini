<?php

namespace App\Http\Controllers;

use App\Models\Training;
use App\Models\Program;
use App\Models\Course;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Traits\PermissionTrait;

class TrainingController extends Controller
{
    use PermissionTrait;

    public function index($course, $program)
    {
        $course = Course::findOrFail($course);
        $program = Program::where('course_id', $course->id)->findOrFail($program);

        // Gunakan scope visibleByUser untuk filter berdasarkan role
        $trainings = Training::where('program_id', $program->id)
            ->with(['trainer', 'trainer.employee'])
            ->visibleByUser() // Tambahkan scope ini
            ->orderBy('code')
            ->get();

        return view('trainings.index', compact('course', 'program', 'trainings'));
    }

    public function create($course, $program)
    {
        $this->checkPermission('Training Create');

        $course = Course::findOrFail($course);
        $program = Program::where('course_id', $course->id)->findOrFail($program);

        // Ambil user dengan role Trainer
        $trainers = User::role('Trainer')
            ->with('employee')
            ->orderBy('name')
            ->get();

        return view('trainings.create', compact('course', 'program', 'trainers'));
    }

    public function store(Request $request, $course, $program)
    {
        $this->checkPermission('Training Create');

        $course = Course::findOrFail($course);
        $program = Program::where('course_id', $course->id)->findOrFail($program);

        $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:trainings,code'],
            'name' => ['required', 'string', 'max:100'],
            'user_id' => ['nullable', 'exists:users,id'],
            'duration' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:active,inactive,completed,cancelled'],
        ]);

        // Validasi user_id memiliki role Trainer jika diisi
        if ($request->user_id) {
            $trainer = User::find($request->user_id);
            if (!$trainer->hasRole('Trainer')) {
                return back()->withErrors(['user_id' => 'User yang dipilih bukan Trainer.']);
            }
        }

        Training::create([
            'program_id' => $program->id,
            'user_id' => $request->user_id,
            'code' => strtoupper($request->code),
            'name' => ucfirst($request->name),
            'duration' => $request->duration,
            'description' => $request->description,
            'status' => $request->status,
        ]);

        return redirect()->route('courses.programs.show', [
            'course' => $course->id,
            'program' => $program->id
        ])->with('success', 'Training berhasil ditambahkan');
    }

    public function show($course, $program, $training)
    {
        $course = Course::findOrFail($course);
        $program = Program::where('course_id', $course->id)->findOrFail($program);
        $training = Training::where('program_id', $program->id)
            ->with(['trainer', 'trainer.employee', 'materials', 'participants', 'participants.employee'])
            ->visibleByUser() // Tambahkan scope ini
            ->findOrFail($training);

        return view('trainings.show', compact('course', 'program', 'training'));
    }

    public function edit($course, $program, $training)
    {
        $this->checkPermission('Training Edit');

        $course = Course::findOrFail($course);
        $program = Program::where('course_id', $course->id)->findOrFail($program);
        $training = Training::where('program_id', $program->id)
            ->visibleByUser() // Tambahkan scope ini
            ->findOrFail($training);

        $trainers = User::role('Trainer')
            ->with('employee')
            ->orderBy('name')
            ->get();

        return view('trainings.edit', compact('course', 'program', 'training', 'trainers'));
    }

    public function update(Request $request, $course, $program, $training)
    {
        $this->checkPermission('Training Edit');

        $course = Course::findOrFail($course);
        $program = Program::where('course_id', $course->id)->findOrFail($program);
        $training = Training::where('program_id', $program->id)
            ->visibleByUser() // Tambahkan scope ini
            ->findOrFail($training);

        $request->validate([
            'code' => ['required', 'string', 'max:50', Rule::unique('trainings')->ignore($training->id)],
            'name' => ['required', 'string', 'max:100'],
            'user_id' => ['nullable', 'exists:users,id'],
            'duration' => ['required', 'integer', 'min:1'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:active,inactive,completed,cancelled'],
        ]);

        if ($request->user_id) {
            $trainer = User::find($request->user_id);
            if (!$trainer->hasRole('Trainer')) {
                return back()->withErrors(['user_id' => 'User yang dipilih bukan Trainer.']);
            }
        }

        $training->update([
            'code' => strtoupper($request->code),
            'name' => ucfirst($request->name),
            'user_id' => $request->user_id,
            'duration' => $request->duration,
            'description' => $request->description,
            'status' => $request->status,
        ]);

        return redirect()->route('courses.programs.show', [
            'course' => $course->id,
            'program' => $program->id
        ])->with('success', 'Training berhasil diupdate');
    }

    public function destroy($course, $program, $training)
    {
        $this->checkPermission('Training Delete');

        $course = Course::findOrFail($course);
        $program = Program::where('course_id', $course->id)->findOrFail($program);
        $training = Training::where('program_id', $program->id)
            ->visibleByUser() // Tambahkan scope ini
            ->findOrFail($training);

        $training->delete();

        return redirect()->route('courses.programs.show', [
            'course' => $course->id,
            'program' => $program->id
        ])->with('success', 'Training berhasil dihapus');
    }

    // API untuk dropdown
    public function getByProgram($programId)
    {
        $trainings = Training::where('program_id', $programId)
            ->where('status', 'active')
            ->visibleByUser() // Tambahkan scope ini
            ->orderBy('code')
            ->get(['id', 'code', 'name']);

        return response()->json($trainings);
    }
}
