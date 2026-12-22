<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        'platform',
        'label',
        'value',
        'message',
        'icon',
        'color',
        'order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    /**
     * Get active contacts ordered by order
     */
    public static function getActive()
    {
        return static::where('is_active', true)
            ->orderBy('order')
            ->get();
    }

    /**
     * Get contacts grouped by platform
     */
    public static function getGroupedByPlatform()
    {
        $contacts = static::getActive();
        $grouped = [];

        foreach ($contacts as $contact) {
            if (!isset($grouped[$contact->platform])) {
                $grouped[$contact->platform] = [];
            }
            $grouped[$contact->platform][] = [
                'label' => $contact->label,
                'value' => $contact->value,
                'message' => $contact->message,
            ];
        }

        return $grouped;
    }
}
