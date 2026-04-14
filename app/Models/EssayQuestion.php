<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EssayQuestion extends Model
{
    protected $fillable = [
        'question_bank_id',
        'question',
        'answer_key',
    ];

    public function questionBank()
    {
        return $this->belongsTo(QuestionBank::class);
    }
}
