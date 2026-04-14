<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DivisionController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PermissionController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\QuestionBankQuestionController;
use App\Http\Controllers\CourseAssignmentController;
use App\Http\Controllers\CourseAssignmentPositionController;
use App\Http\Controllers\CourseAssignmentUserController;
use App\Http\Controllers\AjaxController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\QuestionAccessController;
use App\Http\Controllers\AccessController;

Route::prefix('ajax')->group(function () {

    Route::get('/programs/{course}', [AjaxController::class, 'getPrograms']);
    Route::get('/trainings/{program}', [AjaxController::class, 'getTrainings']);
    Route::get('/materials/{training}', [AjaxController::class, 'getMaterials']);
});
Route::get('/', fn() => view('welcome'));
Route::get('/get-trainings/{programId}', [App\Http\Controllers\CourseAssignmentUserController::class, 'getTrainings']);
Route::get('/get-materials/{trainingId}', [App\Http\Controllers\CourseAssignmentUserController::class, 'getMaterials']);
Route::put('/roles/{id}/permissions', [RoleController::class, 'updatePermissions'])->name('roles.permissions.update')->can('Role Edit');
Route::prefix('course-assignments/{assignment}/positions/{position}')->group(function () {
    Route::get('/users', [CourseAssignmentUserController::class, 'index'])->name('course-assignments.positions.users.index');
    Route::post('/users', [CourseAssignmentUserController::class, 'store'])->name('course-assignments.positions.users.store');
    Route::delete('/users/{id}', [CourseAssignmentUserController::class, 'destroy'])->name('course-assignments.positions.users.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware(['auth', 'verified'])
        ->name('dashboard');
    /*
    |--------------------------------------------------------------------------
    | PROFILE
    |--------------------------------------------------------------------------
    */
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    /*
    |--------------------------------------------------------------------------
    | MASTER DATA
    |--------------------------------------------------------------------------
    */
    Route::get('/divisions', [DivisionController::class, 'index'])->name('divisions.index')->can('Akses Nomenklatur Index');
    Route::get('/divisions/create', [DivisionController::class, 'create'])->name('divisions.create')->can('Akses Nomenklatur Create');
    Route::post('/divisions', [DivisionController::class, 'store'])->name('divisions.store')->can('Akses Nomenklatur Create');
    Route::get('/divisions/{division}', [DivisionController::class, 'show'])->name('divisions.show')->can('Akses Nomenklatur Index');
    Route::get('/divisions/{division}/edit', [DivisionController::class, 'edit'])->name('divisions.edit')->can('Akses Nomenklatur Edit');
    Route::put('/divisions/{division}', [DivisionController::class, 'update'])->name('divisions.update')->can('Akses Nomenklatur Edit');
    Route::delete('/divisions/{division}', [DivisionController::class, 'destroy'])->name('divisions.destroy')->can('Akses Nomenklatur Delete');

    // Departments
    Route::get('/departments', [DepartmentController::class, 'index'])->name('departments.index')->can('Akses Nomenklatur Index');
    Route::get('/departments/create', [DepartmentController::class, 'create'])->name('departments.create')->can('Akses Nomenklatur Create');
    Route::post('/departments', [DepartmentController::class, 'store'])->name('departments.store')->can('Akses Nomenklatur Create');
    Route::get('/departments/{department}', [DepartmentController::class, 'show'])->name('departments.show')->can('Akses Nomenklatur Index');
    Route::get('/departments/{department}/edit', [DepartmentController::class, 'edit'])->name('departments.edit')->can('Akses Nomenklatur Edit');
    Route::put('/departments/{department}', [DepartmentController::class, 'update'])->name('departments.update')->can('Akses Nomenklatur Edit');
    Route::delete('/departments/{department}', [DepartmentController::class, 'destroy'])->name('departments.destroy')->can('Akses Nomenklatur Delete');

    // Sections
    Route::get('/sections', [SectionController::class, 'index'])->name('sections.index')->can('Akses Nomenklatur Index');
    Route::get('/sections/create', [SectionController::class, 'create'])->name('sections.create')->can('Akses Nomenklatur Create');
    Route::post('/sections', [SectionController::class, 'store'])->name('sections.store')->can('Akses Nomenklatur Create');
    Route::get('/sections/{section}', [SectionController::class, 'show'])->name('sections.show')->can('Akses Nomenklatur Index');
    Route::get('/sections/{section}/edit', [SectionController::class, 'edit'])->name('sections.edit')->can('Akses Nomenklatur Edit');
    Route::put('/sections/{section}', [SectionController::class, 'update'])->name('sections.update')->can('Akses Nomenklatur Edit');
    Route::delete('/sections/{section}', [SectionController::class, 'destroy'])->name('sections.destroy')->can('Akses Nomenklatur Delete');

    // Positions
    Route::get('/positions', [PositionController::class, 'index'])->name('positions.index')->can('Akses Nomenklatur Index');
    Route::get('/positions/create', [PositionController::class, 'create'])->name('positions.create')->can('Akses Nomenklatur Create');
    Route::post('/positions', [PositionController::class, 'store'])->name('positions.store')->can('Akses Nomenklatur Create');
    Route::get('/positions/{position}', [PositionController::class, 'show'])->name('positions.show')->can('Akses Nomenklatur Index');
    Route::get('/positions/{position}/edit', [PositionController::class, 'edit'])->name('positions.edit')->can('Akses Nomenklatur Edit');
    Route::put('/positions/{position}', [PositionController::class, 'update'])->name('positions.update')->can('Akses Nomenklatur Edit');
    Route::delete('/positions/{position}', [PositionController::class, 'destroy'])->name('positions.destroy')->can('Akses Nomenklatur Delete');

    Route::get('/employees', [EmployeeController::class, 'index'])->name('employees.index')->can('Karyawan Index');
    Route::get('/employees/create', [EmployeeController::class, 'create'])->name('employees.create')->can('Karyawan Create');
    Route::post('/employees', [EmployeeController::class, 'store'])->name('employees.store')->can('Karyawan Create');
    Route::get('/employees/{employee}', [EmployeeController::class, 'show'])->name('employees.show')->can('Karyawan Index');
    Route::get('/employees/{employee}/edit', [EmployeeController::class, 'edit'])->name('employees.edit')->can('Karyawan Edit');
    Route::put('/employees/{employee}', [EmployeeController::class, 'update'])->name('employees.update')->can('Karyawan Edit');
    Route::delete('/employees/{employee}', [EmployeeController::class, 'destroy'])->name('employees.destroy')->can('Karyawan Delete');

    Route::get('/users', [UserController::class, 'index'])->name('users.index')->can('User Index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create')->can('User Create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store')->can('User Create');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show')->can('User Index');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit')->can('User Edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update')->can('User Edit');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy')->can('User Delete');
    Route::post('/users/{user}/reset-password', [UserController::class, 'resetPassword'])->name('users.reset-password')->can('User Edit');

    Route::get('/roles', [RoleController::class, 'index'])->name('roles.index')->can('Role Index');
    Route::get('/roles/create', [RoleController::class, 'create'])->name('roles.create')->can('Role Create');
    Route::post('/roles', [RoleController::class, 'store'])->name('roles.store')->can('Role Create');
    Route::get('/roles/{role}', [RoleController::class, 'show'])->name('roles.show')->can('Role Index');
    Route::get('/roles/{role}/edit', [RoleController::class, 'edit'])->name('roles.edit')->can('Role Edit');
    Route::put('/roles/{role}', [RoleController::class, 'update'])->name('roles.update')->can('Role Edit');
    Route::delete('/roles/{role}', [RoleController::class, 'destroy'])->name('roles.destroy')->can('Role Delete');

    // ==================== PERMISSIONS ====================
    Route::get('/permissions', [PermissionController::class, 'index'])->name('permissions.index')->can('Permission Index');
    Route::get('/permissions/create', [PermissionController::class, 'create'])->name('permissions.create')->can('Permission Create');
    Route::post('/permissions', [PermissionController::class, 'store'])->name('permissions.store')->can('Permission Create');
    Route::get('/permissions/{permission}', [PermissionController::class, 'show'])->name('permissions.show')->can('Permission Index');
    Route::get('/permissions/{permission}/edit', [PermissionController::class, 'edit'])->name('permissions.edit')->can('Permission Edit');
    Route::put('/permissions/{permission}', [PermissionController::class, 'update'])->name('permissions.update')->can('Permission Edit');
    Route::delete('/permissions/{permission}', [PermissionController::class, 'destroy'])->name('permissions.destroy')->can('Permission Delete');


    Route::post('users/{id}/reset-password', [UserController::class, 'resetPassword'])
        ->name('users.reset-password');


    // Courses - menggunakan 'can' bawaan Laravel
    Route::get('/courses', [CourseController::class, 'index'])->name('courses.index')->can('Kelas Index');
    Route::get('/courses/create', [CourseController::class, 'create'])->name('courses.create')->can('Kelas Create');
    Route::post('/courses', [CourseController::class, 'store'])->name('courses.store')->can('Kelas Create');
    Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show')->can('Kelas Index');
    Route::get('/courses/{course}/edit', [CourseController::class, 'edit'])->name('courses.edit')->can('Kelas Edit');
    Route::put('/courses/{course}', [CourseController::class, 'update'])->name('courses.update')->can('Kelas Edit');
    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy')->can('Kelas Delete');

    // Programs
    Route::get('/courses/{course}/programs', [ProgramController::class, 'index'])->name('courses.programs.index')->can('Program Index');
    Route::get('/courses/{course}/programs/create', [ProgramController::class, 'create'])->name('courses.programs.create')->can('Program Create');
    Route::post('/courses/{course}/programs', [ProgramController::class, 'store'])->name('courses.programs.store')->can('Program Create');
    Route::get('/courses/{course}/programs/{program}', [ProgramController::class, 'show'])->name('courses.programs.show')->can('Program Index');
    Route::get('/courses/{course}/programs/{program}/edit', [ProgramController::class, 'edit'])->name('courses.programs.edit')->can('Program Edit');
    Route::put('/courses/{course}/programs/{program}', [ProgramController::class, 'update'])->name('courses.programs.update')->can('Program Edit');
    Route::delete('/courses/{course}/programs/{program}', [ProgramController::class, 'destroy'])->name('courses.programs.destroy')->can('Program Delete');

    // Trainings
    Route::get('/courses/{course}/programs/{program}/trainings', [TrainingController::class, 'index'])->name('courses.programs.trainings.index')->can('Training Index');
    Route::get('/courses/{course}/programs/{program}/trainings/create', [TrainingController::class, 'create'])->name('courses.programs.trainings.create')->can('Training Create');
    Route::post('/courses/{course}/programs/{program}/trainings', [TrainingController::class, 'store'])->name('courses.programs.trainings.store')->can('Training Create');
    Route::get('/courses/{course}/programs/{program}/trainings/{training}', [TrainingController::class, 'show'])->name('courses.programs.trainings.show')->can('Training Index');
    Route::get('/courses/{course}/programs/{program}/trainings/{training}/edit', [TrainingController::class, 'edit'])->name('courses.programs.trainings.edit')->can('Training Edit');
    Route::put('/courses/{course}/programs/{program}/trainings/{training}', [TrainingController::class, 'update'])->name('courses.programs.trainings.update')->can('Training Edit');
    Route::delete('/courses/{course}/programs/{program}/trainings/{training}', [TrainingController::class, 'destroy'])->name('courses.programs.trainings.destroy')->can('Training Delete');

    // Materials
    Route::get('/courses/{course}/programs/{program}/trainings/{training}/materials', [MaterialController::class, 'index'])->name('courses.programs.trainings.materials.index')->can('Material Index');
    Route::get('/courses/{course}/programs/{program}/trainings/{training}/materials/create', [MaterialController::class, 'create'])->name('courses.programs.trainings.materials.create')->can('Material Create');
    Route::post('/courses/{course}/programs/{program}/trainings/{training}/materials', [MaterialController::class, 'store'])->name('courses.programs.trainings.materials.store')->can('Material Create');
    Route::get('/courses/{course}/programs/{program}/trainings/{training}/materials/{material}', [MaterialController::class, 'show'])->name('courses.programs.trainings.materials.show')->can('Material Index');
    Route::get('/courses/{course}/programs/{program}/trainings/{training}/materials/{material}/edit', [MaterialController::class, 'edit'])->name('courses.programs.trainings.materials.edit')->can('Material Edit');
    Route::put('/courses/{course}/programs/{program}/trainings/{training}/materials/{material}', [MaterialController::class, 'update'])->name('courses.programs.trainings.materials.update')->can('Material Edit');
    Route::delete('/courses/{course}/programs/{program}/trainings/{training}/materials/{material}', [MaterialController::class, 'destroy'])->name('courses.programs.trainings.materials.destroy')->can('Material Delete');


    Route::get('/question-banks', [QuestionController::class, 'index'])->name('question-banks.index')->can('Bank Soal Index');
    Route::get('/question-banks/create', [QuestionController::class, 'create'])->name('question-banks.create')->can('Bank Soal Create');
    Route::post('/question-banks', [QuestionController::class, 'store'])->name('question-banks.store')->can('Bank Soal Create');
    Route::get('/question-banks/{id}', [QuestionController::class, 'show'])->name('question-banks.show')->can('Bank Soal Index');
    Route::get('/question-banks/{id}/edit', [QuestionController::class, 'edit'])->name('question-banks.edit')->can('Bank Soal Edit');
    Route::put('/question-banks/{id}', [QuestionController::class, 'update'])->name('question-banks.update')->can('Bank Soal Edit');
    Route::delete('/question-banks/{id}', [QuestionController::class, 'destroy'])->name('question-banks.destroy')->can('Bank Soal Delete');
    Route::prefix('question-banks/{questionBank}')->group(function () {
        Route::get('/questions', [QuestionBankQuestionController::class, 'index'])
            ->name('questions.index')
            ->can('Kelola Soal Index');
        Route::get('/questions/create', [QuestionBankQuestionController::class, 'create'])
            ->name('questions.create')
            ->can('Kelola Soal Create');
        Route::post('/questions', [QuestionBankQuestionController::class, 'store'])
            ->name('questions.store')
            ->can('Kelola Soal Create');
        Route::get('/questions/edit', [QuestionBankQuestionController::class, 'edit'])
            ->name('questions.edit')
            ->can('Kelola Soal Edit');
        Route::put('/questions', [QuestionBankQuestionController::class, 'update'])
            ->name('questions.update')
            ->can('Kelola Soal Edit');
        Route::delete('/questions/{question}', [QuestionBankQuestionController::class, 'destroy'])
            ->name('questions.destroy')
            ->can('Kelola Soal Delete');
    });

    // Custom view material
    Route::get(
        '/courses/{course}/programs/{program}/trainings/{training}/materials/{material}/view',
        [MaterialController::class, 'view']
    )->name('courses.programs.trainings.materials.view')->can('Material View');

    /*
    |--------------------------------------------------------------------------
    | QUESTION BANK
    |--------------------------------------------------------------------------
    */
    Route::get('/get-programs/{course}', [QuestionController::class, 'getPrograms']);
    Route::get('/get-trainings/{program}', [QuestionController::class, 'getTrainings']);
    Route::get('/get-materials/{training}', [QuestionController::class, 'getMaterials']);


    /*
    |--------------------------------------------------------------------------
    | Kelola Peserta USERS (❗ DIPISAH - ANTI CONFLICT)
    |--------------------------------------------------------------------------
    */
    // Index - Lihat daftar assignment
    Route::get('/course-assignments', [CourseAssignmentController::class, 'index'])
        ->name('course-assignments.index')
        ->can('Kelola Peserta Index');

    // Create - Form tambah assignment
    Route::get('/course-assignments/create', [CourseAssignmentController::class, 'create'])
        ->name('course-assignments.create')
        ->can('Kelola Peserta Create');

    // Store - Simpan assignment
    Route::post('/course-assignments', [CourseAssignmentController::class, 'store'])
        ->name('course-assignments.store')
        ->can('Kelola Peserta Create');

    // Show - Detail assignment
    Route::get('/course-assignments/{assignment}', [CourseAssignmentController::class, 'show'])
        ->name('course-assignments.show')
        ->can('Kelola Peserta Index');

    // Edit - Form edit assignment
    Route::get('/course-assignments/{assignment}/edit', [CourseAssignmentController::class, 'edit'])
        ->name('course-assignments.edit')
        ->can('Kelola Peserta Edit');

    // Update - Update assignment
    Route::put('/course-assignments/{assignment}', [CourseAssignmentController::class, 'update'])
        ->name('course-assignments.update')
        ->can('Kelola Peserta Edit');

    // Destroy - Hapus assignment
    Route::delete('/course-assignments/{assignment}', [CourseAssignmentController::class, 'destroy'])
        ->name('course-assignments.destroy')
        ->can('Kelola Peserta Delete');

    /*
    |--------------------------------------------------------------------------
    | KELOLA PESERTA - POSITIONS
    |--------------------------------------------------------------------------
    */
    Route::prefix('course-assignments/{assignment}')
        ->whereNumber('assignment')
        ->group(function () {

            // Tambah position ke assignment
            Route::post('/positions', [CourseAssignmentPositionController::class, 'store'])
                ->name('course-assignments.positions.store')
                ->can('Kelola Peserta Edit');

            // Hapus position dari assignment
            Route::delete('/positions/{position}', [CourseAssignmentPositionController::class, 'destroy'])
                ->name('course-assignments.positions.destroy')
                ->can('Kelola Peserta Edit');
        });

    /*
    |--------------------------------------------------------------------------
    | KELOLA PESERTA - USERS (ASSIGN USER KE POSITION)
    |--------------------------------------------------------------------------
    */
    Route::prefix('course-assignment-users')
        ->whereNumber('assignment')
        ->group(function () {

            // Lihat daftar user yang sudah diassign
            Route::get('/{assignment}', [CourseAssignmentUserController::class, 'index'])
                ->name('course-assignment-users.index')
                ->can('Kelola Peserta Index');

            // Assign user ke position
            Route::post('/{assignment}', [CourseAssignmentUserController::class, 'store'])
                ->name('course-assignment-users.store')
                ->can('Kelola Peserta Create');

            // Hapus assign user
            Route::delete('/{id}', [CourseAssignmentUserController::class, 'destroy'])
                ->whereNumber('id')
                ->name('course-assignment-users.destroy')
                ->can('Kelola Peserta Delete');
        });



    // Kelola Akses
    Route::get('/access', [AccessController::class, 'index'])->name('access.index')->can('Role Edit');
    Route::post('/access/update', [AccessController::class, 'update'])->name('access.update')->can('Role Edit');

    Route::middleware(['auth'])->group(function () {

        Route::get('/question-access', [QuestionAccessController::class, 'index'])
            ->name('question-access.index');
        Route::get('/question-access/create', [QuestionAccessController::class, 'create'])
            ->name('question-access.create');
        Route::get('/assign/{id}', [QuestionAccessController::class, 'assign'])
            ->name('question-access.assign');
        Route::post('/assign/{id}', [QuestionAccessController::class, 'store'])
            ->name('question-access.store');
        Route::get('/detail/{id}', [QuestionAccessController::class, 'detail'])
            ->name('question-access.detail');
        Route::get('/question-access/{id}/start', [QuestionAccessController::class, 'start'])
            ->name('question-access.start');
        Route::post('/question-access/{id}/submit', [QuestionAccessController::class, 'submit'])
            ->name('question-access.submit');
    });
    /*
    |--------------------------------------------------------------------------
    | AJAX EMPLOYEE
    |--------------------------------------------------------------------------
    */
    Route::get('get-departments/{division_id}', [EmployeeController::class, 'getDepartmentsByDivision']);
    Route::get('get-sections/{department_id}', [EmployeeController::class, 'getSectionsByDepartment']);
    Route::get('get-employee/{id}', [UserController::class, 'getEmployee']);
    Route::get('/ajax/trainings/{program}', [TrainingController::class, 'getByProgram']);
    Route::get('/ajax/materials/{training}', [MaterialController::class, 'getByTraining']);

    Route::prefix('question-access')->group(function () {
        Route::get('/', [QuestionAccessController::class, 'index'])->name('question-access.index');
        Route::get('/create', [QuestionAccessController::class, 'create'])->name('question-access.create');
        Route::get('/assign/{id}', [QuestionAccessController::class, 'assign'])->name('question-access.assign');
        Route::post('/assign/{id}', [QuestionAccessController::class, 'store'])->name('question-access.store');
        Route::get('/detail/{id}', [QuestionAccessController::class, 'detail'])->name('question-access.detail');
        Route::get('/start/{id}', [QuestionAccessController::class, 'start'])->name('question-access.start');
        Route::post('/submit/{id}', [QuestionAccessController::class, 'submit'])->name('question-access.submit');

        // Routes untuk grading essay
        Route::get('/grade/{id}', [QuestionAccessController::class, 'grade'])->name('question-access.grade');
        Route::post('/grade/{id}', [QuestionAccessController::class, 'submitGrade'])->name('question-access.submit-grade');
        Route::get('/answers/{id}', [QuestionAccessController::class, 'viewAnswers'])->name('question-access.answers');
    });
});

require __DIR__ . '/auth.php';
