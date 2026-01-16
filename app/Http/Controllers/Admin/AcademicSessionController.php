<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicSession;
use Illuminate\Http\Request;

class AcademicSessionController extends Controller
{
    public function index()
    {
        $school = config('app.current_school');
        $sessions = $school->academicSessions()->paginate(20);
        
        return view('admin.sessions.index', compact('sessions'));
    }

    public function create()
    {
        return view('admin.sessions.create');
    }

    public function store(Request $request)
    {
        $school = config('app.current_school');
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        $school->academicSessions()->create($validated);

        return redirect()->route('admin.sessions.index')->with('success', 'Academic session created successfully');
    }

    public function show(AcademicSession $session)
    {
        $session->load('terms');
        return view('admin.sessions.show', compact('session'));
    }

    public function edit(AcademicSession $session)
    {
        return view('admin.sessions.edit', compact('session'));
    }

    public function update(Request $request, AcademicSession $session)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        $session->update($validated);
        return redirect()->route('admin.sessions.index')->with('success', 'Academic session updated successfully');
    }

    public function destroy(AcademicSession $session)
    {
        $session->delete();
        return redirect()->route('admin.sessions.index')->with('success', 'Academic session deleted successfully');
    }

    public function setCurrent(Request $request, AcademicSession $session)
    {
        $school = config('app.current_school');
        $school->academicSessions()->update(['is_current' => false]);
        $session->update(['is_current' => true]);

        return back()->with('success', 'Session set as current');
    }
}
