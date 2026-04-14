<?php

namespace App\Http\Controllers;

use App\Models\Program;
use App\Models\Training;
use App\Models\Material;

class AjaxController extends Controller
{
    public function getPrograms($courseId)
    {
        return Program::where('course_id', $courseId)->get();
    }

    public function getTrainings($programId)
    {
        return Training::where('program_id', $programId)->get();
    }

    public function getMaterials($trainingId)
    {
        return Material::where('training_id', $trainingId)->get();
    }
}
