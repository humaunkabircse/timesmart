<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'message' => 'Unauthenticated. Please login to continue.',
                    'requires_auth' => true
                ], 401);
            }
            // Store intended URL in session
            $request->session()->put('url.intended', $request->fullUrl());
            return redirect()->route('login', ['admin' => true]);
        }

        $user = auth()->user();

        if (!$user->isActive()) {
            auth()->logout();
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'message' => 'Your account is inactive. Please contact administrator.',
                    'requires_auth' => true
                ], 403);
            }
            return redirect()->route('login')->with('error', 'Your account is inactive. Please contact administrator.');
        }

        if (!$user->isAdmin()) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'message' => 'You do not have permission to access the admin panel.',
                ], 403);
            }
            return redirect()->route('student.dashboard')->with('error', 'You do not have permission to access the admin panel.');
        }

        return $next($request);
    }
}
