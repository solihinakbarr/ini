<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Training extends Model
{
    use HasFactory;

    protected $table = 'trainings';

    protected $fillable = [
        'program_id',
        'user_id',      // Trainer ID
        'code',
        'name',
        'duration',
        'description',
        'status',
    ];

    protected $casts = [
        'duration' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relasi ke Program
    public function program()
    {
        return $this->belongsTo(Program::class);
    }

    // Relasi ke User (Trainer)
    public function trainer()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relasi ke Materials
    public function materials()
    {
        return $this->hasMany(Material::class)->orderBy('order', 'asc');
    }

    // Relasi ke Participants (Users yang mengikuti training)
    public function participants()
    {
        return $this->belongsToMany(User::class, 'training_user')
            ->withPivot('status', 'progress', 'start_date', 'completion_date', 'score', 'certificate_path')
            ->withTimestamps();
    }

    // Accessor untuk status badge
    public function getStatusBadgeAttribute()
    {
        $badges = [
            'active' => '<span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-xs">Active</span>',
            'inactive' => '<span class="bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full text-xs">Inactive</span>',
            'completed' => '<span class="bg-blue-100 text-blue-800 px-2 py-1 rounded-full text-xs">Completed</span>',
            'cancelled' => '<span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-xs">Cancelled</span>',
        ];

        return $badges[$this->status] ?? '<span class="bg-gray-100 text-gray-800 px-2 py-1 rounded-full text-xs">Unknown</span>';
    }

    // Hitung peserta
    public function getParticipantsCountAttribute()
    {
        return $this->participants()->count();
    }

    public function scopeVisibleByUser($query)
    {
        $user = auth()->user();

        if ($user->hasRole(['Superadmin', 'Admin'])) {
            return $query;
        }

        if ($user->hasRole('Trainer')) {
            return $query->where('user_id', $user->id);
        }

        return $query->whereRaw('1 = 0');
    }
}
