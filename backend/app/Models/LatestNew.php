<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LatestNew extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'content',
        'image_id',
        'author',
        'slug',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Get the image associated with this news.
     */
    public function image()
    {
        return $this->belongsTo(Image::class);
    }

    /**
     * Get all tags for this news.
     */
    public function tags()
    {
        return $this->belongsToMany(LatestNewTag::class, 'latest_new_latest_new_tag');
    }
}
