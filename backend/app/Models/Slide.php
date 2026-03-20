<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slide extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'index',
        'image_id',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'index' => 'integer',
        ];
    }

    /**
     * Get the image associated with this slide.
     */
    public function image()
    {
        return $this->belongsTo(Image::class);
    }
}
