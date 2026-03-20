<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Curriculum extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'image_id',
        'is_active',
        'core_subject_id',
        'additional_subject_id',
        'grade_level_id',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the image associated with this curriculum.
     */
    public function image()
    {
        return $this->belongsTo(Image::class);
    }
    public function core_subject()
    {
        return $this->belongsTo(CoreSubject::class);
    }
    public function additional_subject()
    {
        return $this->belongsTo(AdditionalSubject::class);
    }
    public function grade_level()
    {
        return $this->belongsTo(GradeLevel::class);
    }
}
