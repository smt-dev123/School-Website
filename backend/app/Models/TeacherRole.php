<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeacherRole extends Model
{
    /** @use HasFactory<\Database\Factories\TeacherRoleFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
    ];

    /**
     * Get the teachers with this role.
     */
    public function teachers()
    {
        return $this->hasMany(Teacher::class);
    }
}
