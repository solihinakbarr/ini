<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\QuestionBankUser;
use App\Models\CourseAssignmentUser;
use App\Models\QuestionBank;
use App\Models\MultipleChoiceQuestion;
use App\Models\EssayQuestion;
use App\Models\QuestionAnswer;
use Illuminate\Support\Facades\DB;
use App\Traits\PermissionTrait;

class QuestionAccessController extends Controller
{
    use PermissionTrait;

    /**
     * Filter data berdasarkan role user
     */
    private function filterByRole($query)
    {
        $user = auth()->user();

        // Superadmin & Administrator lihat semua
        if ($user->hasRole(['Superadmin', 'Administrator'])) {
            return $query;
        }

        // Trainer lihat hanya user yang terhubung dengan training miliknya
        if ($user->hasRole('Trainer')) {
            return $query->whereHas('courseAssignmentUser', function ($q) use ($user) {
                $q->whereHas('training', function ($t) use ($user) {
                    $t->where('user_id', $user->id);
                });
            });
        }

        // Employee lihat hanya dirinya sendiri
        if ($user->hasRole('Employee')) {
            return $query->where('user_id', $user->id);
        }

        return $query->whereRaw('1 = 0');
    }

    public function index()
    {
        $this->checkPermission('Ujian Index');

        $user = auth()->user();

        // Ambil data berdasarkan role
        $data = QuestionBankUser::with([
            'user',
            'user.employee',
            'user.employee.position',
            'questionBank',
            'courseAssignmentUser.program',
            'courseAssignmentUser.training',
            'courseAssignmentUser.material'
        ]);

        // Apply filter berdasarkan role
        $data = $this->filterByRole($data)->latest()->get();

        // Hitung statistik
        $totalAssigned = $data->count();
        $totalNotStarted = $data->where('status', 'not_started')->count();
        $totalInProgress = $data->where('status', 'in_progress')->count();
        $totalCompleted = $data->where('status', 'completed')->count();

        return view('question_access.index', compact('data', 'totalAssigned', 'totalNotStarted', 'totalInProgress', 'totalCompleted'));
    }

    public function create()
    {
        $this->checkPermission('Ujian Create');

        $user = auth()->user();

        // Ambil user assignment berdasarkan role
        $data = CourseAssignmentUser::with([
            'user',
            'user.employee',
            'program',
            'training',
            'material',
            'questionBankUsers'
        ]);

        // Filter berdasarkan role
        if ($user->hasRole(['Superadmin', 'Administrator'])) {
            // Admin lihat semua
            $data = $data->latest()->get();
        } elseif ($user->hasRole('Trainer')) {
            // Trainer lihat hanya user yang terhubung dengan training miliknya
            $data = $data->whereHas('training', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            })->latest()->get();
        } elseif ($user->hasRole('Employee')) {
            // Employee lihat hanya dirinya sendiri
            $data = $data->where('user_id', $user->id)->latest()->get();
        } else {
            $data = collect();
        }

