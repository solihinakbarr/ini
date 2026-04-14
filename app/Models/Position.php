<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Position extends Model
{
    use HasFactory;

    protected $table = 'positions';

    protected $fillable = [
        'code',
        'name',
    ];

    public function courseAssignments()
    {
        return $this->belongsToMany(CourseAssignment::class, 'course_assignment_positions');
    }
}
