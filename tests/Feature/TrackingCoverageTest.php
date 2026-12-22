<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class TrackingCoverageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        SiteSetting::setValue('gtm_container_id', 'GTM-ABC1234');
    }

    #[Test]
    public function public_blade_pages_load_gtm_and_report_the_initial_page_view(): void
    {
        foreach (['/login', '/register', '/forgot-password'] as $url) {
            $response = $this->get($url);

            $response->assertOk();
            $response->assertSee('googletagmanager.com/gtm.js', false);
            $response->assertSee('GTM-ABC1234', false);
            $response->assertSee('googletagmanager.com/ns.html?id=GTM-ABC1234', false);
            $response->assertSee('page_view_initial', false);
        }
    }

    #[Test]
    public function not_found_page_loads_gtm(): void
    {
        $response = $this->get('/this-page-does-not-exist-' . uniqid());

        $response->assertNotFound();
        $response->assertSee('googletagmanager.com/gtm.js', false);
        $response->assertSee('page_view_initial', false);
    }

    #[Test]
    public function inertia_root_loads_gtm_but_leaves_the_initial_page_view_to_the_spa(): void
    {
        $html = view('partials.tracking-scripts', ['skipInitialPageView' => true])->render();

        $this->assertStringContainsString('googletagmanager.com/gtm.js', $html);
        $this->assertStringNotContainsString('page_view_initial', $html);
    }

    #[Test]
    public function tracking_is_omitted_when_no_container_is_configured(): void
    {
        SiteSetting::setValue('gtm_container_id', null);

        $this->get('/login')
            ->assertOk()
            ->assertDontSee('googletagmanager.com', false);
    }

    #[Test]
    public function admin_layouts_do_not_include_tracking(): void
    {
        foreach (['layouts/admin.blade.php', 'admin-app.blade.php'] as $view) {
            $contents = file_get_contents(resource_path('views/' . $view));

            $this->assertStringNotContainsString('tracking-scripts', $contents);
            $this->assertStringNotContainsString('tracking-noscript', $contents);
        }
    }
}
