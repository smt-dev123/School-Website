<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Image extends Model
{
    /** @use HasFactory<\Database\Factories\ImageFactory> */
    use HasFactory;

    protected $fillable = [
        'image_url',
        'description',
    ];

    /**
     * Get the Teacher that owns this image.
     */
    public function teacher()
    {
        return $this->hasOne(Teacher::class);
    }

    /**
     * Get the Content that owns this image.
     */
    public function content()
    {
        return $this->hasOne(Content::class);
    }

    /**
     * Get the Slide that owns this image.
     */
    public function slide()
    {
        return $this->hasOne(Slide::class);
    }

    /**
     * Get the About that owns this image.
     */
    public function about()
    {
        return $this->hasOne(About::class);
    }

    /**
     * Get the Blog that owns this image.
     */
    public function blog()
    {
        return $this->hasOne(Blog::class);
    }

    /**
     * Get the LatestNew that owns this image.
     */
    public function news()
    {
        return $this->hasOne(LatestNew::class);
    }

    /**
     * Get the Club that owns this image.
     */
    public function club()
    {
        return $this->hasOne(Club::class);
    }

    /**
     * Get the OurCore that owns this image.
     */
    public function ourCore()
    {
        return $this->hasOne(OurCore::class);
    }

    /**
     * Get the Curriculum that owns this image.
     */
    public function curriculum()
    {
        return $this->hasOne(Curriculum::class);
    }
}
