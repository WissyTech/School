<?php

// app/Http/Controllers/Admin/TeacherController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class TeacherController extends Controller
{
    public function index()
    {
        $school = config('app.current_school');
        $teachers = Teacher::whereHas('user', function($q) use ($school) {
            $q->where('school_id', $school->id);
        })->with('user')->paginate(20);
        
        return view('admin.teachers.index', compact('teachers'));
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'required|string',
            'staff_id' => 'required|unique:teachers',
            'employment_date' => 'required|date',
            'qualification' => 'nullable|string',
        ]);
        
        $school = config('app.current_school');
        
        $user = User::create([
            'school_id' => $school->id,
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make('teacher123'),
            'role' => 'teacher',
        ]);
        
        Teacher::create([
            'user_id' => $user->id,
            'staff_id' => $validated['staff_id'],
            'employment_date' => $validated['employment_date'],
            'qualification' => $validated['qualification'],
        ]);
        
        return back()->with('success', 'Teacher added successfully');
    }
}