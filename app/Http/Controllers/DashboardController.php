<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\CourseAssignment;
use App\Models\CourseAssignmentUser;
use App\Models\QuestionBank;
use App\Models\Program;
use App\Models\Training;
use App\Models\Material;
use App\Models\QuestionBankUser;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // =========================
        // SUPERADMIN
        // =========================
        if ($user->hasRole('Superadmin')) {

            // CARD 1: TOTAL USERS BY ROLE
            $totalSuperadmins = User::role('Superadmin')->count();
            $totalAdministrators = User::role('Administrator')->count();
            $totalTrainers = User::role('Trainer')->count();
            $totalEmployees = User::role('Employee')->count();

            // CARD 2: TOTAL COURSE, PROGRAM, TRAINING, MATERIAL
            $totalCourses = CourseAssignment::count();
            $totalPrograms = Program::count();
            $totalTrainings = Training::count();
            $totalMaterials = Material::count();

            // CARD 3: TOTAL ASSIGNMENTS & QUESTION BANKS & ASSIGNED USERS
            $totalAssignments = CourseAssignment::count();
            $totalQuestionBanks = QuestionBank::count();
            $totalAssignedUsers = CourseAssignmentUser::count();

            // CHART 1: User Distribution by Role
            $userRoles = [
                'Superadmin' => $totalSuperadmins,
                'Administrator' => $totalAdministrators,
                'Trainer' => $totalTrainers,
                'Employee' => $totalEmployees
            ];

            // CHART 2: Learning Resources Distribution
            $learningResources = [
                'Courses' => $totalCourses,
                'Programs' => $totalPrograms,
                'Trainings' => $totalTrainings,
                'Materials' => $totalMaterials
            ];

            // CHART 3: Question Bank Categories (dengan default jika kosong)
            $questionBankCategories = QuestionBank::select('category', DB::raw('count(*) as total'))
                ->groupBy('category')
                ->get()
                ->pluck('total', 'category')
                ->toArray();

            // Jika kosong, beri default
            if (empty($questionBankCategories)) {
                $questionBankCategories = ['No Data' => 1];
            }

            // CHART 4: Assignment Progress Status (dengan default jika kosong)
            $assignmentStatus = QuestionBankUser::select('status', DB::raw('count(*) as total'))
                ->groupBy('status')
                ->get()
                ->pluck('total', 'status')
                ->toArray();

            // Mapping status ke label yang lebih baik
            $statusMapping = [
                'not_started' => 'Not Started',
                'in_progress' => 'In Progress',
                'completed' => 'Completed'
            ];

            $formattedAssignmentStatus = [];
            foreach ($assignmentStatus as $key => $value) {
                $label = $statusMapping[$key] ?? $key;
                $formattedAssignmentStatus[$label] = $value;
            }

            if (empty($formattedAssignmentStatus)) {
                $formattedAssignmentStatus = ['No Data' => 1];
            }

            // CHART 5: Monthly User Registrations (last 6 months)
            $monthlyUsers = User::select(
                DB::raw('EXTRACT(MONTH FROM created_at) as month'),
                DB::raw('EXTRACT(YEAR FROM created_at) as year'),
                DB::raw('count(*) as total')
            )
                ->where('created_at', '>=', now()->subMonths(6))
                ->groupBy(DB::raw('EXTRACT(YEAR FROM created_at)'), DB::raw('EXTRACT(MONTH FROM created_at)'))
                ->orderBy(DB::raw('EXTRACT(YEAR FROM created_at)'), 'asc')
                ->orderBy(DB::raw('EXTRACT(MONTH FROM created_at)'), 'asc')
                ->get();

            $monthlyLabels = [];
            $monthlyData = [];

            if ($monthlyUsers->isNotEmpty()) {
                foreach ($monthlyUsers as $data) {
                    $monthlyLabels[] = date('F Y', mktime(0, 0, 0, $data->month, 1, $data->year));
                    $monthlyData[] = $data->total;
                }
            } else {
                // Data default 6 bulan terakhir
                for ($i = 5; $i >= 0; $i--) {
                    $monthlyLabels[] = now()->subMonths($i)->format('F Y');
                    $monthlyData[] = 0;
                }
            }

            // CHART 6: Top 5 Materials (dengan default jika kosong)
            $topMaterials = CourseAssignmentUser::select('material_id', DB::raw('count(*) as total'))
                ->with('material')
                ->groupBy('material_id')
                ->orderBy('total', 'desc')
                ->limit(5)
                ->get();

            $topMaterialsLabels = [];
            $topMaterialsData = [];

            if ($topMaterials->isNotEmpty()) {
                foreach ($topMaterials as $material) {
                    $topMaterialsLabels[] = $material->material->title ?? 'Unknown';
                    $topMaterialsData[] = $material->total;
                }
            } else {
                $topMaterialsLabels = ['No Data'];
                $topMaterialsData = [0];
            }

            // RECENT DATA
            $recentAssignments = CourseAssignment::latest()->take(5)->get();
            $recentUsers = User::with('employee')->latest()->take(5)->get();

            return view('dashboard.superadmin', compact(
                'totalSuperadmins',
                'totalAdministrators',
                'totalTrainers',
                'totalEmployees',
                'totalCourses',
                'totalPrograms',
                'totalTrainings',
                'totalMaterials',
                'totalAssignments',
                'totalQuestionBanks',
                'totalAssignedUsers',
                'userRoles',
                'learningResources',
                'questionBankCategories',
                'formattedAssignmentStatus',
                'monthlyLabels',
                'monthlyData',
                'topMaterialsLabels',
                'topMaterialsData',
                'recentAssignments',
                'recentUsers'
            ));
        }

        // =========================
        // DEFAULT (untuk role lain)
        // =========================
        return view('dashboard.default');
    }
}
