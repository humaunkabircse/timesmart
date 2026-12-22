<?php

namespace App\Http\Middleware;

use App\Support\StudentNavigation;
use Illuminate\Http\Request;
use Inertia\Middleware;
use Tighten\Ziggy\Ziggy;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Set the root template that should be used on the first Inertia page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     */
    public function rootView(Request $request): string
    {
        // Use admin template for admin routes
        if ($request->routeIs('admin.*')) {
            return 'admin-app';
        }

        return parent::rootView($request);
    }

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        // Get site settings for SEO
        $siteSettings = \App\Models\SiteSetting::getAll();
        $brandName = \App\Models\SiteSetting::resolveBrandName($siteSettings);
        $siteName = \App\Models\SiteSetting::resolveSiteName($siteSettings);
        $seoSiteTitle = filled(trim((string) ($siteSettings['seo_site_title'] ?? '')))
            ? trim((string) $siteSettings['seo_site_title'])
            : $brandName;
        $logoUrl = \App\Models\SiteSetting::resolveAssetUrl($siteSettings['logo'] ?? null);
        $logoDarkUrl = \App\Models\SiteSetting::resolveAssetUrl($siteSettings['logo_dark'] ?? null);

        // Fetch Dynamic SEO Data
        $seoData = null;
        $path = $request->getPathInfo();

        // 1. Try to find SEO by path (for index pages like /courses, /about, etc.)
        $seoData = \App\Models\Seo::where('path', $path)->first();

        // 2. If not found by path, try to find by model (if any model is bound to the route)
        if (!$seoData) {
            $route = $request->route();
            if ($route) {
                foreach ($route->parameters() as $parameter) {
                    if (is_object($parameter) && method_exists($parameter, 'seo')) {
                        $seoData = $parameter->seo;
                        break;
                    }
                }
            }
        }

        $ogSiteName = ($seoData && filled(trim((string) $seoData->og_site_name)))
            ? trim((string) $seoData->og_site_name)
            : $brandName;

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $request->user() ? [
                    'id' => $request->user()->id,
                    'name' => $request->user()->name,
                    'email' => $request->user()->email,
                    'role' => $request->user()->role,
                    'isAdmin' => $request->user()->isAdmin(),
                    'isStudent' => $request->user()->isStudent(),
                ] : null,
            ],
            'seo' => [
                'title' => ($seoData && $seoData->title) ? $seoData->title : ($siteSettings['seo_site_title'] ?? $brandName),
                'keywords' => ($seoData && $seoData->keywords) ? $seoData->keywords : ($siteSettings['seo_meta_keywords'] ?? null),
                'description' => ($seoData && $seoData->description) ? $seoData->description : ($siteSettings['seo_meta_description'] ?? null),
                'og_title' => ($seoData && $seoData->og_title) ? $seoData->og_title : ($siteSettings['seo_og_title'] ?? ($seoData->title ?? ($siteSettings['seo_site_title'] ?? null))),
                'og_description' => ($seoData && $seoData->og_description) ? $seoData->og_description : ($siteSettings['seo_og_description'] ?? ($seoData->description ?? ($siteSettings['seo_meta_description'] ?? null))),
                'og_image' => ($seoData && $seoData->og_image) ? asset('storage/' . $seoData->og_image) : (isset($siteSettings['seo_og_image']) ? asset('storage/' . $siteSettings['seo_og_image']) : null),
                'og_url' => ($seoData && $seoData->og_url) ? $seoData->og_url : ($siteSettings['seo_og_url'] ?? $request->url()),
                'og_type' => ($seoData && $seoData->og_type) ? $seoData->og_type : ($siteSettings['seo_og_type'] ?? 'website'),
                'og_site_name' => $ogSiteName,
                'twitter_card' => ($seoData && $seoData->twitter_card) ? $seoData->twitter_card : ($siteSettings['seo_twitter_card'] ?? 'summary_large_image'),
                'twitter_title' => ($seoData && $seoData->twitter_title) ? $seoData->twitter_title : ($siteSettings['seo_twitter_title'] ?? ($seoData->og_title ?? ($siteSettings['seo_og_title'] ?? ($seoData->title ?? ($siteSettings['seo_site_title'] ?? null))))),
                'twitter_description' => ($seoData && $seoData->twitter_description) ? $seoData->twitter_description : ($siteSettings['seo_twitter_description'] ?? ($seoData->og_description ?? ($siteSettings['seo_og_description'] ?? ($seoData->description ?? ($siteSettings['seo_meta_description'] ?? null))))),
                'twitter_image' => ($seoData && $seoData->twitter_image) ? asset('storage/' . $seoData->twitter_image) : (isset($siteSettings['seo_twitter_image']) ? asset('storage/' . $siteSettings['seo_twitter_image']) : null),
                'twitter_site' => ($seoData && $seoData->twitter_site) ? $seoData->twitter_site : ($siteSettings['seo_twitter_site'] ?? null),
                'twitter_creator' => ($seoData && $seoData->twitter_creator) ? $seoData->twitter_creator : ($siteSettings['seo_twitter_creator'] ?? null),
            ],
            'seoSiteTitle' => $seoSiteTitle,
            'siteName' => $siteName,
            'brandName' => $brandName,
            'logo' => $logoUrl,
            'logoDark' => $logoDarkUrl,
            'studentNav' => function () use ($request) {
                $user = $request->user();

                if (!$user || !$user->isStudent() || !$request->routeIs('student.*')) {
                    return StudentNavigation::none();
                }

                return StudentNavigation::for($user);
            },
            'ziggy' => fn() => [
                ...(new Ziggy)->toArray(),
                'location' => $request->url(),
            ],
        ];
    }
}
