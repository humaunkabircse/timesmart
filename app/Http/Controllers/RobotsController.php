<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class RobotsController extends Controller
{
    /**
     * Generate robots.txt dynamically
     */
    public function index(): Response
    {
        $baseUrl = rtrim(url('/'), '/');

        // Force HTTPS if not local
        if (config('app.env') !== 'local') {
            $baseUrl = str_replace('http://', 'https://', $baseUrl);
        }

        $content = "User-agent: *\n";
        $content .= "Disallow:\n\n";
        $content .= "# Sitemap\n";
        $content .= "Sitemap: {$baseUrl}/sitemap.xml\n";

        return response($content, 200)
            ->header('Content-Type', 'text/plain; charset=utf-8');
    }
}
