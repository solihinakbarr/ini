<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CourseAssignment;
use App\Models\CourseAssignmentUser;
use App\Models\User;
use App\Models\Program;
use App\Models\Training;
use App\Models\Material;
use App\Traits\PermissionTrait;

class CourseAssignmentUserController extends Controller
{
    use PermissionTrait;

    /**
     * INDEX
     * Halaman assign user untuk position tertentu
     */
    public function index(CourseAssignment $assignment, $positionId)
    {
        $this->checkPermission('Kelola Peserta Index');

        // ✅ Ambil position dari assignment
        $position = $assignment->positions()->where('positions.id', $positionId)->firstOrFail();

        // ✅ ambil user yang SUDAH di assign untuk position ini
        $assignedUserIds = CourseAssignmentUser::where('course_assignment_id', $assignment->id)
            ->whereHas('user.employee', function ($q) use ($positionId) {
                $q->where('position_id', $positionId);
            })
            ->pluck('user_id')
            ->toArray();

        // ✅ FILTER USER BERDASARKAN POSITION SPECIFIC
        // Ganti orderBy('name') dengan orderBy('username') atau menggunakan join
        $users = User::with(['employee', 'employee.position'])
            ->whereHas('employee', function ($q) use ($positionId) {
                $q->where('position_id', $positionId);
            })
            ->whereNotIn('id', $assignedUserIds)
            ->orderBy('username')  // ✅ Ganti 'name' dengan 'username'
            ->get();

        // user yang sudah di assign untuk position ini
        $assignedUsers = CourseAssignmentUser::with([
            'user.employee.position',
            'program',
            'training',
            'material'
        ])
            ->where('course_assignment_id', $assignment->id)
            ->whereHas('user.employee', function ($q) use ($positionId) {
                $q->where('position_id', $positionId);
            })
            ->latest()
            ->get();

        // program berdasarkan course
        $programs = Program::where('course_id', $assignment->course_id)
            ->orderBy('name')
            ->get();

        return view('course_assignments.users.index', compact(
            'assignment',
            'position',
            'users',
            'assignedUsers',
            'programs'
        ));
    }

    /**
     * STORE
     * assign multiple users untuk position tertentu
     */
    public function store(Request $request, CourseAssignment $assignment, $positionId)
    {
        $this->checkPermission('Kelola Peserta Create');

        $request->validate([
            'users' => 'required|array',
            'program_id' => 'nullable|exists:programs,id',
            'training_id' => 'nullable|exists:trainings,id',
            'material_id' => 'nullable|exists:materials,id',
        ]);

        $position = $assignment->positions()->where('positions.id', $positionId)->firstOrFail();

        foreach ($request->users as $userId) {
            // Validasi user memiliki position yang sesuai
            $user = User::with('employee')->find($userId);
            if (!$user || !$user->employee || $user->employee->position_id != $positionId) {
                continue;
            }

            // Cek apakah user sudah diassign
            $exists = CourseAssignmentUser::where('course_assignment_id', $assignment->id)
                ->where('user_id', $userId)
                ->exists();

            if (!$exists) {
                CourseAssignmentUser::create([
                    'course_assignment_id' => $assignment->id,
                    'program_id' => $request->program_id,
                    'training_id' => $request->training_id,
                    'material_id' => $request->material_id,
                    'user_id' => $userId,
                ]);
            }
        }

        return redirect()->route('course-assignments.positions.users.index', [$assignment->id, $positionId])
            ->with('success', count($request->users) . ' user berhasil di-assign');
    }

    /**
     * DESTROY
     * hapus assign user
     */
    public function destroy(CourseAssignment $assignment, $positionId, $id)
    {
        $this->checkPermission('Kelola Peserta Delete');

        $assignmentUser = CourseAssignmentUser::findOrFail($id);

        // Validasi user memiliki position yang sesuai
        if (!$assignmentUser->user->employee || $assignmentUser->user->employee->position_id != $positionId) {
            abort(403, 'User tidak memiliki position yang sesuai');
        }

        $assignmentUser->delete();

        return redirect()->route('course-assignments.positions.users.index', [$assignment->id, $positionId])
            ->with('success', 'User berhasil dihapus');
    }

    /**
     * API: Get trainings by program
     */
    public function getTrainings($programId)
    {
        $trainings = Training::where('program_id', $programId)
            ->where('status', 'active')
            ->orderBy('name')
            ->get(['id', 'name', 'code']);

        return response()->json($trainings);
    }

    /**
     * API: Get materials by training
     */
    public function getMaterials($trainingId)
    {
        $materials = Material::where('training_id', $trainingId)
            ->orderBy('title')
            ->get(['id', 'title']);

        return response()->json($materials);
    }
}
