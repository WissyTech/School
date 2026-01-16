<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Classes;
use Illuminate\Http\Request;

class ClassController extends Controller
{
    public function index()
    {
        $school = config('app.current_school');
        $classes = $school->classes()->with('students')->paginate(20);
        
        return view('admin.classes.index', compact('classes'));
    }

    public function create()
    {
        return view('admin.classes.create');
    }

    public function store(Request $request)
    {
        $school = config('app.current_school');
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'section' => 'nullable|string|max:50',
            'capacity' => 'required|integer|min:1|max:100',
        ]);

        $school->classes()->create($validated);

        return redirect()->route('admin.classes.index')->with('success', 'Class created successfully');
    }

    public function show(Classes $class)
    {
        $class->load('students.user', 'subjects');
        return view('admin.classes.show', compact('class'));
    }

    public function edit(Classes $class)
    {
        return view('admin.classes.edit', compact('class'));
    }

    public function update(Request $request, Classes $class)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'section' => 'nullable|string|max:50',
            'capacity' => 'required|integer|min:1|max:100',
        ]);

        $class->update($validated);
        return redirect()->route('admin.classes.index')->with('success', 'Class updated successfully');
    }

    public function destroy(Classes $class)
    {
        $class->delete();
        return redirect()->route('admin.classes.index')->with('success', 'Class deleted successfully');
    }
}