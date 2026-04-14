<?php

// Model: app/Models/Material.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    use HasFactory;

    protected $table = 'materials';

    protected $fillable = [
        'training_id',
        'code',
        'title',
        'description',
        'type',
        'file_path',
        'file_name',
        'file_size',
        'file_extension',
        'url',
        'video_id',
        'video_platform',
        'duration',
        'order',
        'status',
        'is_required',
        'is_free',
    ];

    protected $casts = [
        'is_required' => 'boolean',
        'is_free' => 'boolean',
        'duration' => 'integer',
        'order' => 'integer',
    ];

    public function training()
    {
        return $this->belongsTo(Training::class);
    }

    // Accessor untuk mendapatkan full URL file
    public function getFileUrlAttribute()
    {
        if ($this->file_path) {
            return asset('storage/' . $this->file_path);
        }
        return null;
    }

    // Accessor untuk mendapatkan icon berdasarkan tipe
    public function getIconAttribute()
    {
        return match ($this->type) {
            'video' => 'fas fa-video',
            'document' => 'fas fa-file-alt',
            'presentation' => 'fas fa-chalkboard',
            'image' => 'fas fa-image',
            'audio' => 'fas fa-headphones',
            'link' => 'fas fa-link',
            'quiz' => 'fas fa-question-circle',
            default => 'fas fa-file',
        };
    }

    // Accessor untuk mendapatkan badge warna
    public function getBadgeColorAttribute()
    {
        return match ($this->type) {
            'video' => 'danger',
            'document' => 'primary',
            'presentation' => 'warning',
            'image' => 'info',
            'audio' => 'success',
            'link' => 'dark',
            'quiz' => 'secondary',
            default => 'light',
        };
    }

    public function scopeVisibleByUser($query)
    {
        $user = auth()->user();

        if ($user->hasRole(['Superadmin', 'Admin'])) {
            return $query;
        }

        if ($user->hasRole('Trainer')) {
            return $query->whereHas('training', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        }

        return $query->whereRaw('1 = 0');
    }
}
