<?php

namespace App\Traits;

use App\Models\Seo;

trait Seoable
{
    /**
     * Get the model's SEO settings.
     */
    public function seo()
    {
        return $this->morphOne(Seo::class, 'seoable');
    }

    /**
     * Update or create SEO settings for the model.
     */
    public function updateSeo(array $data)
    {
        $seoData = [
            'title' => $data['seo_title'] ?? null,
            'description' => $data['seo_description'] ?? null,
            'keywords' => $data['seo_keywords'] ?? null,
            'og_title' => $data['og_title'] ?? null,
            'og_description' => $data['og_description'] ?? null,
            'twitter_title' => $data['twitter_title'] ?? null,
            'twitter_description' => $data['twitter_description'] ?? null,
        ];

        // Handle images
        if (isset($data['og_image'])) {
            $seoData['og_image'] = $data['og_image'];
        }
        if (isset($data['twitter_image'])) {
            $seoData['twitter_image'] = $data['twitter_image'];
        }

        if ($this->seo) {
            $this->seo->update($seoData);
        } else {
            $this->seo()->create($seoData);
        }
    }
}
