<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeacherEducation extends Model
{
    /** @use HasFactory<\Database\Factories\TeacherEducationFactory> */
    use HasFactory;

    protected $fillable = [
        'teacher_id',
        'title',
        'university',
        'graduation_year',
        'is_completed',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_completed' => 'boolean',
            'is_active' => 'boolean',
            'graduation_year' => 'integer',
        ];
    }

    /**
     * Get the teacher that has this education.
     */
    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }
}
