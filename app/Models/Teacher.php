<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    protected $fillable = ['user_id', 'staff_id', 'employment_date', 'qualification'];

    protected $casts = ['employment_date' => 'date'];

    public function user() { return $this->belongsTo(User::class); }
    public function classSubjects() { 
        return $this->belongsToMany(Subject::class, 'class_subject_teacher')
            ->withPivot('class_id', 'academic_session_id');
    }
}
