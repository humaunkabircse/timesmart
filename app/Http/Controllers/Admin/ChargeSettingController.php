<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use App\Models\Thana;
use Illuminate\Http\Request;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ChargeSettingController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view charge setting', only: ['index']),
            new Middleware('permission:edit charge setting', only: ['update']),
        ];
    }
    /**
     * Display the charge settings form
     */
    public function index()
    {
        $settings = SiteSetting::getAll();

        // Get all active thanas ordered by name
        $thanas = Thana::with('district')
            ->active()
            ->ordered()
            ->get();

        // Get selected inside Dhaka thanas from settings
        $insideDhakaThanasJson = SiteSetting::getValue('inside_dhaka_thanas');
        $selectedInsideDhakaThanas = [];
        if ($insideDhakaThanasJson) {
            $selectedInsideDhakaThanas = json_decode($insideDhakaThanasJson, true);
            if (!is_array($selectedInsideDhakaThanas)) {
                $selectedInsideDhakaThanas = [];
            }
        }

        return view('admin.charge-settings.index', compact('settings', 'thanas', 'selectedInsideDhakaThanas'));
    }

    /**
     * Update charge settings
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            // Payment Processing Fee
            'payment_processing_fee_percent' => 'nullable|numeric|min:0|max:100',

            // Inside Dhaka Area Selection
            'inside_dhaka_thanas' => 'nullable|array',
            'inside_dhaka_thanas.*' => 'integer|exists:thanas,id',

            // Inside Dhaka Courier Charge Settings
            'inside_dhaka_minimum_quantity' => 'nullable|integer|min:0',
            'inside_dhaka_minimum_amount' => 'nullable|numeric|min:0',
            'inside_dhaka_per_item' => 'nullable|numeric|min:0',

            // Outside Dhaka Courier Charge Settings
            'outside_dhaka_minimum_quantity' => 'nullable|integer|min:0',
            'outside_dhaka_minimum_amount' => 'nullable|numeric|min:0',
            'outside_dhaka_per_item' => 'nullable|numeric|min:0',
        ]);

        // Save payment processing fee (as percentage)
        if (isset($validated['payment_processing_fee_percent'])) {
            SiteSetting::setValue('payment_processing_fee_percent', $validated['payment_processing_fee_percent']);
        } else {
            SiteSetting::setValue('payment_processing_fee_percent', null);
        }

        // Save inside Dhaka thanas as JSON array
        if (isset($validated['inside_dhaka_thanas']) && is_array($validated['inside_dhaka_thanas'])) {
            SiteSetting::setValue('inside_dhaka_thanas', json_encode($validated['inside_dhaka_thanas']));
        } else {
            SiteSetting::setValue('inside_dhaka_thanas', json_encode([]));
        }

        // Save Inside Dhaka courier charge settings
        if (isset($validated['inside_dhaka_minimum_quantity'])) {
            SiteSetting::setValue('inside_dhaka_minimum_quantity', $validated['inside_dhaka_minimum_quantity']);
        } else {
            SiteSetting::setValue('inside_dhaka_minimum_quantity', null);
        }

        if (isset($validated['inside_dhaka_minimum_amount'])) {
            SiteSetting::setValue('inside_dhaka_minimum_amount', $validated['inside_dhaka_minimum_amount']);
        } else {
            SiteSetting::setValue('inside_dhaka_minimum_amount', null);
        }

        if (isset($validated['inside_dhaka_per_item'])) {
            SiteSetting::setValue('inside_dhaka_per_item', $validated['inside_dhaka_per_item']);
        } else {
            SiteSetting::setValue('inside_dhaka_per_item', null);
        }

        // Save Outside Dhaka courier charge settings
        if (isset($validated['outside_dhaka_minimum_quantity'])) {
            SiteSetting::setValue('outside_dhaka_minimum_quantity', $validated['outside_dhaka_minimum_quantity']);
        } else {
            SiteSetting::setValue('outside_dhaka_minimum_quantity', null);
        }

        if (isset($validated['outside_dhaka_minimum_amount'])) {
            SiteSetting::setValue('outside_dhaka_minimum_amount', $validated['outside_dhaka_minimum_amount']);
        } else {
            SiteSetting::setValue('outside_dhaka_minimum_amount', null);
        }

        if (isset($validated['outside_dhaka_per_item'])) {
            SiteSetting::setValue('outside_dhaka_per_item', $validated['outside_dhaka_per_item']);
        } else {
            SiteSetting::setValue('outside_dhaka_per_item', null);
        }

        return redirect()->route('admin.charge-settings.index')->with('success', 'Charge settings updated successfully');
    }
}

