<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\School;

class IdentifySchool
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();
        
        // Check for custom domain first
        $school = School::where('custom_domain', $host)->first();
        
        // Then check for subdomain
        if (!$school) {
            $subdomain = explode('.', $host)[0];
            if ($subdomain !== 'www' && $subdomain !== config('app.domain')) {
                $school = School::where('subdomain', $subdomain)->first();
            }
        }
        
        // For development: allow direct school ID parameter
        if (!$school && $request->has('school_id')) {
            $school = School::find($request->school_id);
        }
        
        if ($school) {
            // Make school available globally
            config(['app.current_school' => $school]);
            view()->share('currentSchool', $school);
            
            // Check subscription status
            if (!$school->is_active || ($school->subscription_expires_at && $school->subscription_expires_at->isPast())) {
                return redirect()->route('subscription.expired');
            }
        }
        
        return $next($request);
    }
}
