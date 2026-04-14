<?php

// Model: app/Models/Program.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    use HasFactory;

    protected $table = 'programs';

    protected $fillable = [
        'course_id',
        'name',
        'category',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function trainings()
    {
        return $this->hasMany(Training::class);
    }

    public function scopeVisibleByUser($query)
    {
        $user = auth()->user();

        if ($user->hasRole(['Superadmin', 'Admin'])) {
            return $query;
        }

        if ($user->hasRole('Trainer')) {
            return $query->whereHas('trainings', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        }

        return $query->whereRaw('1 = 0');
    }
}
