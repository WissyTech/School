<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Fee;
use App\Models\Result;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $student = Auth::user()->student;
        
        if (!$student) {
            abort(404, 'Student record not found');
        }

        $stats = [
            'total_subjects' => $student->class->subjects()->count(),
            'attendance_percentage' => $this->getAttendancePercentage($student->id),
            'total_fees' => $student->fees()->sum('amount'),
            'fees_paid' => $student->fees()->sum('amount_paid'),
        ];

        return view('student.dashboard', compact('student', 'stats'));
    }

    public function results()
    {
        $student = Auth::user()->student;
        $results = Result::where('student_id', $student->id)
            ->with('subject', 'term')
            ->latest()
            ->get();
        
        return view('student.results.index', compact('results'));
    }

    public function termResults($termId)
    {
        $student = Auth::user()->student;
        $results = Result::where('student_id', $student->id)
            ->where('term_id', $termId)
            ->with('subject', 'term')
            ->get();
        
        $term = $results->first()?->term;
        
        return view('student.results.term', compact('results', 'term'));
    }

    public function attendance()
    {
        $student = Auth::user()->student;
        $attendance = Attendance::where('student_id', $student->id)
            ->with('term')
            ->latest()
            ->paginate(20);
        
        return view('student.attendance.index', compact('attendance'));
    }

    public function fees()
    {
        $student = Auth::user()->student;
        $fees = Fee::where('student_id', $student->id)
            ->with('term')
            ->latest()
            ->paginate(20);
        
        return view('student.fees.index', compact('fees'));
    }

    private function getAttendancePercentage($studentId)
    {
        $total = Attendance::where('student_id', $studentId)->count();
        if ($total == 0) return 0;
        
        $present = Attendance::where('student_id', $studentId)
            ->whereIn('status', ['present', 'late'])
            ->count();
            
        return round(($present / $total) * 100);
    }
}
    {
        $student = Auth::user()->student;
        
        $results = Result::where('student_id', $student->id)
            ->where('term_id', $termId)
            ->where('status', 'approved')
            ->with(['subject', 'term'])
            ->get();
        
        return view('student.term-results', compact('results'));
    }
    
    // public function attendance()
    // {
    //     $student = Auth::user()->student;
        
    //     $attendance = Attendance::where('student_id', $student->id)
    //         ->orderBy('date', 'desc')
    //         ->paginate(30);
        
    //     return view('student.attendance', compact('attendance'));
    // }
    
    // public function fees()
    // {
    //     $student = Auth::user()->student;
    //     $fees = $student->fees()->with(['term.academicSession', 'payments'])->get();
        
    //     return view('student.fees', compact('fees'));
    // }
// }
