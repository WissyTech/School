<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
    protected $fillable = [
        'student_id', 'subject_id', 'term_id', 'teacher_id',
        'marks', 'grade', 'comment', 'is_approved'
    ];

    protected $casts = [
        'marks' => 'decimal:2',
        'is_approved' => 'boolean',
    ];

    public function student() { return $this->belongsTo(Student::class); }
    public function subject() { return $this->belongsTo(Subject::class); }
    public function term() { return $this->belongsTo(Term::class); }
    public function teacher() { return $this->belongsTo(Teacher::class); }

    public static function calculateGrade($total)
    {
        if ($total >= 70) return 'A';
        if ($total >= 60) return 'B';
        if ($total >= 50) return 'C';
        if ($total >= 45) return 'D';
        if ($total >= 40) return 'E';
        return 'F';
    }
    public function approvedBy() { return $this->belongsTo(User::class, 'approved_by'); }
}
