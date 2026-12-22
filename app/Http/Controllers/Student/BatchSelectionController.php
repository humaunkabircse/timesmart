<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BatchSelectionController extends Controller
{
    /**
     * Show batch selection page
     */
    public function index()
    {
        $user = Auth::user();
        
        // Get all active batches for the user
        $activeBatches = $user->activeBatches()
            ->with('course')
            ->orderBy('created_at', 'desc')
            ->get();
        
        // If no active batches, redirect to dashboard
        // Admissions are created when payment is successful
        if ($activeBatches->isEmpty()) {
            return redirect()->route('student.dashboard')
                ->with('info', 'You don\'t have any active admissions yet. Purchase a course to get started!');
        }
        
        $batches = $activeBatches->map(function ($batch) {
            return [
                'id' => $batch->id,
                'name' => $batch->name,
                'course_name' => $batch->course->name ?? 'N/A',
                'description' => $batch->description,
                'class_start_date' => $batch->class_start_date?->format('Y-m-d'),
                'class_end_date' => $batch->class_end_date?->format('Y-m-d'),
            ];
        });

        return view('student.select-batch', [
            'batches' => $batches,
        ]);
    }

    /**
     * Handle batch selection
     */
    public function select(Request $request)
    {
        $request->validate([
            'batch_id' => 'required|exists:batches,id',
        ]);

        $user = Auth::user();
        $batchId = $request->input('batch_id');

        // Verify user has active admission in this batch
        if (!$user->hasActiveAdmissionInBatch($batchId)) {
            return redirect()->route('student.select-batch')
                ->with('error', 'You do not have active admission in the selected batch.');
        }

        // Store selected batch in session
        $request->session()->put('current_batch_id', $batchId);

        return redirect()->route('student.dashboard')
            ->with('success', 'Batch selected successfully.');
    }
}
