<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class YouTubeService
{
    /**
     * Get video details from YouTube using oEmbed (No API key required)
     * 
     * @param string $videoId YouTube video ID or URL
     * @return array|null Video details or null if failed
     */
    public static function getVideoDetails($videoId)
    {
        // Try oEmbed first (no API key needed)
        $oEmbedData = self::getVideoDetailsViaOEmbed($videoId);
        
        if ($oEmbedData) {
            return $oEmbedData;
        }
        
        // Fallback to API v3 if API key is configured
        $apiKey = env('YOUTUBE_API_KEY');
        
        if ($apiKey) {
            return self::getVideoDetailsViaAPI($videoId, $apiKey);
        }

        return null;
    }

    /**
     * Get video details using YouTube page scraping (Free, no API key required)
     * 
     * @param string $videoId YouTube video ID or URL
     * @return array|null Video details or null if failed
     */
    public static function getVideoDetailsViaOEmbed($videoId)
    {
        try {
            // Convert video ID to URL if needed
            $videoUrl = self::convertVideoIdToUrl($videoId);
            
            // First try oEmbed for basic info
            $oEmbedResponse = Http::timeout(10)->get('https://www.youtube.com/oembed', [
                'url' => $videoUrl,
                'format' => 'json'
            ]);

            $title = null;
            $thumbnail = null;
            $author = null;
            
            if ($oEmbedResponse->successful()) {
                $oEmbedData = $oEmbedResponse->json();
                $title = $oEmbedData['title'] ?? null;
                $thumbnail = $oEmbedData['thumbnail_url'] ?? null;
                $author = $oEmbedData['author_name'] ?? null;
            }
            
            // Now scrape YouTube page for duration and views
            $pageData = self::scrapeYouTubePage($videoId);
            
            return [
                'title' => $title ?: $pageData['title'] ?? null,
                'description' => $pageData['description'] ?? null,
                'duration' => $pageData['duration'] ?? null,
                'views' => $pageData['views'] ?? null,
                'thumbnail' => $thumbnail ?: $pageData['thumbnail'] ?? null,
                'author' => $author ?: $pageData['author'] ?? null,
            ];
        } catch (\Exception $e) {
            Log::error('YouTube fetch error: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Scrape YouTube page to extract video metadata
     * 
     * @param string $videoId YouTube video ID or URL
     * @return array Video metadata
     */
    private static function scrapeYouTubePage($videoId)
    {
        try {
            // Convert video ID to URL if needed
            $videoUrl = self::convertVideoIdToUrl($videoId);
            
            // Fetch YouTube page with proper user agent
            $response = Http::timeout(15)
                ->withHeaders([
                    'User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/91.0.4472.124 Safari/537.36',
                    'Accept' => 'text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
                    'Accept-Language' => 'en-US,en;q=0.5',
                ])
                ->get($videoUrl);

            if (!$response->successful()) {
                return [];
            }

            $html = $response->body();
            $data = [];

            // Extract title from meta tags or JSON-LD
            if (preg_match('/<meta\s+property="og:title"\s+content="([^"]+)"/', $html, $matches)) {
                $data['title'] = html_entity_decode($matches[1], ENT_QUOTES, 'UTF-8');
            }

            // Extract description from meta tags
            if (preg_match('/<meta\s+name="description"\s+content="([^"]+)"/', $html, $matches)) {
                $data['description'] = html_entity_decode($matches[1], ENT_QUOTES, 'UTF-8');
            }

            // Extract thumbnail
            if (preg_match('/<meta\s+property="og:image"\s+content="([^"]+)"/', $html, $matches)) {
                $data['thumbnail'] = $matches[1];
            }

            // Extract author/channel name
            if (preg_match('/<link\s+itemprop="name"\s+content="([^"]+)"/', $html, $matches)) {
                $data['author'] = html_entity_decode($matches[1], ENT_QUOTES, 'UTF-8');
            }

            // Extract duration from JSON-LD structured data
            if (preg_match('/"duration":"PT(\d+H)?(\d+M)?(\d+S)?"/', $html, $matches)) {
                $durationStr = $matches[0];
                $data['duration'] = self::parseDurationFromISO($durationStr);
            }

            // Alternative: Extract duration from ytInitialPlayerResponse
            if (preg_match('/"lengthSeconds":"(\d+)"/', $html, $matches)) {
                $seconds = (int)$matches[1];
                $data['duration'] = self::formatSecondsToDuration($seconds);
            }

            // Extract view count from ytInitialPlayerResponse or watch-view-count
            if (preg_match('/"viewCount":"(\d+)"/', $html, $matches)) {
                $viewCount = (int)$matches[1];
                $data['views'] = number_format($viewCount);
            }

            // Alternative: Extract from watch-view-count class
            if (preg_match('/<div[^>]*class="[^"]*watch-view-count[^"]*"[^>]*>([^<]+)</', $html, $matches)) {
                $viewsText = trim(strip_tags($matches[1]));
                // Extract numbers from text like "1,234,567 views"
                if (preg_match('/([\d,]+)/', $viewsText, $viewMatches)) {
                    $data['views'] = $viewMatches[1];
                }
            }

            // Try to extract from ytInitialData JSON
            if (preg_match('/var ytInitialData = ({.+?});/', $html, $matches)) {
                $jsonData = json_decode($matches[1], true);
                if ($jsonData) {
                    // Navigate through the JSON structure to find view count
                    $views = self::extractViewsFromJson($jsonData);
                    if ($views && !isset($data['views'])) {
                        $data['views'] = number_format($views);
                    }
                }
            }

            return $data;
        } catch (\Exception $e) {
            Log::error('YouTube page scraping error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Parse ISO 8601 duration format (PT15M30S) to readable format
     */
    private static function parseDurationFromISO($isoDuration)
    {
        if (preg_match('/PT(?:(\d+)H)?(?:(\d+)M)?(?:(\d+)S)?/', $isoDuration, $matches)) {
            $hours = isset($matches[1]) ? (int)$matches[1] : 0;
            $minutes = isset($matches[2]) ? (int)$matches[2] : 0;
            $seconds = isset($matches[3]) ? (int)$matches[3] : 0;

            if ($hours > 0) {
                return sprintf('%d:%02d:%02d', $hours, $minutes, $seconds);
            }
            return sprintf('%d:%02d', $minutes, $seconds);
        }
        return null;
    }

    /**
     * Format seconds to duration string
     */
    private static function formatSecondsToDuration($seconds)
    {
        $hours = floor($seconds / 3600);
        $minutes = floor(($seconds % 3600) / 60);
        $secs = $seconds % 60;

        if ($hours > 0) {
            return sprintf('%d:%02d:%02d', $hours, $minutes, $secs);
        }
        return sprintf('%d:%02d', $minutes, $secs);
    }

    /**
     * Extract view count from YouTube JSON data structure
     */
    private static function extractViewsFromJson($data, $depth = 0)
    {
        if ($depth > 10) {
            return null; // Prevent infinite recursion
        }

        if (is_array($data)) {
            foreach ($data as $key => $value) {
                // Look for viewCount key
                if ($key === 'viewCount' && is_numeric($value)) {
                    return (int)$value;
                }
                
                // Look for videoDetails with viewCount
                if (is_array($value) && isset($value['viewCount']) && is_numeric($value['viewCount'])) {
                    return (int)$value['viewCount'];
                }

                // Recursively search
                if (is_array($value) || is_object($value)) {
                    $result = self::extractViewsFromJson($value, $depth + 1);
                    if ($result !== null) {
                        return $result;
                    }
                }
            }
        } elseif (is_object($data)) {
            return self::extractViewsFromJson((array)$data, $depth);
        }

        return null;
    }

    /**
     * Get video details using YouTube Data API v3 (Requires API key)
     * 
     * @param string $videoId YouTube video ID
     * @param string $apiKey YouTube API key
     * @return array|null Video details or null if failed
     */
    private static function getVideoDetailsViaAPI($videoId, $apiKey)
    {
        try {
            $response = Http::get('https://www.googleapis.com/youtube/v3/videos', [
                'id' => $videoId,
                'part' => 'snippet,contentDetails,statistics',
                'key' => $apiKey,
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['items']) && count($data['items']) > 0) {
                    $video = $data['items'][0];
                    
                    return [
                        'title' => $video['snippet']['title'] ?? null,
                        'description' => $video['snippet']['description'] ?? null,
                        'duration' => self::formatDuration($video['contentDetails']['duration'] ?? null),
                        'views' => self::formatViews($video['statistics']['viewCount'] ?? null),
                        'thumbnail' => $video['snippet']['thumbnails']['high']['url'] ?? null,
                    ];
                }
            }
        } catch (\Exception $e) {
            Log::error('YouTube API error: ' . $e->getMessage());
        }

        return null;
    }

    /**
     * Convert video ID to YouTube URL
     * 
     * @param string $videoId Video ID or URL
     * @return string YouTube URL
     */
    private static function convertVideoIdToUrl($videoId)
    {
        // If it's already a URL, return as is
        if (str_contains($videoId, 'youtube.com') || str_contains($videoId, 'youtu.be')) {
            return $videoId;
        }
        
        // Otherwise, assume it's a video ID and convert to URL
        return "https://www.youtube.com/watch?v=" . $videoId;
    }

    /**
     * Format ISO 8601 duration to readable format (e.g., PT15M30S -> 15:30)
     */
    private static function formatDuration($isoDuration)
    {
        if (!$isoDuration) {
            return null;
        }

        $duration = new \DateInterval($isoDuration);
        $hours = $duration->h;
        $minutes = $duration->i;
        $seconds = $duration->s;

        if ($hours > 0) {
            return sprintf('%d:%02d:%02d', $hours, $minutes, $seconds);
        }

        return sprintf('%d:%02d', $minutes, $seconds);
    }

    /**
     * Format view count with commas
     */
    private static function formatViews($viewCount)
    {
        if (!$viewCount) {
            return null;
        }

        return number_format((int) $viewCount);
    }
}

