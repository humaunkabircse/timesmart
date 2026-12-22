<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscription;
use Illuminate\Http\Request;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class NewsletterSubscriptionController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view newsletter', only: ['index', 'toggleStatus']),
            new Middleware('permission:delete newsletter', only: ['destroy']),
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $subscriptions = NewsletterSubscription::orderBy('created_at', 'desc')->paginate(20);
        return view('admin.newsletter-subscriptions.index', compact('subscriptions'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(NewsletterSubscription $newsletterSubscription)
    {
        $newsletterSubscription->delete();
        return redirect()->route('admin.newsletter-subscriptions.index')->with('success', 'Subscription deleted successfully');
    }

    /**
     * Toggle subscription status
     */
    public function toggleStatus(NewsletterSubscription $newsletterSubscription)
    {
        $newsletterSubscription->update([
            'is_active' => !$newsletterSubscription->is_active
        ]);

        $status = $newsletterSubscription->is_active ? 'activated' : 'deactivated';
        return redirect()->back()->with('success', "Subscription {$status} successfully");
    }
}
