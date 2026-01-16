<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionPlan extends Model
{
    protected $fillable = [
        'name', 'slug', 'price_naira', 'duration_days', 'description',
        'max_students', 'max_teachers', 'max_classes',
        'has_api', 'has_reports', 'has_mobile_app', 'features', 'is_active'
    ];

    protected $casts = [
        'features' => 'json',
        'has_api' => 'boolean',
        'has_reports' => 'boolean',
        'has_mobile_app' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function schools()
    {
        return $this->hasMany(School::class);
    }
}
