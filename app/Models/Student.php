<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'user_id', 'class_id', 'admission_number', 'admission_date',
        'date_of_birth', 'gender', 'address'
    ];

    protected $casts = [
        'admission_date' => 'date',
        'date_of_birth' => 'date',
    ];

    public function user() { return $this->belongsTo(User::class); }
    public function class() { return $this->belongsTo(Classes::class); }
    public function parents() { return $this->belongsToMany(ParentModel::class, 'parent_student'); }
    public function results() { return $this->hasMany(Result::class); }
    public function fees() { return $this->hasMany(Fee::class); }
    public function attendance() { return $this->hasMany(Attendance::class); }
}
