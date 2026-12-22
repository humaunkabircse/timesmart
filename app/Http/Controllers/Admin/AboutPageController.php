<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Inertia\Inertia;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class AboutPageController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view about page', only: ['index']),
            new Middleware('permission:edit about page', only: ['update']),
        ];
    }
    /**
     * Display the about page settings form
     */
    public function index()
    {
        $settings = SiteSetting::getAll();

        // Parse JSON fields if they exist
        $features = [];
        $stats = [];

        if (isset($settings['about_features']) && !empty($settings['about_features'])) {
            $features = json_decode($settings['about_features'], true) ?? [];
        }

        if (isset($settings['about_stats']) && !empty($settings['about_stats'])) {
            $stats = json_decode($settings['about_stats'], true) ?? [];
        }

        return view('admin.about-pages.index', compact('settings', 'features', 'stats'));
    }

    /**
     * Update about page settings
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'about_hero_title' => 'nullable|string|max:255',
            'about_hero_description' => 'nullable|string|max:500',
            'about_hero_enabled' => 'nullable|boolean',
            'about_mission_title' => 'nullable|string|max:255',
            'about_mission_description' => 'nullable|string',
            'about_vision_title' => 'nullable|string|max:255',
            'about_vision_description' => 'nullable|string',
            'about_mission_vision_enabled' => 'nullable|boolean',
            'about_at_a_glance_title' => 'nullable|string|max:255',
            'about_at_a_glance_content' => 'nullable|string',
            'about_at_a_glance_enabled' => 'nullable|boolean',
            'about_why_choose_title' => 'nullable|string|max:255',
            'about_why_choose_description' => 'nullable|string|max:500',
            'about_why_choose_enabled' => 'nullable|boolean',
            'about_features' => 'nullable|array',
            'about_features.*.title' => 'nullable|string|max:255',
            'about_features.*.description' => 'nullable|string|max:500',
            'about_features.*.icon' => 'nullable|string|max:100',
            'about_stats' => 'nullable|array',
            'about_stats.*.value' => 'nullable|string|max:50',
            'about_stats.*.label' => 'nullable|string|max:255',
            'about_stats_enabled' => 'nullable|boolean',
            'about_cta_title' => 'nullable|string|max:255',
            'about_cta_description' => 'nullable|string|max:500',
            'about_cta_enabled' => 'nullable|boolean',
            'about_cta_button_text' => 'nullable|string|max:100',
            'about_cta_button_link' => 'nullable|string|max:255',
            'about_cta_button2_text' => 'nullable|string|max:100',
            'about_cta_button2_link' => 'nullable|string|max:255',
        ]);

        foreach ($validated as $key => $value) {
            if ($key === 'about_features' || $key === 'about_stats') {
                // Store as JSON
                SiteSetting::setValue($key, json_encode($value ?? []));
            } elseif (str_ends_with($key, '_enabled')) {
                // Store boolean values as '1' or '0'
                SiteSetting::setValue($key, $value ? '1' : '0');
            } else {
                SiteSetting::setValue($key, $value);
            }
        }

        return redirect()->route('admin.about-pages.index')->with('success', 'About page settings updated successfully');
    }

    /**
     * Show the about page (frontend)
     */
    public function show()
    {
        $settings = SiteSetting::getAll();

        // Parse JSON fields
        $aboutData = [
            'hero' => [
                'enabled' => ($settings['about_hero_enabled'] ?? '1') === '1',
                'title' => $settings['about_hero_title'] ?? 'About BankingCoaching',
                'description' => $settings['about_hero_description'] ?? 'Empowering banking professionals with world-class education and training',
            ],
            'mission' => [
                'title' => $settings['about_mission_title'] ?? 'Our Mission',
                'description' => $settings['about_mission_description'] ?? 'To provide comprehensive, accessible, and high-quality banking education that empowers professionals to excel in their careers. We are committed to bridging the gap between theoretical knowledge and practical application in the banking industry.',
            ],
            'vision' => [
                'title' => $settings['about_vision_title'] ?? 'Our Vision',
                'description' => $settings['about_vision_description'] ?? 'To become the leading platform for banking education globally, recognized for excellence in curriculum design, expert instruction, and student success. We envision a future where every banking professional has access to world-class training.',
            ],
            'missionVisionEnabled' => ($settings['about_mission_vision_enabled'] ?? '1') === '1',
            'atAGlance' => [
                'enabled' => ($settings['about_at_a_glance_enabled'] ?? '1') === '1',
                'title' => $settings['about_at_a_glance_title'] ?? 'At a Glance',
                'content' => $settings['about_at_a_glance_content'] ?? '',
            ],
            'whyChoose' => [
                'enabled' => ($settings['about_why_choose_enabled'] ?? '1') === '1',
                'title' => $settings['about_why_choose_title'] ?? 'Why Choose BankingCoaching?',
                'description' => $settings['about_why_choose_description'] ?? 'We offer comprehensive banking education designed to help you succeed in your career',
            ],
            'features' => [],
            'stats' => [
                'enabled' => ($settings['about_stats_enabled'] ?? '1') === '1',
            ],
            'cta' => [
                'enabled' => ($settings['about_cta_enabled'] ?? '1') === '1',
                'title' => $settings['about_cta_title'] ?? 'Ready to Start Your Banking Career?',
                'description' => $settings['about_cta_description'] ?? 'Join thousands of professionals who have transformed their careers with our comprehensive banking courses',
                'buttonText' => $settings['about_cta_button_text'] ?? 'Browse Courses',
                'buttonLink' => $settings['about_cta_button_link'] ?? '/courses',
                'button2Text' => $settings['about_cta_button2_text'] ?? 'Contact Us',
                'button2Link' => $settings['about_cta_button2_link'] ?? '/contact',
            ],
        ];

        if (isset($settings['about_features']) && !empty($settings['about_features'])) {
            $aboutData['features'] = json_decode($settings['about_features'], true) ?? [];
        }

        if (isset($settings['about_stats']) && !empty($settings['about_stats'])) {
            $aboutData['stats']['items'] = json_decode($settings['about_stats'], true) ?? [];
        }

        return Inertia::render('About', [
            'aboutData' => $aboutData
        ]);
    }

    /**
     * Get about page settings for API
     */
    public function getSettings()
    {
        $settings = SiteSetting::getAll();

        // Parse JSON fields
        $aboutData = [
            'hero' => [
                'enabled' => ($settings['about_hero_enabled'] ?? '1') === '1',
                'title' => $settings['about_hero_title'] ?? 'About BankingCoaching',
                'description' => $settings['about_hero_description'] ?? 'Empowering banking professionals with world-class education and training',
            ],
            'mission' => [
                'title' => $settings['about_mission_title'] ?? 'Our Mission',
                'description' => $settings['about_mission_description'] ?? 'To provide comprehensive, accessible, and high-quality banking education that empowers professionals to excel in their careers. We are committed to bridging the gap between theoretical knowledge and practical application in the banking industry.',
            ],
            'vision' => [
                'title' => $settings['about_vision_title'] ?? 'Our Vision',
                'description' => $settings['about_vision_description'] ?? 'To become the leading platform for banking education globally, recognized for excellence in curriculum design, expert instruction, and student success. We envision a future where every banking professional has access to world-class training.',
            ],
            'missionVisionEnabled' => ($settings['about_mission_vision_enabled'] ?? '1') === '1',
            'atAGlance' => [
                'enabled' => ($settings['about_at_a_glance_enabled'] ?? '1') === '1',
                'title' => $settings['about_at_a_glance_title'] ?? 'At a Glance',
                'content' => $settings['about_at_a_glance_content'] ?? '',
            ],
            'whyChoose' => [
                'enabled' => ($settings['about_why_choose_enabled'] ?? '1') === '1',
                'title' => $settings['about_why_choose_title'] ?? 'Why Choose BankingCoaching?',
                'description' => $settings['about_why_choose_description'] ?? 'We offer comprehensive banking education designed to help you succeed in your career',
            ],
            'features' => [],
            'stats' => [
                'enabled' => ($settings['about_stats_enabled'] ?? '1') === '1',
            ],
            'cta' => [
                'enabled' => ($settings['about_cta_enabled'] ?? '1') === '1',
                'title' => $settings['about_cta_title'] ?? 'Ready to Start Your Banking Career?',
                'description' => $settings['about_cta_description'] ?? 'Join thousands of professionals who have transformed their careers with our comprehensive banking courses',
                'buttonText' => $settings['about_cta_button_text'] ?? 'Browse Courses',
                'buttonLink' => $settings['about_cta_button_link'] ?? '/courses',
                'button2Text' => $settings['about_cta_button2_text'] ?? 'Contact Us',
                'button2Link' => $settings['about_cta_button2_link'] ?? '/contact',
            ],
        ];

        if (isset($settings['about_features']) && !empty($settings['about_features'])) {
            $aboutData['features'] = json_decode($settings['about_features'], true) ?? [];
        }

        if (isset($settings['about_stats']) && !empty($settings['about_stats'])) {
            $aboutData['stats']['items'] = json_decode($settings['about_stats'], true) ?? [];
        }

        return response()->json($aboutData);
    }
}
