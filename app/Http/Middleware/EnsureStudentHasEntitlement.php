<?php

namespace App\Http\Middleware;

use App\Support\StudentNavigation;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureStudentHasEntitlement
{
    /**
     * Allow the student route only when they have the matching purchase.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $entitlement): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->guest(route('login'));
        }

        if ($user->isAdmin() || StudentNavigation::allows($user, $entitlement)) {
            return $next($request);
        }

        return redirect()->route('student.dashboard');
    }
}
