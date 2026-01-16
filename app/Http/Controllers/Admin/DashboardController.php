<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Classes;
use App\Models\Announcement;
use App\Models\Fee;
use App\Models\AcademicSession;

class DashboardController extends Controller
{
    public function index()
    {
        $school = config('app.current_school');
        
        $stats = [
            'total_students' => Student::whereHas('user', function($q) use ($school) {
                $q->where('school_id', $school->id);
            })->count(),
            'total_teachers' => Teacher::whereHas('user', function($q) use ($school) {
                $q->where('school_id', $school->id);
            })->count(),
            'total_classes' => Classes::where('school_id', $school->id)->count(),
            'total_subjects' => $school->subjects()->count(),
            'pending_fee_payments' => Fee::whereHas('student.user', function($q) use ($school) {
                $q->where('school_id', $school->id);
            })->where('status', '!=', 'paid')->count(),
            'pending_announcements' => Announcement::where('school_id', $school->id)->where('is_published', false)->count(),
        ];
        
        $recentAnnouncements = Announcement::where('school_id', $school->id)
            ->where('is_published', true)
            ->latest()
            ->take(5)
            ->get();

        $recentStudents = Student::whereHas('user', function($q) use ($school) {
            $q->where('school_id', $school->id);
        })->latest()->take(5)->with('user', 'class')->get();

        return view('admin.dashboard', compact('stats', 'recentAnnouncements', 'recentStudents'));
    }
}
