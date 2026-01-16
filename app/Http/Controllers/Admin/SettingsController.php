<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\School;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    public function index()
    {
        $school = config('app.current_school');
        return view('admin.settings', compact('school'));
    }

    public function update(Request $request)
    {
        $school = config('app.current_school');
        
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'motto' => 'nullable|string',
            'about' => 'nullable|string',
            'primary_color' => 'nullable|string',
            'secondary_color' => 'nullable|string',
            'logo' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            $path = $request->file('logo')->store('logos', 'public');
            $validated['logo'] = $path;
        }

        $school->update($validated);
        
        return redirect()->back()->with('success', 'School settings updated successfully');
    }
}
