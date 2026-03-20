<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OurCore extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'image_id',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the image associated with this core.
     */
    public function image()
    {
        return $this->belongsTo(Image::class);
    }
}
