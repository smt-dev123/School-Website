<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    /** @use HasFactory<\Database\Factories\TeacherFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'teacher_role_id',
        'name',
        'gender',
        'phone',
        'email',
        'dob',
        'position',
        'about',
        'image_id',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'dob' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the user that owns the teacher.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the teacher role.
     */
    public function role()
    {
        return $this->belongsTo(TeacherRole::class, 'teacher_role_id');
    }

    /**
     * Get the teacher education.
     */
    public function education()
    {
        return $this->hasMany(TeacherEducation::class);
    }

    /**
     * Get the teacher experience.
     */
    public function experience()
    {
        return $this->hasMany(TeacherExperience::class);
    }

    /**
     * Get the contents created by the teacher.
     */
    public function contents()
    {
        return $this->hasMany(Content::class);
    }

    /**
     * Get the blogs created by the teacher.
     */
    public function blogs()
    {
        return $this->hasMany(Blog::class);
    }

    /**
     * Get the office hours for this teacher.
     */
    public function officeHours()
    {
        return $this->hasMany(OfficeHour::class);
    }

    /**
     * Get the image associated with this teacher.
     */
    public function image()
    {
        return $this->belongsTo(Image::class);
    }
}
