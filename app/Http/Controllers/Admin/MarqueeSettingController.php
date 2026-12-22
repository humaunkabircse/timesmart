<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class MarqueeSettingController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view marquee', only: ['index']),
            new Middleware('permission:edit marquee', only: ['update', 'restoreDefaults']),
        ];
    }
    /**
     * Display the marquee settings form
     */
    public function index()
    {
        $allSettings = SiteSetting::getAll();
        $defaults = $this->getDefaultSettings();

        // Merge defaults with existing settings (existing settings take precedence)
        $settings = array_merge($defaults, $allSettings);

        return view('admin.marquee-settings.index', compact('settings'));
    }

    /**
     * Update marquee settings
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'marquee_speed' => 'nullable|numeric|min:10|max:300',
            'marquee_background_type' => 'nullable|in:solid,gradient',
            'marquee_background_color' => 'nullable|string|max:7',
            'marquee_gradient_color_1' => 'nullable|string|max:7',
            'marquee_gradient_color_2' => 'nullable|string|max:7',
            'marquee_text_color' => 'nullable|string|max:7',
            'marquee_is_enabled' => 'nullable',
            'marquee_is_sticky' => 'nullable',
        ]);

        // Handle boolean checkbox - if not present, set to 0
        $validated['marquee_is_enabled'] = $request->has('marquee_is_enabled') && $request->input('marquee_is_enabled') == '1' ? '1' : '0';
        $validated['marquee_is_sticky'] = $request->has('marquee_is_sticky') && $request->input('marquee_is_sticky') == '1' ? '1' : '0';

        foreach ($validated as $key => $value) {
            if ($value !== null) {
                SiteSetting::setValue($key, $value);
            }
        }

        return redirect()->route('admin.marquee-settings.index')->with('success', 'Marquee settings updated successfully');
    }

    /**
     * Get default marquee settings
     */
    private function getDefaultSettings()
    {
        return [
            'marquee_speed' => 50,
            'marquee_background_type' => 'gradient',
            'marquee_background_color' => '#1ab69d',
            'marquee_gradient_color_1' => '#1ab69d', // Primary color
            'marquee_gradient_color_2' => '#ee4a62', // Secondary color
            'marquee_text_color' => '#ffffff',
            'marquee_is_enabled' => '1',
            'marquee_is_sticky' => '0',
        ];
    }

    /**
     * Restore default marquee settings
     */
    public function restoreDefaults()
    {
        $defaults = $this->getDefaultSettings();

        foreach ($defaults as $key => $value) {
            SiteSetting::setValue($key, $value);
        }

        return redirect()->route('admin.marquee-settings.index')->with('success', 'Marquee settings restored to default values successfully');
    }

    public function getSettings()
    {
        $defaults = $this->getDefaultSettings();
        $isEnabled = SiteSetting::getValue('marquee_is_enabled', $defaults['marquee_is_enabled']);
        $isSticky = SiteSetting::getValue('marquee_is_sticky', $defaults['marquee_is_sticky']);
        $settings = [
            'speed' => (int) SiteSetting::getValue('marquee_speed', $defaults['marquee_speed']),
            'background_type' => SiteSetting::getValue('marquee_background_type', $defaults['marquee_background_type']),
            'background_color' => SiteSetting::getValue('marquee_background_color', $defaults['marquee_background_color']),
            'gradient_color_1' => SiteSetting::getValue('marquee_gradient_color_1', $defaults['marquee_gradient_color_1']),
            'gradient_color_2' => SiteSetting::getValue('marquee_gradient_color_2', $defaults['marquee_gradient_color_2']),
            'text_color' => SiteSetting::getValue('marquee_text_color', $defaults['marquee_text_color']),
            'is_enabled' => $isEnabled === '1' || $isEnabled === 1 || $isEnabled === true,
            'is_sticky' => $isSticky === '1' || $isSticky === 1 || $isSticky === true,
        ];
        return response()->json($settings);
    }
}

