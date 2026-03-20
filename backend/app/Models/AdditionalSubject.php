<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AdditionalSubject extends Model
{
    use HasFactory;

    protected $fillable = [
        'core_list_id',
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
     * Get the core list that owns this subject.
     */
    public function coreList()
    {
        return $this->belongsTo(CoreList::class);
    }
}
