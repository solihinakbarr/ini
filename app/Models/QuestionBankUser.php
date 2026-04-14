<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionBankUser extends Model
{
    protected $table = 'question_bank_users';

    protected $fillable = [
        'question_bank_id',
        'user_id',
        'course_assignment_id',
        'is_unlocked',
        'status',
        'started_at',
        'finished_at',
        'score',
        'is_passed'
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
        'is_passed' => 'boolean',
        'is_unlocked' => 'boolean',
        'score' => 'float'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function questionBank()
    {
        return $this->belongsTo(QuestionBank::class);
    }

    public function courseAssignmentUser()
    {
        return $this->belongsTo(CourseAssignmentUser::class, 'course_assignment_id');
    }

    public function answers()
    {
        return $this->hasMany(QuestionAnswer::class, 'question_bank_user_id');
    }

    // Hitung ulang nilai essay
    public function recalculateEssayScore()
    {
        $totalEssayScore = $this->answers()
            ->whereNotNull('essay_score')
            ->sum('essay_score');

        // Ambil total maksimal dari semua soal essay
        $totalMaxScore = $this->questionBank->essayQuestions()->sum('points');

        if ($totalMaxScore > 0) {
            $finalScore = ($totalEssayScore / $totalMaxScore) * 100;
            $this->update([
                'score' => $finalScore,
                'is_passed' => $finalScore >= 70,
            ]);
        }

        return $totalEssayScore;
    }

    // Cek apakah semua essay sudah dinilai
    public function isAllEssayGraded()
    {
        $totalEssay = $this->questionBank->essayQuestions()->count();
        $gradedEssay = $this->answers()
            ->whereNotNull('essay_score')
            ->count();

        return $totalEssay > 0 && $totalEssay == $gradedEssay;
    }

    // Dapatkan jumlah essay yang sudah dinilai
    public function getGradedEssayCountAttribute()
    {
        return $this->answers()->whereNotNull('score')->count();
    }

    // Dapatkan total essay
    public function getTotalEssayCountAttribute()
    {
        return $this->questionBank->essayQuestions()->count();
    }
}
