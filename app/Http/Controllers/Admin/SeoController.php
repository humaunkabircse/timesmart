<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class SeoController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view settings', only: ['index', 'pages']),
            new Middleware('permission:edit settings', only: ['update', 'deleteOgImage', 'deleteTwitterImage', 'editPage', 'updatePage', 'deletePageSeo']),
        ];
    }

    /**
     * Get the dynamically-registered predefined pages.
     * Add index pages here and they will automatically appear in the SEO admin.
     */
    public static function getPredefinedPages(): array
    {
        return [
            '/' => 'Home Page',
            '/courses' => 'Courses Index',
            '/handnotes' => 'Handnotes Index',
            '/services' => 'Services Index',
            '/question-bank' => 'Question Bank Index',
            '/free-resources' => 'Free Resources Index',
            '/routines' => 'Routines',
            '/libraries' => 'Libraries Index',
            '/about' => 'About Us',
            '/contact' => 'Contact Us',
            '/login' => 'Login Page',
            '/register' => 'Register Page',
            '/order-check' => 'Order Check',
        ];
    }

    /**
     * Display the global SEO settings form
     */
    public function index()
    {
        $settings = SiteSetting::getAll();
        $metaCapiTokenSaved = !empty($settings['meta_capi_access_token']);
        // Never expose encrypted token to the form
        unset($settings['meta_capi_access_token']);

        return view('admin.seo.index', compact('settings', 'metaCapiTokenSaved'));
    }

    /**
     * Update global SEO settings
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            // General SEO
            'seo_site_title' => 'nullable|string|max:255',
            'seo_meta_description' => 'nullable|string|max:500',
            'seo_meta_keywords' => 'nullable|string|max:500',

            // Open Graph
            'seo_og_title' => 'nullable|string|max:255',
            'seo_og_description' => 'nullable|string|max:500',
            'seo_og_image' => 'nullable|string', // Base64 image data
            'seo_og_url' => 'nullable|url|max:500',
            'seo_og_type' => 'nullable|string|max:50',
            'seo_og_site_name' => 'nullable|string|max:255',

            // Twitter Card
            'seo_twitter_card' => 'nullable|string|max:50',
            'seo_twitter_title' => 'nullable|string|max:255',
            'seo_twitter_description' => 'nullable|string|max:500',
            'seo_twitter_image' => 'nullable|string', // Base64 image data
            'seo_twitter_site' => 'nullable|string|max:100',
            'seo_twitter_creator' => 'nullable|string|max:100',

            // Additional SEO
            'seo_author' => 'nullable|string|max:255',
            'seo_robots' => 'nullable|string|max:255',
            'seo_canonical_url' => 'nullable|url|max:500',
            'seo_google_site_verification' => 'nullable|string|max:255',
            'seo_bing_verification' => 'nullable|string|max:255',

            // Analytics / Tag Manager
            'gtm_container_id' => ['nullable', 'string', 'max:32', 'regex:/^$|^GTM-[A-Z0-9]+$/i'],
            'meta_pixel_id' => ['nullable', 'string', 'max:32', 'regex:/^$|^\\d{5,20}$/'],
            'meta_capi_access_token' => 'nullable|string|max:512',
            'meta_capi_clear_token' => 'nullable|boolean',
            'meta_capi_test_event_code' => 'nullable|string|max:100',
        ]);

        // Handle OG image (base64)
        if ($request->filled('seo_og_image') && strpos($request->seo_og_image, 'data:image') === 0) {
            $ogImagePath = $this->saveBase64Image($request->seo_og_image, 'og_image');

            if ($ogImagePath) {
                $oldOgImage = SiteSetting::getValue('seo_og_image');
                if ($oldOgImage && Storage::disk('public')->exists($oldOgImage)) {
                    Storage::disk('public')->delete($oldOgImage);
                }
                SiteSetting::setValue('seo_og_image', $ogImagePath);
            }
        } elseif ($request->filled('seo_og_image') && $request->seo_og_image === '') {
            $oldOgImage = SiteSetting::getValue('seo_og_image');
            if ($oldOgImage && Storage::disk('public')->exists($oldOgImage)) {
                Storage::disk('public')->delete($oldOgImage);
            }
            SiteSetting::setValue('seo_og_image', null);
        }

        // Handle Twitter image (base64)
        if ($request->filled('seo_twitter_image') && strpos($request->seo_twitter_image, 'data:image') === 0) {
            $twitterImagePath = $this->saveBase64Image($request->seo_twitter_image, 'twitter_image');

            if ($twitterImagePath) {
                $oldTwitterImage = SiteSetting::getValue('seo_twitter_image');
                if ($oldTwitterImage && Storage::disk('public')->exists($oldTwitterImage)) {
                    Storage::disk('public')->delete($oldTwitterImage);
                }
                SiteSetting::setValue('seo_twitter_image', $twitterImagePath);
            }
        } elseif ($request->filled('seo_twitter_image') && $request->seo_twitter_image === '') {
            $oldTwitterImage = SiteSetting::getValue('seo_twitter_image');
            if ($oldTwitterImage && Storage::disk('public')->exists($oldTwitterImage)) {
                Storage::disk('public')->delete($oldTwitterImage);
            }
            SiteSetting::setValue('seo_twitter_image', null);
        }

        // Analytics settings (token encrypted; empty GTM/Pixel clears)
        $gtmId = isset($validated['gtm_container_id']) ? trim((string) $validated['gtm_container_id']) : '';
        SiteSetting::setValue('gtm_container_id', $gtmId !== '' ? strtoupper($gtmId) : null);

        $pixelId = isset($validated['meta_pixel_id']) ? trim((string) $validated['meta_pixel_id']) : '';
        SiteSetting::setValue('meta_pixel_id', $pixelId !== '' ? $pixelId : null);

        $testCode = isset($validated['meta_capi_test_event_code'])
            ? trim((string) $validated['meta_capi_test_event_code'])
            : '';
        SiteSetting::setValue('meta_capi_test_event_code', $testCode !== '' ? $testCode : null);

        if ($request->boolean('meta_capi_clear_token')) {
            SiteSetting::setValue('meta_capi_access_token', null);
        } elseif ($request->filled('meta_capi_access_token')) {
            $token = trim((string) $request->input('meta_capi_access_token'));
            if ($token !== '') {
                SiteSetting::setValue('meta_capi_access_token', encrypt($token));
            }
        }

        // Update other SEO settings
        $skipKeys = [
            'seo_og_image',
            'seo_twitter_image',
            'gtm_container_id',
            'meta_pixel_id',
            'meta_capi_access_token',
            'meta_capi_clear_token',
            'meta_capi_test_event_code',
        ];
        foreach ($validated as $key => $value) {
            if (!in_array($key, $skipKeys, true) && $value !== null) {
                SiteSetting::setValue($key, $value);
            }
        }

        return redirect()->route('admin.seo.index')->with('success', 'SEO settings updated successfully');
    }

    /**
     * Delete global OG image
     */
    public function deleteOgImage()
    {
        $oldOgImage = SiteSetting::getValue('seo_og_image');
        if ($oldOgImage && Storage::disk('public')->exists($oldOgImage)) {
            Storage::disk('public')->delete($oldOgImage);
        }
        SiteSetting::setValue('seo_og_image', null);
        return back()->with('success', 'OG image deleted successfully');
    }

    /**
     * Delete global Twitter image
     */
    public function deleteTwitterImage()
    {
        $oldTwitterImage = SiteSetting::getValue('seo_twitter_image');
        if ($oldTwitterImage && Storage::disk('public')->exists($oldTwitterImage)) {
            Storage::disk('public')->delete($oldTwitterImage);
        }
        SiteSetting::setValue('seo_twitter_image', null);
        return back()->with('success', 'Twitter image deleted successfully');
    }

    /**
     * List predefined pages for per-page SEO management.
     * The list is pulled from getPredefinedPages() - just add new entries there.
     */
    public function pages()
    {
        $predefinedPages = self::getPredefinedPages();
        $existingSeos = \App\Models\Seo::whereNotNull('path')->get()->keyBy('path');

        return view('admin.seo.pages', compact('predefinedPages', 'existingSeos'));
    }

    public function editPage(Request $request)
    {
        $path = $request->query('path');
        if (!$path) {
            return redirect()->route('admin.seo.pages')->with('error', 'Path is required');
        }

        $predefinedPages = self::getPredefinedPages();
        $pageName = $predefinedPages[$path] ?? $path;

        $seo = \App\Models\Seo::firstOrNew(['path' => $path]);
        return view('admin.seo.edit_page', compact('seo', 'path', 'pageName'));
    }

    public function updatePage(Request $request)
    {
        $validated = $request->validate([
            'path' => 'required|string',
            'title' => 'nullable|string|max:255',
            'keywords' => 'nullable|string|max:500',
            'description' => 'nullable|string|max:500',
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string|max:500',
            'og_image_data' => 'nullable|string', // Base64
            'og_url' => 'nullable|url|max:500',
            'og_type' => 'nullable|string|max:50',
            'og_site_name' => 'nullable|string|max:255',
            'twitter_card' => 'nullable|string|max:50',
            'twitter_title' => 'nullable|string|max:255',
            'twitter_description' => 'nullable|string|max:500',
            'twitter_image_data' => 'nullable|string', // Base64
            'twitter_site' => 'nullable|string|max:100',
            'twitter_creator' => 'nullable|string|max:100',
        ]);

        $seo = \App\Models\Seo::firstOrNew(['path' => $request->path]);

        // Fill scalar fields (exclude image data fields which are handled separately)
        $seo->fill(array_diff_key($validated, array_flip(['og_image_data', 'twitter_image_data'])));

        // Handle OG image (base64)
        if ($request->filled('og_image_data') && strpos($request->og_image_data, 'data:image') === 0) {
            $ogImagePath = $this->saveBase64Image($request->og_image_data, 'og_image_page');
            if ($ogImagePath) {
                if ($seo->og_image && Storage::disk('public')->exists($seo->og_image)) {
                    Storage::disk('public')->delete($seo->og_image);
                }
                $seo->og_image = $ogImagePath;
            }
        }

        // Handle Twitter image (base64)
        if ($request->filled('twitter_image_data') && strpos($request->twitter_image_data, 'data:image') === 0) {
            $twitterImagePath = $this->saveBase64Image($request->twitter_image_data, 'twitter_image_page');
            if ($twitterImagePath) {
                if ($seo->twitter_image && Storage::disk('public')->exists($seo->twitter_image)) {
                    Storage::disk('public')->delete($seo->twitter_image);
                }
                $seo->twitter_image = $twitterImagePath;
            }
        }

        $seo->save();

        return redirect()->route('admin.seo.pages')->with('success', 'Page SEO updated successfully');
    }

    public function deletePageSeo(\App\Models\Seo $seo)
    {
        if ($seo->og_image && Storage::disk('public')->exists($seo->og_image)) {
            Storage::disk('public')->delete($seo->og_image);
        }
        if ($seo->twitter_image && Storage::disk('public')->exists($seo->twitter_image)) {
            Storage::disk('public')->delete($seo->twitter_image);
        }
        $seo->delete();

        return redirect()->route('admin.seo.pages')->with('success', 'Page SEO deleted successfully');
    }

    public function deletePageOgImage(\App\Models\Seo $seo)
    {
        if ($seo->og_image && Storage::disk('public')->exists($seo->og_image)) {
            Storage::disk('public')->delete($seo->og_image);
        }
        $seo->og_image = null;
        $seo->save();

        return back()->with('success', 'OG image deleted successfully');
    }

    public function deletePageTwitterImage(\App\Models\Seo $seo)
    {
        if ($seo->twitter_image && Storage::disk('public')->exists($seo->twitter_image)) {
            Storage::disk('public')->delete($seo->twitter_image);
        }
        $seo->twitter_image = null;
        $seo->save();

        return back()->with('success', 'Twitter image deleted successfully');
    }

    /**
     * Save base64 image to storage, optimized & compressed.
     */
    private function saveBase64Image($base64Data, $prefix = 'image')
    {
        try {
            if (preg_match('/^data:image\/(\w+);base64,/', $base64Data, $matches)) {
                $imageType = strtolower($matches[1]);
                $imageData = base64_decode(substr($base64Data, strpos($base64Data, ',') + 1));

                if (!in_array($imageType, ['jpeg', 'jpg', 'png', 'gif', 'webp'])) {
                    return null;
                }

                // Always save as webp for best compression
                $filename = $prefix . '_' . time() . '_' . uniqid() . '.webp';
                $path = 'seo/' . $filename;

                // Use GD to convert and compress
                if (function_exists('imagecreatefromstring')) {
                    $image = imagecreatefromstring($imageData);
                    if ($image !== false) {
                        ob_start();
                        imagewebp($image, null, 80); // 80% quality = good compression
                        $webpData = ob_get_clean();
                        imagedestroy($image);
                        Storage::disk('public')->put($path, $webpData);
                        return $path;
                    }
                }

                // Fallback: save original data
                $filename = $prefix . '_' . time() . '_' . uniqid() . '.' . $imageType;
                $path = 'seo/' . $filename;
                Storage::disk('public')->put($path, $imageData);
                return $path;
            }

            return null;
        } catch (\Exception $e) {
            \Log::error('Error saving base64 image: ' . $e->getMessage());
            return null;
        }
    }
}
