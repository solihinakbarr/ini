<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    use HasFactory;

    protected $table = 'sections';

    protected $fillable = [
        'department_id',
        'code',
        'name',
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }
}
