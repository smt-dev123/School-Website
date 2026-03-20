<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Club extends Model
{
    use HasFactory;

    protected $fillable = [
        'club_type_id',
        'name',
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
     * Get the club type.
     */
    public function clubType()
    {
        return $this->belongsTo(ClubType::class);
    }

    /**
     * Get the image associated with this club.
     */
    public function image()
    {
        return $this->belongsTo(Image::class);
    }
}
