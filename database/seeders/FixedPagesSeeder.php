<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Page;

class FixedPagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fixedPages = [
            [
                'title' => 'Terms and Conditions',
                'slug' => 'terms-and-conditions',
                'content' => '<h2>Terms and Conditions</h2><p>Please update the terms and conditions content here.</p>',
                'meta_title' => 'Terms and Conditions',
                'meta_description' => 'Read our terms and conditions',
                'order' => 1,
                'is_active' => true,
                'show_in_footer' => true,
                'page_type' => 'fixed',
            ],
            [
                'title' => 'Privacy Policy',
                'slug' => 'privacy-policy',
                'content' => '<h2>Privacy Policy</h2><p>Please update the privacy policy content here.</p>',
                'meta_title' => 'Privacy Policy',
                'meta_description' => 'Read our privacy policy',
                'order' => 2,
                'is_active' => true,
                'show_in_footer' => true,
                'page_type' => 'fixed',
            ],
            [
                'title' => 'Refund Policy',
                'slug' => 'refund-policy',
                'content' => '<h2>Refund Policy</h2><p>Please update the refund policy content here.</p>',
                'meta_title' => 'Refund Policy',
                'meta_description' => 'Read our refund policy',
                'order' => 3,
                'is_active' => true,
                'show_in_footer' => true,
                'page_type' => 'fixed',
            ],
        ];

        foreach ($fixedPages as $pageData) {
            Page::updateOrCreate(
                ['slug' => $pageData['slug']],
                $pageData
            );
        }
    }
}
