<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AttendanceRecorder
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $userRole = Auth::user()->type;
    
            if (in_array($userRole, [env('ATTENDANCE_RECORDER_USER')])) {
                return $next($request);
            }
    
            // Return a Response instance with the error view
            return response()->view('Error.error403', [], 403); // 403 status code for Forbidden
        }
    
        // Redirect to login page if the user is not authenticated
        return redirect('/');
    }
}
