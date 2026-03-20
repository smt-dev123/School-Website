<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Content extends Model
{
    /** @use HasFactory<\Database\Factories\ContentFactory> */
    use HasFactory;

    protected $fillable = [
        'teacher_id',
        'content_type_id',
        'title',
        'content',
        'image_id',
        'slug',
        'is_active',
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the teacher that created the content.
     */
    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    /**
     * Get the content type.
     */
    public function type()
    {
        return $this->belongsTo(ContentType::class, 'content_type_id');
    }

    /**
     * Get the image associated with this content.
     */
    public function image()
    {
        return $this->belongsTo(Image::class);
    }
}
