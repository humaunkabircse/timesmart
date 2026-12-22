<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class SiteSettingController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view settings', only: ['index']),
            new Middleware('permission:edit settings', only: ['update']),
        ];
    }
    /**
     * Display the site settings form
     */
    public function index()
    {
        $settings = SiteSetting::getAll();
        return view('admin.site-settings.index', compact('settings'));
    }

    /**
     * Update site settings
     */
    public function update(Request $request)
    {
        // Handle boolean checkboxes for blinking FIRST - normalize array values to strings
        $blinkFields = [
            'address_bar_entry_facebook_blink',
            'address_bar_entry_twitter_blink',
            'address_bar_entry_linkedin_blink',
            'address_bar_entry_instagram_blink',
            'address_bar_entry_youtube_blink',
            'address_bar_entry_pinterest_blink',
            'address_bar_entry_phone_blink',
            'address_bar_entry_email_blink',
            'address_bar_entry_address_blink',
            'address_bar_entry_social_blink',
        ];

        // Normalize blink fields BEFORE validation (when both hidden input and checkbox have same name, Laravel returns array)
        // Check if Address Bar form is being submitted
        $addressBarFields = ['address_bar_background', 'address_bar_font_size'];
        $isAddressBarForm = $request->hasAny($addressBarFields) ||
            $request->hasAny($blinkFields) ||
            array_key_exists('address_bar_background', $request->all()) ||
            array_key_exists('address_bar_font_size', $request->all());

        if ($isAddressBarForm) {
            foreach ($blinkFields as $field) {
                // Get raw input value (could be array, string, or null)
                $value = $request->input($field);

                // Normalize: handle array case (when checkbox is checked, both hidden and checkbox are sent)
                // When unchecked, only hidden input is sent as string "0"
                if ($value === null) {
                    $normalizedValue = '0'; // Default to unchecked if not present
                } elseif (is_array($value)) {
                    // Array means checkbox was checked (both '0' and '1' present)
                    $normalizedValue = in_array('1', $value) ? '1' : '0';
                } else {
                    // String value: '1' if checked, '0' if unchecked
                    $normalizedValue = ($value == '1' || $value === '1') ? '1' : '0';
                }

                // Replace in request so validation receives normalized string value
                $request->merge([$field => $normalizedValue]);
            }
        }

        $validated = $request->validate([
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:255',
            'phone_2' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            // Footer settings
            'site_name' => 'nullable|string|max:255',
            'site_tagline' => 'nullable|string|max:255',
            'footer_description' => 'nullable|string|max:1000',
            'trade_license_number' => 'nullable|string|max:255',
            'dbid' => 'nullable|string|max:255',
            'footer_copyright' => 'nullable|string|max:255',
            // Footer contact settings
            'footer_phone' => 'nullable|string|max:255',
            'footer_email' => 'nullable|email|max:255',
            'footer_address' => 'nullable|string|max:500',
            // Logo and favicon
            'logo' => 'nullable|string',
            'logo_dark' => 'nullable|string',
            'logo_sm' => 'nullable|string',
            'favicon' => 'nullable|string',
            // Address bar customization
            'address_bar_background' => 'nullable|string|max:7|regex:/^#[0-9A-Fa-f]{6}$/',
            'address_bar_font_size' => 'nullable|integer|min:10|max:24',
            // Entry backgrounds (can be empty for transparent or valid hex color)
            'address_bar_entry_facebook_bg' => ['nullable', 'string', 'max:7', 'regex:/^$|^#[0-9A-Fa-f]{6}$/'],
            'address_bar_entry_twitter_bg' => ['nullable', 'string', 'max:7', 'regex:/^$|^#[0-9A-Fa-f]{6}$/'],
            'address_bar_entry_linkedin_bg' => ['nullable', 'string', 'max:7', 'regex:/^$|^#[0-9A-Fa-f]{6}$/'],
            'address_bar_entry_instagram_bg' => ['nullable', 'string', 'max:7', 'regex:/^$|^#[0-9A-Fa-f]{6}$/'],
            'address_bar_entry_youtube_bg' => ['nullable', 'string', 'max:7', 'regex:/^$|^#[0-9A-Fa-f]{6}$/'],
            'address_bar_entry_pinterest_bg' => ['nullable', 'string', 'max:7', 'regex:/^$|^#[0-9A-Fa-f]{6}$/'],
            'address_bar_entry_phone_bg' => ['nullable', 'string', 'max:7', 'regex:/^$|^#[0-9A-Fa-f]{6}$/'],
            'address_bar_entry_email_bg' => ['nullable', 'string', 'max:7', 'regex:/^$|^#[0-9A-Fa-f]{6}$/'],
            'address_bar_entry_address_bg' => ['nullable', 'string', 'max:7', 'regex:/^$|^#[0-9A-Fa-f]{6}$/'],
            'address_bar_entry_social_bg' => ['nullable', 'string', 'max:7', 'regex:/^$|^#[0-9A-Fa-f]{6}$/'],
            // Blinking animations (normalized to strings before validation)
            'address_bar_entry_facebook_blink' => 'nullable|string|in:0,1',
            'address_bar_entry_twitter_blink' => 'nullable|string|in:0,1',
            'address_bar_entry_linkedin_blink' => 'nullable|string|in:0,1',
            'address_bar_entry_instagram_blink' => 'nullable|string|in:0,1',
            'address_bar_entry_youtube_blink' => 'nullable|string|in:0,1',
            'address_bar_entry_pinterest_blink' => 'nullable|string|in:0,1',
            'address_bar_entry_phone_blink' => 'nullable|string|in:0,1',
            'address_bar_entry_email_blink' => 'nullable|string|in:0,1',
            'address_bar_entry_address_blink' => 'nullable|string|in:0,1',
            'address_bar_entry_social_blink' => 'nullable|string|in:0,1',
        ]);

        // Handle logo and favicon uploads (base64 images from cropper)
        // Fixed filenames so paths stay stable across re-uploads
        $imageFields = ['logo', 'logo_dark', 'logo_sm', 'favicon'];
        $fixedFilenames = [
            'logo' => 'logo.png',
            'logo_dark' => 'logo_dark.png',
            'logo_sm' => 'logo_sm.png',
            'favicon' => 'favicon.png',
        ];
        foreach ($imageFields as $field) {
            if ($request->filled($field)) {
                $imageData = $request->input($field);

                // Check if it's base64 data
                if (preg_match('/^data:image\/(\w+);base64,/', $imageData, $matches)) {
                    $imageType = strtolower($matches[1]);
                    $imageData = substr($imageData, strpos($imageData, ',') + 1);
                    $imageData = base64_decode($imageData);

                    // Validate image type
                    if (in_array($imageType, ['jpeg', 'jpg', 'png', 'gif', 'webp'])) {
                        $path = 'site-assets/' . $fixedFilenames[$field];

                        // Delete previous file (old unique name or same fixed path)
                        $oldImage = SiteSetting::getValue($field);
                        if ($oldImage && Storage::disk('public')->exists($oldImage)) {
                            Storage::disk('public')->delete($oldImage);
                        }
                        if ($oldImage !== $path && Storage::disk('public')->exists($path)) {
                            Storage::disk('public')->delete($path);
                        }

                        // Save with fixed filename
                        Storage::disk('public')->put($path, $imageData);

                        // Save path to settings
                        SiteSetting::setValue($field, $path);
                    }
                } elseif ($imageData === '') {
                    // If empty string, remove the image
                    $oldImage = SiteSetting::getValue($field);
                    if ($oldImage && Storage::disk('public')->exists($oldImage)) {
                        Storage::disk('public')->delete($oldImage);
                    }
                    SiteSetting::setValue($field, null);
                } else {
                    // If it's already a path, keep it
                    SiteSetting::setValue($field, $imageData);
                }
            }
        }

        // Handle footer text fields explicitly to allow clearing them
        $footerTextFields = ['site_name', 'site_tagline', 'footer_description', 'trade_license_number', 'dbid', 'footer_copyright', 'footer_phone', 'footer_email', 'footer_address'];
        foreach ($footerTextFields as $field) {
            // Check if field exists in request (even if empty)
            if ($request->has($field)) {
                $value = $request->input($field);
                // Save empty string as null to clear the field
                SiteSetting::setValue($field, trim($value) === '' ? null : $value);
            }
        }

        // Handle blink fields explicitly to ensure they're saved
        // Process ALL blink fields when Address Bar form is submitted (they all have hidden inputs)
        // Also check if any blink field is present as a fallback
        $hasAnyBlinkField = false;
        foreach ($blinkFields as $field) {
            if ($request->input($field) !== null || array_key_exists($field, $request->all())) {
                $hasAnyBlinkField = true;
                break;
            }
        }

        if ($isAddressBarForm || $hasAnyBlinkField) {
            foreach ($blinkFields as $field) {
                // Get value from validated array (already normalized), or from request, or default to '0'
                $value = null;

                // First try validated array (most reliable - already normalized)
                if (isset($validated[$field])) {
                    $value = $validated[$field];
                }
                // Then try request input (might be normalized from merge above)
                elseif ($request->input($field) !== null) {
                    $rawValue = $request->input($field);
                    // Handle array case (shouldn't happen after normalization, but safety check)
                    if (is_array($rawValue)) {
                        $value = in_array('1', $rawValue) ? '1' : '0';
                    } else {
                        $value = $rawValue;
                    }
                }
                // Default to '0' if not present (shouldn't happen with hidden inputs, but safety)
                else {
                    $value = '0';
                }

                // Final normalization - ensure it's exactly '0' or '1'
                $value = ($value === '1' || $value === 1 || $value === '1') ? '1' : '0';

                // Always save the value (even '0' to persist unchecked state)
                SiteSetting::setValue($field, $value);
            }
        }

        foreach ($validated as $key => $value) {
            // Skip image fields as they're handled above
            if (in_array($key, $imageFields)) {
                continue;
            }

            // Skip footer text fields as they're handled above
            if (in_array($key, $footerTextFields)) {
                continue;
            }

            // Skip blink fields as they're handled above
            if (in_array($key, $blinkFields)) {
                continue;
            }

            // Save the value (including empty strings for transparent backgrounds)
            if ($value !== null) {
                SiteSetting::setValue($key, $value);
            }
        }

        return redirect()->route('admin.site-settings.index')->with('success', 'Site settings updated successfully');
    }

    /**
     * Get site settings for API
     */
    public function getSettings()
    {
        $settings = SiteSetting::getAll();

        // Convert logo and favicon paths to full URLs
        $imageFields = ['logo', 'logo_dark', 'logo_sm', 'favicon'];
        foreach ($imageFields as $field) {
            if (isset($settings[$field]) && $settings[$field]) {
                $settings[$field] = asset('storage/' . $settings[$field]);
            }
        }

        return response()->json($settings);
    }
}
