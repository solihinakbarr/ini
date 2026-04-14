<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class QuestionAnswer extends Model
{
    use HasFactory;

    protected $fillable = [
        'question_bank_user_id',
        'multiple_question_id',
        'essay_question_id',
        'answer',
        'is_correct',
        'essay_score',
        'essay_feedback',
        'graded_at',
        'graded_by',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
        'essay_score' => 'integer',
        'graded_at' => 'datetime',
    ];

    public function questionBankUser()
    {
        return $this->belongsTo(QuestionBankUser::class);
    }

    public function multipleChoiceQuestion()
    {
        return $this->belongsTo(MultipleChoiceQuestion::class, 'multiple_question_id');
    }

    public function essayQuestion()
    {
        return $this->belongsTo(EssayQuestion::class, 'essay_question_id');
    }

    public function grader()
    {
        return $this->belongsTo(User::class, 'graded_by');
    }

    // Cek apakah sudah dinilai
    public function getIsGradedAttribute()
    {
        return $this->essay_score !== null;
    }
}
