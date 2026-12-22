<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Purchase;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class StudentVideoLectureController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $purchases = Purchase::where('user_id', $user->id)
            ->where('payment_status', 'completed')
            ->orderBy('purchased_at', 'desc')
            ->get();

        $purchasedVideos = collect();

        foreach ($purchases as $purchase) {
            if (!$purchase->items || !is_array($purchase->items)) {
                continue;
            }

            foreach ($purchase->items as $item) {
                $itemType = $item['item_type'] ?? $item['type'] ?? null;
                if ($itemType !== 'video-lecture-version') {
                    continue;
                }

                $metadata = $item['metadata'] ?? [];
                $versionId = $metadata['version_id'] ?? $item['item_id'] ?? $item['id'] ?? null;
                $key = ($purchase->id) . '_' . ($versionId ?? uniqid());

                if ($purchasedVideos->has($key)) {
                    continue;
                }

                $purchasedVideos->put($key, [
                    'purchase_id' => $purchase->id,
                    'invoice_number' => $purchase->invoice_number,
                    'purchased_at' => $purchase->purchased_at
                        ? $purchase->purchased_at->format('Y-m-d')
                        : now()->format('Y-m-d'),
                    'video_lecture_id' => $metadata['video_lecture_id'] ?? null,
                    'video_lecture_title' => $metadata['video_lecture_title']
                        ?? ($item['item_title'] ?? $item['name'] ?? 'Video Lecture'),
                    'subject_name' => $metadata['subject_name'] ?? 'Subject',
                    'version_type' => $metadata['version_type'] ?? null,
                    'version_label' => ($metadata['version_type'] ?? '') === 'ongoing'
                        ? 'Ongoing'
                        : (($metadata['version_type'] ?? '') === 'completed' ? 'Completed' : 'Video'),
                    'drive_link' => $metadata['drive_link'] ?? null,
                    'price' => $item['price'] ?? $metadata['price'] ?? 0,
                ]);
            }
        }

        return Inertia::render('Student/VideoLectures', [
            'videos' => $purchasedVideos->values()->all(),
        ]);
    }
}
