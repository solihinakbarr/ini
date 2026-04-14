<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourseAssignment extends Model
{
    protected $fillable = [
        'name',
        'course_id',
        'start_date',
        'end_date',
        'status',
    ];

    // RELATION
    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function positions()
    {
        return $this->belongsToMany(Position::class, 'course_assignment_positions');
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'course_assignment_users');
    }
}
