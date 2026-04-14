<?php

namespace App\Http\Controllers;

use App\Models\QuestionBank;
use App\Models\Program;
use App\Models\Training;
use App\Models\Material;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Traits\PermissionTrait;

class QuestionController extends Controller
{
    use PermissionTrait;

    /**
     * Display list - hanya tampilkan bank soal yang materialnya visible by user
     */
    public function index()
    {
        $this->checkPermission('Bank Soal Index');

        $questionBanks = QuestionBank::with(['material' => function ($q) {
            $q->visibleByUser();
        }, 'material.training'])
            ->whereHas('material', function ($q) {
                $q->visibleByUser();
            })
            ->latest()
            ->paginate(10);

        return view('question_banks.index', compact('questionBanks'));
    }

    /**
     * Show form create - hanya tampilkan course yang visible by user
     */
    public function create()
    {
        $this->checkPermission('Bank Soal Create');

        $courses = Course::visibleByUser()->get();
        return view('question_banks.create', compact('courses'));
    }

    /**
     * Store data - validasi material_id harus visible by user
     */
    public function store(Request $request)
    {
        $this->checkPermission('Bank Soal Create');

        $request->validate([
            'material_id' => 'required|exists:materials,id',
            'name' => 'required|string|max:255',
            'status' => 'required|boolean',
            'category' => 'required|in:multiple_choice,essays',
        ]);

        // Validasi material harus visible by user
        $material = Material::visibleByUser()->find($request->material_id);
        if (!$material) {
            return back()->withErrors(['material_id' => 'Material tidak valid atau tidak memiliki akses.']);
        }

        QuestionBank::create($request->all());

        return redirect()
            ->route('question-banks.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    /**
     * Show detail - hanya tampilkan jika material visible by user
     */
    public function show($id)
    {
        $this->checkPermission('Bank Soal Index');

        $questionBank = QuestionBank::with([
            'material' => function ($q) {
                $q->visibleByUser()->with(['training.program.course']);
            },
            'multipleQuestions',
            'essayQuestions'
        ])
            ->whereHas('material', function ($q) {
                $q->visibleByUser();
            })
            ->findOrFail($id);

        return view('question_banks.show', compact('questionBank'));
    }

    /**
     * Show form edit - hanya tampilkan jika material visible by user
     */
    public function edit($id)
    {
        $this->checkPermission('Bank Soal Edit');

        $questionBank = QuestionBank::with(['material' => function ($q) {
            $q->visibleByUser()->with(['training.program.course']);
        }])
            ->whereHas('material', function ($q) {
                $q->visibleByUser();
            })
            ->findOrFail($id);

        $courses = Course::visibleByUser()->get();

        return view('question_banks.edit', compact('questionBank', 'courses'));
    }

    /**
     * Update data - validasi material_id harus visible by user
     */
    public function update(Request $request, $id)
    {
        $this->checkPermission('Bank Soal Edit');

        $request->validate([
            'material_id' => 'required|exists:materials,id',
            'name' => 'required|string|max:255',
            'status' => 'required|boolean',
            'category' => 'required|in:multiple_choice,essays',
        ]);

        // Validasi material harus visible by user
        $material = Material::visibleByUser()->find($request->material_id);
        if (!$material) {
            return back()->withErrors(['material_id' => 'Material tidak valid atau tidak memiliki akses.']);
        }

        $questionBank = QuestionBank::whereHas('material', function ($q) {
            $q->visibleByUser();
        })
            ->findOrFail($id);

        $questionBank->update($request->all());

        return redirect()
            ->route('question-banks.index')
            ->with('success', 'Data berhasil diupdate');
    }

    /**
     * Delete data - hanya hapus jika material visible by user
     */
    public function destroy($id)
    {
        $this->checkPermission('Bank Soal Delete');

        $questionBank = QuestionBank::whereHas('material', function ($q) {
            $q->visibleByUser();
        })
            ->findOrFail($id);

        $questionBank->delete();

        return redirect()
            ->route('question-banks.index')
            ->with('success', 'Data berhasil dihapus');
    }

    /**
     * API: Get programs by course - hanya program yang visible by user
     */
    public function getPrograms($courseId)
    {
        $programs = Program::where('course_id', $courseId)
            ->whereHas('trainings', function ($q) {
                $q->visibleByUser();
            })
            ->visibleByUser()
            ->orderBy('name')
            ->get(['id', 'name']);

        return response()->json($programs);
    }

    /**
     * API: Get trainings by program - hanya training yang visible by user
     */
    public function getTrainings($programId)
    {
        $trainings = Training::where('program_id', $programId)
            ->visibleByUser()
            ->orderBy('name')
            ->get(['id', 'name', 'code']);

        return response()->json($trainings);
    }

    /**
     * API: Get materials by training - hanya material yang visible by user
     */
    public function getMaterials($trainingId)
    {
        $materials = Material::where('training_id', $trainingId)
            ->visibleByUser()
            ->orderBy('title')
            ->get(['id', 'title']);

        return response()->json($materials);
    }
}
