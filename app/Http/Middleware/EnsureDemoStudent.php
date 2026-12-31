<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureDemoStudent
{
    /**
     * Redirect guests to the demo sign-in screen.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->role !== 'student') {
            return redirect()->route('login');
        }

        return $next($request);
    }
}
