<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CourseAssignment;
use App\Models\Position;
use App\Traits\PermissionTrait;

class CourseAssignmentPositionController extends Controller
{
    use PermissionTrait;

    /**
     * Store (assign positions)
     */
    public function store(Request $request, CourseAssignment $assignment)
    {
        $this->checkPermission('Kelola Peserta Edit');

        $request->validate([
            'positions' => 'required|array'
        ]);

        $assignment->positions()->syncWithoutDetaching($request->positions);

        return back()->with('success', 'Position berhasil ditambahkan');
    }

    /**
     * Delete (remove position)
     */
    public function destroy(CourseAssignment $assignment, Position $position)
    {
        $this->checkPermission('Kelola Peserta Edit');

        $assignment->positions()->detach($position->id);

        return back()->with('success', 'Position berhasil dihapus');
    }
}
