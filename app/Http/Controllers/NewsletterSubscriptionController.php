<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class NewsletterSubscriptionController extends Controller
{
    /**
     * Store a newsletter subscription
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|max:255|unique:newsletter_subscriptions,email',
        ]);

        if ($validator->fails()) {
            // Check if the error is due to duplicate email
            if ($validator->errors()->has('email') && $validator->errors()->first('email') === 'The email has already been taken.') {
                return response()->json([
                    'success' => true,
                    'message' => 'You are already subscribed to our newsletter!'
                ], 200);
            }

            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        NewsletterSubscription::create([
            'email' => $request->email,
            'is_active' => true,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Thank you for subscribing to our newsletter!'
        ], 201);
    }
}
