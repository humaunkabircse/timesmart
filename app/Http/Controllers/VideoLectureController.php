<?php

namespace App\Http\Controllers;

use App\Models\VideoLecture;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class VideoLectureController extends Controller
{
    public function index()
    {
        $videoLectures = VideoLecture::where('is_active', true)
            ->with(['activeLectureSubjects.activeVersions'])
            ->orderBy('order')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(fn (VideoLecture $lecture) => $this->formatListItem($lecture));

        return Inertia::render('VideoLectures', [
            'videoLectures' => $videoLectures->values()->all(),
        ]);
    }

    public function show($id)
    {
        $lecture = VideoLecture::where('id', $id)
            ->where('is_active', true)
            ->with(['activeLectureSubjects.subject', 'activeLectureSubjects.activeVersions'])
            ->firstOrFail();

        $subjects = [];
        foreach ($lecture->activeLectureSubjects as $lectureSubject) {
            $versions = [];
            foreach ($lectureSubject->activeVersions as $version) {
                $versions[$version->version_type] = [
                    'id' => $version->id,
                    'version_type' => $version->version_type,
                    'price' => (float) $version->price,
                    'label' => $version->version_type === 'ongoing' ? 'Ongoing' : 'Completed',
                ];
            }

            if (empty($versions)) {
                continue;
            }

            $subjects[] = [
                'id' => $lectureSubject->id,
                'subject_id' => $lectureSubject->subject_id,
                'name' => $lectureSubject->subject
                    ? trim(($lectureSubject->subject->code ? $lectureSubject->subject->code . ' - ' : '') . $lectureSubject->subject->name)
                    : 'Subject',
                'sample_youtube_url' => $lectureSubject->sample_youtube_url,
                'sample_youtube_embed' => $this->youtubeEmbedUrl($lectureSubject->sample_youtube_url),
                'versions' => $versions,
            ];
        }

        $prices = collect($subjects)->flatMap(function ($subject) {
            return collect($subject['versions'])->pluck('price')->filter(fn ($p) => $p > 0);
        });

        return Inertia::render('VideoLectureDetails', [
            'videoLecture' => [
                'id' => $lecture->id,
                'title' => $lecture->title,
                'slug' => $lecture->slug,
                'description' => $lecture->description,
                'features' => $lecture->features ?? [],
                'thumbnail' => $lecture->thumbnail ? Storage::url($lecture->thumbnail) : null,
                'show_hero_section' => $lecture->show_hero_section ?? true,
                'button_text' => $lecture->button_text ?? 'Buy Now',
                'minPrice' => $prices->isNotEmpty() ? (float) $prices->min() : 0,
                'maxPrice' => $prices->isNotEmpty() ? (float) $prices->max() : 0,
                'subjects' => $subjects,
            ],
        ]);
    }

    private function formatListItem(VideoLecture $lecture): array
    {
        $prices = collect();
        foreach ($lecture->activeLectureSubjects as $lectureSubject) {
            foreach ($lectureSubject->activeVersions as $version) {
                if ($version->price > 0) {
                    $prices->push((float) $version->price);
                }
            }
        }

        return [
            'id' => $lecture->id,
            'title' => $lecture->title,
            'slug' => $lecture->slug,
            'description' => $lecture->description,
            'thumbnail' => $lecture->thumbnail ? Storage::url($lecture->thumbnail) : null,
            'minPrice' => $prices->isNotEmpty() ? $prices->min() : 0,
            'maxPrice' => $prices->isNotEmpty() ? $prices->max() : 0,
            'subjectsCount' => $lecture->activeLectureSubjects->count(),
            'order' => $lecture->order ?? 0,
            'show_price_on_homepage' => $lecture->show_price_on_homepage ?? true,
            'button_text' => $lecture->button_text ?? 'Buy Now',
            'is_active' => true,
        ];
    }

    private function youtubeEmbedUrl(?string $url): ?string
    {
        if (!$url) {
            return null;
        }

        if (preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/|youtube\.com\/embed\/)([a-zA-Z0-9_-]{11})/', $url, $matches)) {
            return 'https://www.youtube.com/embed/' . $matches[1];
        }

        return null;
    }
}
