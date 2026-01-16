<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Result;
use App\Models\Student;
use App\Models\Term;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    public function index()
    {
        $school = config('app.current_school');
        $results = Result::whereHas('student.user', function($q) use ($school) {
            $q->where('school_id', $school->id);
        })->with('student.user', 'subject', 'term')->paginate(20);
        
        return view('admin.results.index', compact('results'));
    }

    public function upload()
    {
        $school = config('app.current_school');
        $terms = $school->currentSession()?->terms ?? collect();
        $subjects = $school->subjects()->get();
        $classes = $school->classes()->get();
        
        return view('admin.results.upload', compact('terms', 'subjects', 'classes'));
    }

    public function store(Request $request)
    {
        $school = config('app.current_school');
        
        $validated = $request->validate([
            'term_id' => 'required|exists:terms,id',
            'subject_id' => 'required|exists:subjects,id',
            'teacher_id' => 'required|exists:teachers,id',
            'results' => 'required|array',
            'results.*.student_id' => 'required|exists:students,id',
            'results.*.marks' => 'required|numeric|min:0|max:100',
            'results.*.comment' => 'nullable|string',
        ]);

        foreach ($validated['results'] as $result) {
            Result::updateOrCreate(
                [
                    'student_id' => $result['student_id'],
                    'subject_id' => $validated['subject_id'],
                    'term_id' => $validated['term_id'],
                ],
                [
                    'teacher_id' => $validated['teacher_id'],
                    'marks' => $result['marks'],
                    'grade' => $this->calculateGrade($result['marks']),
                    'comment' => $result['comment'] ?? null,
                ]
            );
        }

        return redirect()->route('admin.results.index')->with('success', 'Results uploaded successfully');
    }

    public function approve(Result $result)
    {
        $result->update(['is_approved' => true]);
        return back()->with('success', 'Result approved');
    }

    public function byClass(Request $request)
    {
        $school = config('app.current_school');
        $classId = $request->route('class');
        
        $results = Result::whereHas('student.user', function($q) use ($school) {
            $q->where('school_id', $school->id);
        })
        ->whereHas('student', function($q) use ($classId) {
            $q->where('class_id', $classId);
        })
        ->with('student.user', 'subject', 'term')
        ->paginate(20);
        
        return view('admin.results.by-class', compact('results'));
    }

    private function calculateGrade($marks)
    {
        if ($marks >= 90) return 'A';
        if ($marks >= 80) return 'B';
        if ($marks >= 70) return 'C';
        if ($marks >= 60) return 'D';
        if ($marks >= 50) return 'E';
        return 'F';
    }
}
        
    //     $result = Result::updateOrCreate(
    //         [
    //             'student_id' => $validated['student_id'],
    //             'subject_id' => $validated['subject_id'],
    //             'term_id' => $validated['term_id'],
    //         ],
    //         [
    //             'ca_score' => $validated['ca_score'],
    //             'exam_score' => $validated['exam_score'],
    //             'teacher_comment' => $validated['teacher_comment'],
    //             'status' => 'draft',
    //         ]
    //     );
        
    //     return back()->with('success', 'Result saved successfully');
    // }
    
    // public function approve(Result $result)
    // {
    //     $result->update([
    //         'status' => 'approved',
    //         'approved_by' => Auth::id(),
    //         'approved_at' => now(),
    //     ]);
        
    //     return back()->with('success', 'Result approved successfully');
    // }
// }
