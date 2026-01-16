<?php

// app/Http/Controllers/Admin/StudentController.php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Student;
use App\Models\Classes;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{
    public function index()
    {
        $school = config('app.current_school');
        $students = Student::whereHas('user', function($q) use ($school) {
            $q->where('school_id', $school->id);
        })->with(['user', 'class'])->paginate(20);
        
        return view('admin.students.index', compact('students'));
    }
    
    public function create()
    {
        $school = config('app.current_school');
        $classes = Classes::where('school_id', $school->id)->get();
        
        return view('admin.students.create', compact('classes'));
    }
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'phone' => 'nullable|string',
            'class_id' => 'required|exists:classes,id',
            'admission_number' => 'required|unique:students',
            'admission_date' => 'required|date',
            'date_of_birth' => 'required|date',
            'gender' => 'required|in:male,female',
            'address' => 'nullable|string',
        ]);
        
        $school = config('app.current_school');
        
        $user = User::create([
            'school_id' => $school->id,
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make('password123'), // Default password
            'role' => 'student',
        ]);
        
        Student::create([
            'user_id' => $user->id,
            'class_id' => $validated['class_id'],
            'admission_number' => $validated['admission_number'],
            'admission_date' => $validated['admission_date'],
            'date_of_birth' => $validated['date_of_birth'],
            'gender' => $validated['gender'],
            'address' => $validated['address'],
        ]);
        
        return redirect()->route('admin.students.index')
            ->with('success', 'Student added successfully. Default password: password123');
    }
    
    public function show(Student $student)
    {
        $student->load(['user', 'class', 'results.subject', 'fees']);
        return view('admin.students.show', compact('student'));
    }
    
    public function destroy(Student $student)
    {
        $student->user->delete(); // Cascade will handle student record
        return redirect()->route('admin.students.index')
            ->with('success', 'Student deleted successfully');
    }
}