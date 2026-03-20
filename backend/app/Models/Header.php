<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Header extends Model
{
    use HasFactory;

    protected $fillable = [
        'home',
        'curriculum',
        'exam',
        'club',
        'blog',
        'contact',
        'about',
        'footer',
        'home_description',
        'curriculum_description',
        'exam_description',
        'club_description',
        'blog_description',
        'contact_description',
        'about_description',
    ];
}
