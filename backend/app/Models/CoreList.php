<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CoreList extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get all subjects for this core list.
     */
    public function subjects()
    {
        return $this->hasMany(CoreSubject::class);
    }

    /**
     * Get all additional subjects for this core list.
     */
    public function additionalSubjects()
    {
        return $this->hasMany(AdditionalSubject::class);
    }
}
