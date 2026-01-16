<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Announcement;

class HomeController extends Controller
{
        public function index()
    {
        $school = config('app.current_school');
        
        $announcements = Announcement::where('school_id', $school->id)
            ->where('is_published', true)
            ->latest()
            ->take(4)
            ->get();
        
        return view('home', compact('announcements'));
    }
    
    public function about()
    {
        return view('about');
    }
    
    public function admissions()
    {
        return view('admissions');
    }
    
    public function contact()
    {
        return view('contact');
    }
    
    public function announcements()
    {
        $school = config('app.current_school');
        
        $announcements = Announcement::where('school_id', $school->id)
            ->where('is_published', true)
            ->latest()
            ->paginate(10);
        
        return view('announcements', compact('announcements'));
    }
}
