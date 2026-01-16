<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }
    
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        
        $school = config('app.current_school');
        if (!$school) {
            return back()->withErrors(['email' => 'School not found']);
        }
        
        $credentials['school_id'] = $school->id;
        $credentials['is_active'] = true;
        
        if (Auth::attempt($credentials, $request->filled('remember'))) {
            $request->session()->regenerate();
            
            $user = Auth::user();
            
            // Redirect based on role
            switch ($user->role) {
                case 'admin':
                    return redirect()->intended(route('admin.dashboard'));
                case 'teacher':
                    return redirect()->intended(route('teacher.dashboard'));
                case 'student':
                    return redirect()->intended(route('student.dashboard'));
                case 'parent':
                    return redirect()->intended(route('parent.dashboard'));
                default:
                    return redirect()->route('home');
            }
        }
        
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }
    
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login');
    }
}
