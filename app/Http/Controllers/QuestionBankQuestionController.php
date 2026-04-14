<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\QuestionBank;
use App\Models\MultipleChoiceQuestion;
use App\Models\EssayQuestion;
use App\Traits\PermissionTrait;

class QuestionBankQuestionController extends Controller
{
    use PermissionTrait;

    public function index(QuestionBank $questionBank)
    {
        $this->checkPermission('Kelola Soal Index');

        $questions = $questionBank->category == 'multiple_choice'
            ? $questionBank->multipleQuestions
            : $questionBank->essayQuestions;

        return view('questions.index', compact('questionBank', 'questions'));
    }

    public function create(QuestionBank $questionBank)
    {
        $this->checkPermission('Kelola Soal Create');

        return view('questions.create', compact('questionBank'));
    }

    public function store(Request $request, QuestionBank $questionBank)
    {
        $this->checkPermission('Kelola Soal Create');

        $request->validate([
            'questions' => 'required|array',
            'questions.*.question' => 'required',
        ]);

        foreach ($request->questions as $q) {

            if ($questionBank->category === 'multiple_choice') {

                MultipleChoiceQuestion::create([
                    'question_bank_id' => $questionBank->id,
                    'question' => $q['question'],
                    'option_a' => $q['option_a'] ?? null,
                    'option_b' => $q['option_b'] ?? null,
                    'option_c' => $q['option_c'] ?? null,
                    'option_d' => $q['option_d'] ?? null,
                    'option_e' => $q['option_e'] ?? null,
                    'correct_answer' => $q['correct_answer'] ?? null,
                ]);
            } else {

                EssayQuestion::create([
                    'question_bank_id' => $questionBank->id,
                    'question' => $q['question'],
                    'answer_key' => $q['answer_key'] ?? null,
                ]);
            }
        }

        return redirect()
            ->route('question-banks.show', $questionBank->id)
            ->with('success', 'Soal berhasil disimpan');
    }

    public function edit(QuestionBank $questionBank)
    {
        $this->checkPermission('Kelola Soal Edit');

        $questions = $questionBank->category == 'multiple_choice'
            ? $questionBank->multipleQuestions
            : $questionBank->essayQuestions;

        return view('questions.edit', compact('questionBank', 'questions'));
    }

    public function update(Request $request, QuestionBank $questionBank)
    {
        $this->checkPermission('Kelola Soal Edit');

        foreach ($request->questions as $q) {

            if ($questionBank->category === 'multiple_choice') {

                MultipleChoiceQuestion::updateOrCreate(
                    ['id' => $q['id'] ?? null],
                    [
                        'question_bank_id' => $questionBank->id,
                        'question' => $q['question'],
                        'option_a' => $q['option_a'] ?? null,
                        'option_b' => $q['option_b'] ?? null,
                        'option_c' => $q['option_c'] ?? null,
                        'option_d' => $q['option_d'] ?? null,
                        'option_e' => $q['option_e'] ?? null,
                        'correct_answer' => $q['correct_answer'] ?? null,
                    ]
                );
            } else {

                EssayQuestion::updateOrCreate(
                    ['id' => $q['id'] ?? null],
                    [
                        'question_bank_id' => $questionBank->id,
                        'question' => $q['question'],
                        'answer_key' => $q['answer_key'] ?? null,
                    ]
                );
            }
        }

        return redirect()
            ->route('question-banks.show', $questionBank->id)
            ->with('success', 'Soal berhasil diupdate');
    }

    public function destroy(QuestionBank $questionBank, $question)
    {
        $this->checkPermission('Kelola Soal Delete');

        MultipleChoiceQuestion::where('id', $question)->delete();
        EssayQuestion::where('id', $question)->delete();

        return back()->with('success', 'Soal berhasil dihapus');
    }
}
