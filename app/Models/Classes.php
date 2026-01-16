<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Classes extends Model
{
    protected $table = 'classes';
    
    protected $fillable = ['school_id', 'name', 'section', 'capacity'];

    public function school() { return $this->belongsTo(School::class); }
    public function students() { return $this->hasMany(Student::class, 'class_id'); }
    public function subjects() { 
        return $this->belongsToMany(Subject::class, 'class_subject_teacher')
            ->withPivot('teacher_id', 'academic_session_id');
    }
}
