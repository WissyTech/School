<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolTemplate extends Model
{
    protected $fillable = [
        'name', 'slug', 'description', 'thumbnail',
        'sections', 'colors', 'fonts', 'is_active'
    ];

    protected $casts = [
        'sections' => 'json',
        'colors' => 'json',
        'fonts' => 'json',
        'is_active' => 'boolean',
    ];

    public function schools()
    {
        return $this->hasMany(School::class);
    }
}
