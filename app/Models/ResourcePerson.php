<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ResourcePerson extends Model
{
    protected $fillable = [
        'name',
        'designation',
        'company',
        'short_description',
        'image',
        'order',
        'status',
    ];

    protected $casts = [
        'order' => 'integer',
        'status' => 'boolean',
    ];
}
