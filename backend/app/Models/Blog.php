<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Blog extends Model
{
    use HasFactory;

    protected $fillable = [
        'teacher_id',
        'blog_tag_id',
        'title',
        'content',
        'image_id',
        'slug',
        'is_pin',
        'is_active',
    ];

    public function getRouteKeyName()
    {
        return 'slug';
    }

    protected function casts(): array
    {
        return [
            'is_pin' => 'boolean',
            'is_active' => 'boolean',
            'created_at' => 'datetime:Y-m-d',
            'updated_at' => 'datetime:Y-m-d',
        ];
    }

    /**
     * Get the teacher that created the blog.
     */
    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    /**
     * Get the image associated with this blog.
     */
    public function image()
    {
        return $this->belongsTo(Image::class);
    }

    public function tag()
    {
        return $this->belongsToMany(Tag::class, 'blog_tags');
    }
}
