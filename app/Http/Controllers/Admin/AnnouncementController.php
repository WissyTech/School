<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class AnnouncementController extends Controller
{
    public function index()
    {
        $school = config('app.current_school');
        $announcements = $school->announcements()->with('createdBy')->paginate(20);
        
        return view('admin.announcements.index', compact('announcements'));
    }

    public function create()
    {
        return view('admin.announcements.create');
    }

    public function store(Request $request)
    {
        $school = config('app.current_school');
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'required|in:general,academic,event,important',
            'expires_at' => 'nullable|date|after:now',
        ]);

        $school->announcements()->create([
            'created_by' => Auth::id(),
            'title' => $validated['title'],
            'content' => $validated['content'],
            'slug' => Str::slug($validated['title']),
            'category' => $validated['category'],
            'expires_at' => $validated['expires_at'],
        ]);

        return redirect()->route('admin.announcements.index')->with('success', 'Announcement created successfully');
    }

    public function edit(Announcement $announcement)
    {
        return view('admin.announcements.edit', compact('announcement'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'required|in:general,academic,event,important',
            'expires_at' => 'nullable|date|after:now',
        ]);

        $announcement->update([
            'title' => $validated['title'],
            'content' => $validated['content'],
            'slug' => Str::slug($validated['title']),
            'category' => $validated['category'],
            'expires_at' => $validated['expires_at'],
        ]);

        return redirect()->route('admin.announcements.index')->with('success', 'Announcement updated successfully');
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->delete();
        return redirect()->route('admin.announcements.index')->with('success', 'Announcement deleted successfully');
    }

    public function publish(Request $request, Announcement $announcement)
    {
        $announcement->update([
            'is_published' => true,
            'published_at' => now(),
        ]);

        return back()->with('success', 'Announcement published successfully');
    }
}
