<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class StudentNavigation
{
    /**
     * Sidebar entitlements for a student.
     *
     * Uses two indexed existence/aggregate queries and memoizes the result
     * for the rest of the request (middleware + Inertia share).
     *
     * @return array{has_classes: bool, has_handnotes: bool, has_video_lectures: bool}
     */
    public static function for(?User $user): array
    {
        if (!$user) {
            return self::none();
        }

        $request = request();
        $cacheKey = 'student_navigation.'.$user->id;

        if ($request->attributes->has($cacheKey)) {
            return $request->attributes->get($cacheKey);
        }

        $flags = DB::table('purchases')
            ->where('user_id', $user->id)
            ->where('payment_status', 'completed')
            ->selectRaw("
                MAX(CASE
                    WHEN item_type IN ('handnote', 'handnote-book', 'soft-copy-handnote', 'print-copy-handnote') THEN 1
                    WHEN items LIKE '%handnote%' THEN 1
                    ELSE 0
                END) as has_handnotes,
                MAX(CASE
                    WHEN item_type IN ('video_lecture', 'video-lecture-version') THEN 1
                    WHEN items LIKE '%video-lecture-version%' OR items LIKE '%video_lecture%' THEN 1
                    ELSE 0
                END) as has_video_lectures
            ")
            ->first();

        $value = [
            'has_classes' => DB::table('enrollments')
                ->where('user_id', $user->id)
                ->where('admission_status', 'active')
                ->limit(1)
                ->exists(),
            'has_handnotes' => (int) ($flags->has_handnotes ?? 0) === 1,
            'has_video_lectures' => (int) ($flags->has_video_lectures ?? 0) === 1,
        ];

        $request->attributes->set($cacheKey, $value);

        return $value;
    }

    /**
     * @return array{has_classes: bool, has_handnotes: bool, has_video_lectures: bool}
     */
    public static function none(): array
    {
        return [
            'has_classes' => false,
            'has_handnotes' => false,
            'has_video_lectures' => false,
        ];
    }

    public static function allows(User $user, string $entitlement): bool
    {
        $nav = self::for($user);

        return match ($entitlement) {
            'classes' => $nav['has_classes'],
            'handnotes' => $nav['has_handnotes'],
            'video-lectures' => $nav['has_video_lectures'],
            default => false,
        };
    }
}
