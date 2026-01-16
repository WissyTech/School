<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Attendance;
use App\Models\Fee;
use App\Models\Result;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ParentDashboardController extends Controller
{
    public function index()
    {
        $parent = Auth::user()->parent;
        
        if (!$parent) {
            abort(404, 'Parent record not found');
        }

        $children = $parent->students()->with('user', 'class')->get();
        
        return view('parent.dashboard', compact('children'));
    }

    public function childResults($studentId)
    {
        $this->authorizeChild($studentId);
        
        $student = Student::findOrFail($studentId);
        $results = Result::where('student_id', $student->id)
            ->with('subject', 'term')
            ->latest()
            ->get();
        
        return view('parent.child.results', compact('student', 'results'));
    }

    public function childFees($studentId)
    {
        $this->authorizeChild($studentId);
        
        $student = Student::findOrFail($studentId);
        $fees = Fee::where('student_id', $student->id)
            ->with('term')
            ->latest()
            ->paginate(20);
        
        $totalFees = $student->fees()->sum('amount');
        $totalPaid = $student->fees()->sum('amount_paid');
        $outstanding = $totalFees - $totalPaid;
        
        return view('parent.child.fees', compact('student', 'fees', 'totalFees', 'totalPaid', 'outstanding'));
    }

    public function childAttendance($studentId)
    {
        $this->authorizeChild($studentId);
        
        $student = Student::findOrFail($studentId);
        $attendance = Attendance::where('student_id', $student->id)
            ->with('term')
            ->latest()
            ->paginate(20);
        
        $stats = [
            'total' => $student->attendance()->count(),
            'present' => $student->attendance()->where('status', 'present')->count(),
            'absent' => $student->attendance()->where('status', 'absent')->count(),
            'late' => $student->attendance()->where('status', 'late')->count(),
        ];
        
        return view('parent.child.attendance', compact('student', 'attendance', 'stats'));
    }

    private function authorizeChild($studentId)
    {
        $parent = Auth::user()->parent;
        $child = $parent->students()->where('student_id', $studentId)->first();
        
        if (!$child) {
            abort(403, 'Unauthorized');
        }
    }
}
//     {
//         $this->authorize('viewFees', $student);
        
//         $fees = $student->fees()->with(['term.academicSession', 'payments'])->get();
        
//         return view('parent.child-fees', compact('student', 'fees'));
//     }
    
    
// }
