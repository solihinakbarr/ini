<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuestionBank extends Model
{
    protected $table = 'question_banks';

    protected $fillable = [
        'material_id',
        'name',
        'status',
        'category',
    ];

    /**
     * Relasi ke Material
     */
    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    public function multipleQuestions()
    {
        return $this->hasMany(MultipleChoiceQuestion::class);
    }

    public function essayQuestions()
    {
        return $this->hasMany(EssayQuestion::class);
    }
}
