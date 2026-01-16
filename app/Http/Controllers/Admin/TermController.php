<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicSession;
use App\Models\Term;
use Illuminate\Http\Request;

class TermController extends Controller
{
    public function index($session_id)
    {
        $session = AcademicSession::findOrFail($session_id);
        $terms = $session->terms()->paginate(20);
        
        return view('admin.terms.index', compact('session', 'terms'));
    }

    public function create($session_id)
    {
        $session = AcademicSession::findOrFail($session_id);
        return view('admin.terms.create', compact('session'));
    }

    public function store(Request $request, $session_id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        $session = AcademicSession::findOrFail($session_id);
        $session->terms()->create($validated);

        return redirect()->route('admin.sessions.terms.index', $session)->with('success', 'Term created successfully');
    }

    public function edit(Term $term)
    {
        return view('admin.terms.edit', compact('term'));
    }

    public function update(Request $request, Term $term)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
        ]);

        $term->update($validated);
        return redirect()->route('admin.sessions.terms.index', $term->academic_session)->with('success', 'Term updated successfully');
    }

    public function destroy(Term $term)
    {
        $session = $term->academic_session;
        $term->delete();
        
        return redirect()->route('admin.sessions.terms.index', $session)->with('success', 'Term deleted successfully');
    }

    public function setCurrent(Request $request, Term $term)
    {
        $term->academic_session->terms()->update(['is_current' => false]);
        $term->update(['is_current' => true]);

        return back()->with('success', 'Term set as current');
    }
}
