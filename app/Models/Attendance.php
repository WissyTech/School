<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = ['student_id', 'class_id', 'term_id', 'attendance_date', 'status', 'remark'];

    protected $casts = ['attendance_date' => 'date'];

    public function student() { return $this->belongsTo(Student::class); }
    public function class() { return $this->belongsTo(Classes::class); }
    public function term() { return $this->belongsTo(Term::class); }
}
