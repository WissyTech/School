<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class School extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'slug', 'subdomain', 'custom_domain', 'email', 'phone',
        'address', 'logo', 'motto', 'about', 'theme', 'primary_color',
        'secondary_color', 'subscription_plan', 'subscription_expires_at', 'is_active'
    ];

    protected $casts = [
        'subscription_expires_at' => 'date',
        'is_active' => 'boolean',
    ];

    public function users() { return $this->hasMany(User::class); }
    public function classes() { return $this->hasMany(Classes::class); }
    public function subjects() { return $this->hasMany(Subject::class); }
    public function academicSessions() { return $this->hasMany(AcademicSession::class); }
    public function announcements() { return $this->hasMany(Announcement::class); }

    public function currentSession()
    {
        return $this->hasOne(AcademicSession::class)->where('is_current', true);
    }

    public function getDomainAttribute()
    {
        return $this->custom_domain ?? $this->subdomain . '.scolarstica.com';
    }
}
