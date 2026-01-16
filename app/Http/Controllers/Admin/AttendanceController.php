<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Student;
use App\Models\Term;
use App\Models\Classes;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index()
    {
        $school = config('app.current_school');
        $attendances = Attendance::whereHas('student.user', function($q) use ($school) {
            $q->where('school_id', $school->id);
        })->with('student.user', 'class', 'term')->paginate(20);
        
        return view('admin.attendance.index', compact('attendances'));
    }

    public function create()
    {
        $school = config('app.current_school');
        $classes = $school->classes()->with('students')->get();
        $terms = $school->currentSession()?->terms ?? collect();
        
        return view('admin.attendance.create', compact('classes', 'terms'));
    }

    public function store(Request $request)
    {
        $school = config('app.current_school');
        
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'term_id' => 'required|exists:terms,id',
            'attendance_date' => 'required|date',
            'attendance' => 'required|array',
            'attendance.*.student_id' => 'required|exists:students,id',
            'attendance.*.status' => 'required|in:present,absent,late,excused',
            'attendance.*.remark' => 'nullable|string',
        ]);

        foreach ($validated['attendance'] as $att) {
            Attendance::updateOrCreate(
                [
                    'student_id' => $att['student_id'],
                    'attendance_date' => $validated['attendance_date'],
                ],
                [
                    'class_id' => $validated['class_id'],
                    'term_id' => $validated['term_id'],
                    'status' => $att['status'],
                    'remark' => $att['remark'] ?? null,
                ]
            );
        }

        return redirect()->route('admin.attendance.index')->with('success', 'Attendance recorded successfully');
    }

    public function report(Request $request)
    {
        $school = config('app.current_school');
        $classId = $request->get('class_id');
        $termId = $request->get('term_id');
        
        $query = Attendance::whereHas('student.user', function($q) use ($school) {
            $q->where('school_id', $school->id);
        });

        if ($classId) {
            $query->where('class_id', $classId);
        }

        if ($termId) {
            $query->where('term_id', $termId);
        }

        $attendances = $query->with('student.user', 'class', 'term')->get();
        $classes = $school->classes()->get();
        $terms = $school->currentSession()?->terms ?? collect();
        
        return view('admin.attendance.report', compact('attendances', 'classes', 'terms'));
    }
}
