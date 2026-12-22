<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureStudentHasActiveBatch
{
    /**
     * Handle an incoming request.
     * Ensures students have selected an active batch before accessing student routes
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        // Admins don't need batch selection
        if ($user->isAdmin()) {
            return $next($request);
        }

        // Check if student has active batches
        $activeBatches = $user->activeBatches()->get();

        // If no active batches, allow access but don't require batch selection
        // Admissions are created when payment is successful
        if ($activeBatches->isEmpty()) {
            return $next($request);
        }

        // Student has active batches - handle batch selection
        $currentBatchId = $request->session()->get('current_batch_id');

        if (!$currentBatchId) {
            $default = $user->defaultActiveBatch();
            if ($default) {
                $request->session()->put('current_batch_id', $default->id);
            }

            return $next($request);
        }

        // Verify the selected batch is still active for this user
        if (!$user->hasActiveAdmissionInBatch($currentBatchId)) {
            $request->session()->forget('current_batch_id');

            $default = $user->defaultActiveBatch();
            if ($default) {
                $request->session()->put('current_batch_id', $default->id);
            }

            $request->session()->flash(
                'info',
                'Your previous batch is no longer active. You are now viewing your default active batch. You can switch batches from the dashboard if needed.'
            );

            return $next($request);
        }

        return $next($request);
    }
}
