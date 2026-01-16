<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureSchoolContext
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!config('app.current_school')) {
            return redirect()->route('home')->with('error', 'School not found');
        }
        
        // Ensure user belongs to current school
        if (Auth::check() && Auth::user()->school_id !== config('app.current_school')->id) {
            Auth::logout();
            return redirect()->route('login')->with('error', 'Invalid school access');
        }
        
        return $next($request);
    }
}
