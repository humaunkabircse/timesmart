<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class PaymentSettingController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view settings', only: ['index']),
            new Middleware('permission:edit settings', only: ['update']),
        ];
    }
    /**
     * Display the payment settings form
     */
    public function index()
    {
        $settings = SiteSetting::getAll();
        return view('admin.payment-settings.index', compact('settings'));
    }

    /**
     * Update payment settings
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            // SSLCommerz Settings
            'sslcommerz_store_id' => 'nullable|string|max:255',
            'sslcommerz_store_password' => 'nullable|string|max:255',
            'sslcommerz_sandbox_mode' => 'nullable',
            'sslcommerz_is_enabled' => 'nullable',
            'sslcommerz_currency' => 'nullable|string|max:10',
        ]);

        // Handle boolean checkboxes (hidden input ensures value is always sent)
        // Check if checkbox is checked (value will be '1' if checked, '0' from hidden input if unchecked)
        $validated['sslcommerz_sandbox_mode'] = ($request->input('sslcommerz_sandbox_mode') == '1') ? '1' : '0';
        $validated['sslcommerz_is_enabled'] = ($request->input('sslcommerz_is_enabled') == '1') ? '1' : '0';

        // Set default currency if not provided
        if (empty($validated['sslcommerz_currency'])) {
            $validated['sslcommerz_currency'] = 'BDT';
        }

        // Preserve password if not provided (empty string means don't update)
        if (empty($validated['sslcommerz_store_password'])) {
            unset($validated['sslcommerz_store_password']);
        }

        // Always save these settings explicitly
        SiteSetting::setValue('sslcommerz_is_enabled', $validated['sslcommerz_is_enabled']);
        SiteSetting::setValue('sslcommerz_sandbox_mode', $validated['sslcommerz_sandbox_mode']);

        if (isset($validated['sslcommerz_store_id'])) {
            SiteSetting::setValue('sslcommerz_store_id', $validated['sslcommerz_store_id']);
        }

        if (isset($validated['sslcommerz_store_password'])) {
            SiteSetting::setValue('sslcommerz_store_password', $validated['sslcommerz_store_password']);
        }

        SiteSetting::setValue('sslcommerz_currency', $validated['sslcommerz_currency']);

        return redirect()->route('admin.payment-settings.index')->with('success', 'Payment settings updated successfully');
    }
}

