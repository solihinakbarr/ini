<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseAssignmentUser extends Model
{
    protected $table = 'course_assignment_users';

    protected $fillable = [
        'course_assignment_id',
        'program_id',
        'training_id',
        'material_id',
        'user_id'
    ];

    // RELATION
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    public function training()
    {
        return $this->belongsTo(Training::class);
    }

    public function material()
    {
        return $this->belongsTo(Material::class);
    }

    public function assignment()
    {
        return $this->belongsTo(CourseAssignment::class, 'course_assignment_id');
    }

    public function questionBankUsers()
    {
        // Perbaikan: hasMany dengan composite key (user_id dan course_assignment_id)
        return $this->hasMany(QuestionBankUser::class, 'user_id', 'user_id')
            ->where('course_assignment_id', $this->course_assignment_id);
    }
}
