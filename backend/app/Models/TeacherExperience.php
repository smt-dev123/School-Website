<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeacherExperience extends Model
{
    /** @use HasFactory<\Database\Factories\TeacherExperienceFactory> */
    use HasFactory;

    protected $fillable = [
        'teacher_id',
        'title',
        'position',
        'start_date',
        'end_date',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    /**
     * Get the teacher that has this experience.
     */
    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }
}
