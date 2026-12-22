<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Services\SmsService;
use Illuminate\Http\Request;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class SmsSettingController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view settings', only: ['index']),
            new Middleware('permission:edit settings', only: ['update']),
        ];
    }

    /**
     * Display the SMS settings form
     */
    public function index()
    {
        $settings = SiteSetting::getAll();
        $defaultTemplates = SmsService::defaultTemplates();

        return view('admin.sms-settings.index', compact('settings', 'defaultTemplates'));
    }

    /**
     * Update SMS settings
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            // SMS Gateway Settings
            'sms_enabled' => 'nullable',
            'sms_gateway' => 'nullable|string|in:log,twilio,nexmo,custom',
            // Custom SMS API Settings
            'sms_api_url' => 'nullable|string|max:500|url',
            'sms_api_key' => 'nullable|string|max:255',
            'sms_sender_id' => 'nullable|string|max:255',
            'sms_type' => 'nullable|string|in:text,unicode',
            // Twilio Settings (for reference, but can be kept for future use)
            'twilio_account_sid' => 'nullable|string|max:255',
            'twilio_auth_token' => 'nullable|string|max:255',
            'twilio_from_number' => 'nullable|string|max:255',
            // Nexmo Settings (for reference, but can be kept for future use)
            'nexmo_api_key' => 'nullable|string|max:255',
            'nexmo_api_secret' => 'nullable|string|max:255',
            'nexmo_from_number' => 'nullable|string|max:255',
            // SMS Message Templates
            'sms_template_registration' => 'nullable|string|max:2000',
            'sms_template_password_reset' => 'nullable|string|max:2000',
            'sms_template_admin_password' => 'nullable|string|max:2000',
            'sms_template_order' => 'nullable|string|max:2000',
            'sms_template_course' => 'nullable|string|max:2000',
            'sms_template_soft_downloadable' => 'nullable|string|max:2000',
            'sms_template_soft_non_downloadable' => 'nullable|string|max:2000',
            'sms_template_print' => 'nullable|string|max:2000',
            'sms_template_video' => 'nullable|string|max:2000',
        ]);

        // Handle boolean checkboxes
        $validated['sms_enabled'] = ($request->input('sms_enabled') == '1') ? '1' : '0';

        // Set default gateway if not provided
        if (empty($validated['sms_gateway'])) {
            $validated['sms_gateway'] = 'log';
        }

        // Set default SMS type if not provided
        if (empty($validated['sms_type'])) {
            $validated['sms_type'] = 'text';
        }

        // Set default API URL if not provided
        if (empty($validated['sms_api_url'])) {
            $validated['sms_api_url'] = 'http://45.120.38.242/api/sendsms';
        }

        // Save all settings
        SiteSetting::setValue('sms_enabled', $validated['sms_enabled']);
        SiteSetting::setValue('sms_gateway', $validated['sms_gateway']);

        if (isset($validated['sms_api_url'])) {
            SiteSetting::setValue('sms_api_url', $validated['sms_api_url']);
        }

        if (isset($validated['sms_api_key'])) {
            SiteSetting::setValue('sms_api_key', $validated['sms_api_key']);
        }

        if (isset($validated['sms_sender_id'])) {
            SiteSetting::setValue('sms_sender_id', $validated['sms_sender_id']);
        }

        SiteSetting::setValue('sms_type', $validated['sms_type']);

        // Save Twilio settings if provided
        if (isset($validated['twilio_account_sid'])) {
            SiteSetting::setValue('twilio_account_sid', $validated['twilio_account_sid']);
        }
        if (isset($validated['twilio_auth_token'])) {
            SiteSetting::setValue('twilio_auth_token', $validated['twilio_auth_token']);
        }
        if (isset($validated['twilio_from_number'])) {
            SiteSetting::setValue('twilio_from_number', $validated['twilio_from_number']);
        }

        // Save Nexmo settings if provided
        if (isset($validated['nexmo_api_key'])) {
            SiteSetting::setValue('nexmo_api_key', $validated['nexmo_api_key']);
        }
        if (isset($validated['nexmo_api_secret'])) {
            SiteSetting::setValue('nexmo_api_secret', $validated['nexmo_api_secret']);
        }
        if (isset($validated['nexmo_from_number'])) {
            SiteSetting::setValue('nexmo_from_number', $validated['nexmo_from_number']);
        }

        // Save SMS templates (persist defaults when empty so admin always sees live copy)
        $defaults = SmsService::defaultTemplates();
        $templateKeys = [
            SmsService::TEMPLATE_REGISTRATION,
            SmsService::TEMPLATE_PASSWORD_RESET,
            SmsService::TEMPLATE_ADMIN_PASSWORD,
            SmsService::TEMPLATE_ORDER,
            SmsService::TEMPLATE_COURSE,
            SmsService::TEMPLATE_SOFT_DOWNLOADABLE,
            SmsService::TEMPLATE_SOFT_NON_DOWNLOADABLE,
            SmsService::TEMPLATE_PRINT,
            SmsService::TEMPLATE_VIDEO,
        ];

        foreach ($templateKeys as $key) {
            $value = $validated[$key] ?? '';
            if (trim($value) === '') {
                $value = $defaults[$key] ?? '';
            }
            SiteSetting::setValue($key, $value);
        }

        return redirect()->route('admin.sms-settings.index')->with('success', 'SMS settings updated successfully');
    }
}











