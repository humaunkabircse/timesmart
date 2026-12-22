<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;
use App\Traits\Seoable;

class Service extends Model
{
    use Seoable;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'short_description',
        'price',
        'image',
        'order',
        'is_active',
        'show_description',
        'requires_payment',
        'requires_courier_charge',
        'instructions',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'order' => 'integer',
        'is_active' => 'boolean',
        'requires_payment' => 'boolean',
        'requires_courier_charge' => 'boolean',
    ];

    public function fields(): HasMany
    {
        return $this->hasMany(ServiceField::class)->orderBy('order');
    }

    public function fileRequirements(): HasMany
    {
        return $this->hasMany(ServiceFileRequirement::class)->orderBy('order');
    }

    public function requests(): HasMany
    {
        return $this->hasMany(ServiceRequest::class);
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($service) {
            if (empty($service->slug)) {
                $service->slug = Str::slug($service->name);
            }
        });
    }
}

