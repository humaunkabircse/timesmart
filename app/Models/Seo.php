<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seo extends Model
{
    protected $fillable = [
        'seoable_id',
        'seoable_type',
        'path',
        'title',
        'keywords',
        'description',
        'og_title',
        'og_description',
        'og_image',
        'og_url',
        'og_type',
        'og_site_name',
        'twitter_card',
        'twitter_title',
        'twitter_description',
        'twitter_image',
        'twitter_site',
        'twitter_creator',
    ];

    public function seoable()
    {
        return $this->morphTo();
    }
}