        return view('question_access.create', compact('data'));
    }

    public function assign($id)
    {
        $this->checkPermission('Ujian Create');

        $user = auth()->user();

        $assignmentUser = CourseAssignmentUser::with('material')->findOrFail($id);

        // Validasi akses berdasarkan role
        if ($user->hasRole('Trainer')) {
            $hasAccess = CourseAssignmentUser::where('id', $id)
                ->whereHas('training', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                })->exists();

            if (!$hasAccess) {
                abort(403, 'Tidak memiliki akses ke assignment ini.');
            }
        } elseif ($user->hasRole('Employee')) {
            if ($assignmentUser->user_id != $user->id) {
                abort(403, 'Tidak memiliki akses.');
            }
        }

        // ambil bank soal berdasarkan material - PERBAIKAN: status adalah boolean
        $questionBanks = QuestionBank::where('material_id', $assignmentUser->material_id)
            ->where('status', true)  // true untuk published/aktif, false untuk tidak aktif
            ->whereHas('material.training', function ($q) use ($user) {
                if ($user->hasRole('Trainer')) {
                    $q->where('user_id', $user->id);
                }
            })
            ->get();

        return view('question_access.assign', compact('assignmentUser', 'questionBanks'));
    }

    public function detail($id)
    {
        $this->checkPermission('Ujian Index');

        $user = auth()->user();

        $data = QuestionBankUser::with([
            'user',
            'user.employee',
            'user.employee.position',
            'questionBank',
            'courseAssignmentUser.program',
            'courseAssignmentUser.training',
            'courseAssignmentUser.material'
        ]);

        $data = $this->filterByRole($data)->findOrFail($id);

        return view('question_access.detail', compact('data'));
    }

    public function store(Request $request, $id)
    {
        $this->checkPermission('Ujian Create');

        $request->validate([
            'question_bank_id' => 'required|exists:question_banks,id'
        ]);

        $user = auth()->user();
        $assignmentUser = CourseAssignmentUser::findOrFail($id);

        // Validasi akses
        if ($user->hasRole('Trainer')) {
            $hasAccess = CourseAssignmentUser::where('id', $id)
                ->whereHas('training', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                })->exists();

            if (!$hasAccess) {
                return back()->with('error', 'Tidak memiliki akses.');
            }
        } elseif ($user->hasRole('Employee')) {
            if ($assignmentUser->user_id != $user->id) {
                return back()->with('error', 'Tidak memiliki akses.');
            }
        }

        // CEK JANGAN DUPLICATE
        $exists = QuestionBankUser::where('user_id', $assignmentUser->user_id)
            ->where('question_bank_id', $request->question_bank_id)
            ->where('course_assignment_id', $assignmentUser->course_assignment_id)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Soal ini sudah di-assign ke user');
        }

        // CREATE BARU
        QuestionBankUser::create([
            'question_bank_id' => $request->question_bank_id,
            'user_id' => $assignmentUser->user_id,
            'course_assignment_id' => $assignmentUser->course_assignment_id,
            'status' => 'not_started'
        ]);

        return redirect()->route('question-access.index')
            ->with('success', 'Soal berhasil di-assign');
    }

    public function start($id)
    {
        $this->checkPermission('Kerjakan Ujian');

        $data = QuestionBankUser::with('questionBank')->findOrFail($id);

        // VALIDASI USER - hanya pemilik yang bisa mengerjakan
        if ($data->user_id !== auth()->id()) {
            abort(403, 'Tidak diizinkan');
        }

        // CEK SUDAH SELESAI
        if ($data->status === 'completed') {
            return redirect()->route('question-access.index')
                ->with('error', 'Ujian sudah selesai');
        }

        // UPDATE STATUS
        if ($data->status === 'not_started') {
            $data->update([
                'status' => 'in_progress',
                'started_at' => now()
            ]);
        }

        // Ambil soal berdasarkan tipe
        if ($data->questionBank->category == 'multiple_choice') {
            $questions = MultipleChoiceQuestion::where('question_bank_id', $data->question_bank_id)
                ->inRandomOrder()
                ->get();
        } else {
            $questions = EssayQuestion::where('question_bank_id', $data->question_bank_id)->get();
        }

        return view('question_access.start', compact('data', 'questions'));
    }

    public function submit(Request $request, $id)
    {
        $this->checkPermission('Kerjakan Ujian');

        $data = QuestionBankUser::with('questionBank')->findOrFail($id);

        // VALIDASI USER - hanya pemilik yang bisa submit
        if ($data->user_id !== auth()->id()) {
            abort(403);
        }

        $answers = $request->answers ?? [];

        // ANTI DUPLICATE
        QuestionAnswer::where('question_bank_user_id', $data->id)->delete();

        $score = 0;
        $total = 0;

        if ($data->questionBank->category == 'multiple_choice') {
            $questions = MultipleChoiceQuestion::where('question_bank_id', $data->question_bank_id)->get();

            foreach ($questions as $q) {
                $total++;
                $userAnswer = $answers[$q->id] ?? null;
                $isCorrect = $userAnswer == $q->correct_answer;

                if ($isCorrect) {
                    $score++;
                }

                QuestionAnswer::create([
                    'question_bank_user_id' => $data->id,
                    'multiple_question_id' => $q->id,
                    'answer' => $userAnswer,
                    'is_correct' => $isCorrect
                ]);
            }

            $finalScore = $total ? ($score / $total) * 100 : 0;

            $data->update([
                'status' => 'completed',
                'finished_at' => now(),
                'score' => $finalScore,
                'is_passed' => $finalScore >= 70
            ]);
        } else {
            // ESSAYS
            $questions = EssayQuestion::where('question_bank_id', $data->question_bank_id)->get();

            foreach ($questions as $q) {
                QuestionAnswer::create([
                    'question_bank_user_id' => $data->id,
                    'essay_question_id' => $q->id,
                    'answer' => $answers[$q->id] ?? null
                ]);
            }

            // Essays belum selesai, masih menunggu penilaian
            $data->update([
                'status' => 'completed',
                'finished_at' => now(),
                'score' => null,
                'is_passed' => false
            ]);
        }

        return redirect()->route('question-access.index')
            ->with('success', 'Ujian selesai');
    }

    /**
     * Tampilkan halaman untuk menilai essays
     */
    public function grade($id)
    {
        $this->checkPermission('Nilai Ujian');

        $user = auth()->user();

        $data = QuestionBankUser::with([
            'user',
            'user.employee',
            'user.employee.position',
            'questionBank',
            'answers' => function ($q) {
                $q->with('essayQuestion');
            },
            'courseAssignmentUser.material'
        ])->findOrFail($id);

        // Validasi akses untuk menilai
        if ($user->hasRole('Trainer')) {
            // Trainer hanya bisa menilai user yang terhubung dengan training miliknya
            $hasAccess = QuestionBankUser::where('id', $id)
                ->whereHas('courseAssignmentUser.training', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                })->exists();

            if (!$hasAccess) {
                abort(403, 'Tidak memiliki akses untuk menilai.');
            }
        } elseif (!$user->hasRole(['Superadmin', 'Administrator'])) {
            abort(403, 'Tidak memiliki akses untuk menilai.');
        }

        // Validasi hanya essays yang bisa dinilai
        if ($data->questionBank->category != 'essays') {
            return redirect()->route('question-access.index')
                ->with('error', 'Hanya bank soal essays yang bisa dinilai manual.');
        }

        // Ambil jawaban essays
        $answers = $data->answers()
            ->with('essayQuestion')
            ->whereNotNull('answer')
            ->get();

        // Jika tidak ada jawaban
        if ($answers->isEmpty()) {
            return redirect()->route('question-access.index')
                ->with('error', 'Belum ada jawaban essays untuk dinilai.');
        }

        return view('question_access.grade', compact('data', 'answers'));
    }

    /**
     * Simpan penilaian essays
     */
    public function submitGrade(Request $request, $id)
    {
        $this->checkPermission('Nilai Ujian');

        $user = auth()->user();

        // Validasi akses untuk menilai
        if ($user->hasRole('Trainer')) {
            $hasAccess = QuestionBankUser::where('id', $id)
                ->whereHas('courseAssignmentUser.training', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                })->exists();

            if (!$hasAccess) {
                abort(403, 'Tidak memiliki akses untuk menilai.');
            }
        } elseif (!$user->hasRole(['Superadmin', 'Administrator'])) {
            abort(403, 'Tidak memiliki akses untuk menilai.');
        }

        $request->validate([
            'scores' => 'required|array',
            'scores.*' => 'nullable|numeric|min:0',
            'feedbacks' => 'nullable|array',
            'feedbacks.*' => 'nullable|string',
        ]);

        $data = QuestionBankUser::findOrFail($id);

        $totalEssayScore = 0;
        $totalMaxScore = 0;
        $gradedCount = 0;

        foreach ($request->scores as $answerId => $score) {
            if ($score !== null && $score !== '') {
                $answer = QuestionAnswer::findOrFail($answerId);

                $maxScore = $answer->essayQuestion->points ?? 100;
                $totalMaxScore += $maxScore;

                $finalScore = min(floatval($score), $maxScore);
                $totalEssayScore += $finalScore;
                $gradedCount++;

                $answer->update([
                    'essay_score' => $finalScore,
                    'essay_feedback' => $request->feedbacks[$answerId] ?? null,
                    'graded_at' => now(),
                    'graded_by' => auth()->id(),
                ]);
            }
        }

        if ($totalMaxScore > 0 && $gradedCount > 0) {
            $finalScore = ($totalEssayScore / $totalMaxScore) * 100;
            $data->update([
                'score' => $finalScore,
                'is_passed' => $finalScore >= 70,
            ]);
        }

        return redirect()->route('question-access.index')
            ->with('success', 'Penilaian essays berhasil disimpan.');
    }

    /**
     * Lihat jawaban user
     */
    public function viewAnswers($id)
    {
        $this->checkPermission('Lihat Jawaban');

        $user = auth()->user();

        $data = QuestionBankUser::with([
            'user',
            'user.employee',
            'user.employee.position',
            'questionBank',
            'answers' => function ($q) {
                $q->with(['multipleChoiceQuestion', 'essayQuestion', 'grader']);
            },
            'courseAssignmentUser.material'
        ])->findOrFail($id);

        // Validasi akses
        if ($user->hasRole('Trainer')) {
            $hasAccess = QuestionBankUser::where('id', $id)
                ->whereHas('courseAssignmentUser.training', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                })->exists();

            if (!$hasAccess && $data->user_id != $user->id) {
                abort(403, 'Tidak memiliki akses.');
            }
        } elseif ($user->hasRole('Employee')) {
            if ($data->user_id != $user->id) {
                abort(403, 'Tidak memiliki akses.');
            }
        }

        return view('question_access.answers', compact('data'));
    }

    /**
     * Hapus assign soal
     */
    public function destroy($id)
    {
        $this->checkPermission('Ujian Delete');

        $user = auth()->user();

        $data = QuestionBankUser::findOrFail($id);

        // Validasi akses untuk hapus
        if ($user->hasRole('Trainer')) {
            $hasAccess = QuestionBankUser::where('id', $id)
                ->whereHas('courseAssignmentUser.training', function ($q) use ($user) {
                    $q->where('user_id', $user->id);
                })->exists();

            if (!$hasAccess) {
                abort(403, 'Tidak memiliki akses untuk menghapus.');
            }
        } elseif (!$user->hasRole(['Superadmin', 'Administrator'])) {
            abort(403, 'Tidak memiliki akses untuk menghapus.');
        }

        $data->delete();

        return redirect()->route('question-access.index')
            ->with('success', 'Assign soal berhasil dihapus.');
    }
}
