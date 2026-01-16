<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = [
        'school_id', 'created_by', 'title', 'content', 'slug',
        'category', 'is_published', 'published_at', 'expires_at'
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function school() { return $this->belongsTo(School::class); }
    public function createdBy() { return $this->belongsTo(User::class, 'created_by'); }
}
