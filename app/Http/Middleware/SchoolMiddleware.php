<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\School;

class SchoolMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $host = $request->getHost();
        $school = School::where('custom_domain', $host)
            ->orWhere('subdomain', explode('.', $host)[0])
            ->first();

        if (!$school || !$school->is_active) {
            abort(404, 'School not found');
        }

        config(['app.current_school' => $school]);
        return $next($request);
    }
}
