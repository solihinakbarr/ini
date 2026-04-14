<?php

// Model: app/Models/Course.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    use HasFactory;

    protected $table = 'courses';

    protected $fillable = [
        'code',
        'name',
        'level',
        'status',
        'description',
    ];

    protected $casts = [
        'level' => 'string',
        'status' => 'string',
    ];

    public function programs()
    {
        return $this->hasMany(Program::class);
    }

    public function scopeVisibleByUser($query)
    {
        $user = auth()->user();

        // Admin & Superadmin lihat semua
        if ($user->hasRole(['Superadmin', 'Admin'])) {
            return $query;
        }

        // Trainer lihat course yang memiliki training dengan user_id = id trainer
        if ($user->hasRole('Trainer')) {
            return $query->whereHas('programs.trainings', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        }

        // Role lain tidak lihat apa-apa
        return $query->whereRaw('1 = 0');
    }
}
