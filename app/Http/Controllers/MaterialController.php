<?php

// app/Http/Controllers/MaterialController.php

namespace App\Http\Controllers;

use App\Models\Material;
use App\Models\Training;
use App\Models\Program;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MaterialController extends Controller
{

    public function index($course_id, $program_id, $training_id)
    {
        $course = Course::findOrFail($course_id);
        $program = Program::findOrFail($program_id);
        $training = Training::findOrFail($training_id);
        $materials = Material::where('training_id', $training_id)->orderBy('order', 'asc')->get();

        return view('materials.index', compact('course', 'program', 'training', 'materials'));
    }

    public function create($course_id, $program_id, $training_id)
    {
        $course = Course::findOrFail($course_id);
        $program = Program::findOrFail($program_id);
        $training = Training::findOrFail($training_id);

        return view('materials.create', compact('course', 'program', 'training'));
    }

    public function store(Request $request, $course_id, $program_id, $training_id)
    {
        $request->validate([
            'code' => 'required|unique:materials,code',
            'title' => 'required|string|max:100',
            'description' => 'nullable',
            'type' => 'required|in:video,document,presentation,image,audio,link,quiz',
            'file' => 'nullable|file|max:204800', // max 200MB
            'url' => 'nullable|url',
            'video_id' => 'nullable',
            'video_platform' => 'nullable|in:youtube,vimeo',
            'duration' => 'nullable|integer',
            'order' => 'nullable|integer',
            'status' => 'required|in:active,inactive,draft',
        ]);

        $data = [
            'training_id' => $training_id,
            'code' => $request->code,
            'title' => $request->title,
            'description' => $request->description,
            'type' => $request->type,
            'url' => $request->url,
            'video_id' => $request->video_id,
            'video_platform' => $request->video_platform,
            'duration' => $request->duration,
            'order' => $request->order ?? 0,
            'status' => $request->status,
        ];

        // Upload file jika ada
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $path = $file->store('materials/' . $request->type . 's', 'public');
            $data['file_path'] = $path;
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_size'] = $this->formatFileSize($file->getSize());
            $data['file_extension'] = $file->getClientOriginalExtension();
        }

        Material::create($data);

        return redirect()->route('courses.programs.trainings.show', [
            $course_id,
            $program_id,
            $training_id
        ])->with('success', 'Material berhasil ditambahkan');
    }

    public function show($id)
    {
        $material = Material::with('training.program.course')->findOrFail($id);
        return view('materials.show', compact('material'));
    }

    public function edit($id)
    {
        $material = Material::with('training.program.course')->findOrFail($id);
        return view('materials.edit', compact('material'));
    }

    public function update(Request $request, $id)
    {
        $material = Material::findOrFail($id);

        $request->validate([
            'code' => 'required|unique:materials,code,' . $id,
            'title' => 'required|string|max:100',
            'description' => 'nullable',
            'type' => 'required|in:video,document,presentation,image,audio,link,quiz',
            'file' => 'nullable|file|max:204800',
            'url' => 'nullable|url',
            'video_id' => 'nullable',
            'video_platform' => 'nullable|in:youtube,vimeo',
            'duration' => 'nullable|integer',
            'order' => 'nullable|integer',
            'status' => 'required|in:active,inactive,draft',
        ]);

        $data = [
            'code' => $request->code,
            'title' => $request->title,
            'description' => $request->description,
            'type' => $request->type,
            'url' => $request->url,
            'video_id' => $request->video_id,
            'video_platform' => $request->video_platform,
            'duration' => $request->duration,
            'order' => $request->order ?? 0,
            'status' => $request->status,
        ];

        // Upload file baru jika ada
        if ($request->hasFile('file')) {
            // Hapus file lama
            if ($material->file_path) {
                Storage::disk('public')->delete($material->file_path);
            }

            $file = $request->file('file');
            $path = $file->store('materials/' . $request->type . 's', 'public');
            $data['file_path'] = $path;
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_size'] = $this->formatFileSize($file->getSize());
            $data['file_extension'] = $file->getClientOriginalExtension();
        }

        $material->update($data);

        return redirect()->route('courses.programs.trainings.show', [
            $material->training->program->course_id,
            $material->training->program_id,
            $material->training_id
        ])->with('success', 'Material berhasil diupdate');
    }

    public function destroy($id)
    {
        $material = Material::findOrFail($id);

        // Hapus file jika ada
        if ($material->file_path) {
            Storage::disk('public')->delete($material->file_path);
        }

        $course_id = $material->training->program->course_id;
        $program_id = $material->training->program_id;
        $training_id = $material->training_id;

        $material->delete();

        return redirect()->route('courses.programs.trainings.show', [
            $course_id,
            $program_id,
            $training_id
        ])->with('success', 'Material berhasil dihapus');
    }

    // public function download($id)
    // {
    //     $material = Material::findOrFail($id);

    //     if ($material->file_path && Storage::disk('public')->exists($material->file_path)) {
    //         return Storage::disk('public')->download($material->file_path, $material->file_name);
    //     }

    //     return redirect()->back()->with('error', 'File tidak ditemukan');
    // }

    private function formatFileSize($bytes)
    {
        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 2) . ' MB';
        } elseif ($bytes >= 1024) {
            return round($bytes / 1024, 2) . ' KB';
        }
        return $bytes . ' B';
    }

    public function view($course, $program, $training, $material)
    {
        $course = Course::findOrFail($course);

        $program = Program::where('course_id', $course->id)
            ->findOrFail($program);

        $training = Training::where('program_id', $program->id)
            ->findOrFail($training);

        $material = Material::where('training_id', $training->id)
            ->findOrFail($material);

        return view('materials.view', compact('course', 'program', 'training', 'material'));
    }

    public function getByTraining($trainingId)
    {
        return \App\Models\Material::where('training_id', $trainingId)->get();
    }
}
