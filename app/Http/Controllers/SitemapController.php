<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Page;
use App\Models\Handnote;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * Generate XML sitemap for search engines
     */
    public function index(): Response
    {
        $urls = [];

        // Get base URL and force HTTPS if not local
        $baseUrl = rtrim(url('/'), '/');
        if (config('app.env') !== 'local') {
            $baseUrl = str_replace('http://', 'https://', $baseUrl);
        }

        // Static pages with high priority
        $staticPages = [
            ['url' => $baseUrl, 'priority' => '1.0', 'changefreq' => 'daily'],
            ['url' => $baseUrl . '/about', 'priority' => '0.8', 'changefreq' => 'monthly'],
            ['url' => $baseUrl . '/contact', 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['url' => $baseUrl . '/courses', 'priority' => '0.9', 'changefreq' => 'weekly'],
            ['url' => $baseUrl . '/free-resources', 'priority' => '0.9', 'changefreq' => 'weekly'],
        ];

        foreach ($staticPages as $page) {
            $urls[] = [
                'loc' => $page['url'],
                'lastmod' => now()->toAtomString(),
                'changefreq' => $page['changefreq'],
                'priority' => $page['priority'],
            ];
        }

        // Dynamic pages
        $pages = Page::where('is_active', true)->get();
        foreach ($pages as $page) {
            $urls[] = [
                'loc' => $baseUrl . '/' . $page->slug,
                'lastmod' => $page->updated_at->toAtomString(),
                'changefreq' => 'monthly',
                'priority' => '0.7',
            ];
        }

        // Active courses
        $courses = Course::where('is_active', true)->get();
        foreach ($courses as $course) {
            $urls[] = [
                'loc' => $baseUrl . '/courses/' . $course->id,
                'lastmod' => $course->updated_at->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ];
        }

        // Handnotes (new system)
        $handnotes = Handnote::where('is_active', true)->get();
        foreach ($handnotes as $handnote) {
            $urls[] = [
                'loc' => $baseUrl . '/handnotes/' . $handnote->id,
                'lastmod' => $handnote->updated_at->toAtomString(),
                'changefreq' => 'weekly',
                'priority' => '0.8',
            ];
        }

        // Handnotes listing page
        $urls[] = [
            'loc' => $baseUrl . '/handnotes',
            'lastmod' => now()->toAtomString(),
            'changefreq' => 'weekly',
            'priority' => '0.8',
        ];

        // Generate XML
        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

        foreach ($urls as $url) {
            $xml .= "  <url>\n";
            $xml .= "    <loc>" . htmlspecialchars($url['loc']) . "</loc>\n";
            $xml .= "    <lastmod>" . htmlspecialchars($url['lastmod']) . "</lastmod>\n";
            $xml .= "    <changefreq>" . htmlspecialchars($url['changefreq']) . "</changefreq>\n";
            $xml .= "    <priority>" . htmlspecialchars($url['priority']) . "</priority>\n";
            $xml .= "  </url>\n";
        }

        $xml .= '</urlset>';

        return response($xml, 200)
            ->header('Content-Type', 'application/xml; charset=utf-8');
    }
}
