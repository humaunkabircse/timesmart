<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class AuthController extends Controller
{
    /**
     * Show the login form
     */
    public function showLoginForm(Request $request)
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }
            return redirect()->route('student.dashboard');
        }
        
        // Store redirect URL in session if provided (support both 'return' and 'redirect' parameters)
        if ($request->has('redirect')) {
            $request->session()->put('url.intended', $request->get('redirect'));
        } elseif ($request->has('return')) {
            $request->session()->put('url.intended', $request->get('return'));
        }
        
        // Return Blade view instead of Inertia
        return view('auth.login');
    }

    /**
     * Handle login request
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        $loginField = $request->input('email');
        $password = $request->input('password');
        $remember = $request->filled('remember');
        
        // Store redirect URL in session if provided in form
        if ($request->has('redirect')) {
            $request->session()->put('url.intended', $request->get('redirect'));
        }

        // Determine if the input is an email or phone number
        $fieldType = filter_var($loginField, FILTER_VALIDATE_EMAIL) ? 'email' : 'phone';
        
        // Build credentials array with the appropriate field
        $credentials = [
            $fieldType => $loginField,
            'password' => $password,
        ];

        if (Auth::attempt($credentials, $remember)) {
            $user = Auth::user();

            // Check if user is active
            if (!$user->isActive()) {
                Auth::logout();
                $message = 'Your account is inactive. Please contact administrator.';
                
                // Only return JSON for non-Inertia AJAX requests
                if (($request->expectsJson() || $request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest') 
                    && !$request->header('X-Inertia')) {
                    return response()->json([
                        'success' => false,
                        'message' => $message
                    ], 403);
                }
                
                throw ValidationException::withMessages([
                    'email' => [$message],
                ]);
            }

            // Preserve ALL session data before regeneration
            $allSessionData = $request->session()->all();
            $cart = $allSessionData['cart'] ?? [];
            $intendedUrl = $allSessionData['url.intended'] ?? null;

            // Regenerate session for security (this will clear session data)
            $request->session()->regenerate();

            // Immediately restore all important session data
            if (!empty($cart)) {
                $request->session()->put('cart', $cart);
            }
            if ($intendedUrl) {
                $request->session()->put('url.intended', $intendedUrl);
            }
            
            // Force save the session to ensure cart is persisted
            $request->session()->save();
            
            // Double-check cart is still there
            $cartAfterRegen = $request->session()->get('cart', []);
            if (empty($cartAfterRegen) && !empty($cart)) {
                // If cart was lost, restore it again
                $request->session()->put('cart', $cart);
                $request->session()->save();
            }

            // Get intended URL from session (set when user was redirected to login)
            $intendedUrl = $request->session()->pull('url.intended');
            
            // Get current cart from session to check if it has items
            $currentCart = $request->session()->get('cart', []);
            
            // If cart has items, prioritize redirecting to cart page (user was likely trying to checkout)
            if (!empty($currentCart) && count($currentCart) > 0) {
                // Only override if intended URL is not already the cart page
                if (empty($intendedUrl) || !str_contains($intendedUrl, '/cart')) {
                    $intendedUrl = route('cart.show');
                }
            }

            // Students with active admissions: set default batch so middleware and student routes work (including intended redirects)
            if (!$user->isAdmin()) {
                $defaultBatch = $user->defaultActiveBatch();
                if ($defaultBatch) {
                    $request->session()->put('current_batch_id', $defaultBatch->id);
                }
            }
            
            // Handle AJAX/JSON requests (but NOT Inertia requests)
            // Inertia requests should always get redirects, not JSON responses
            if (($request->expectsJson() || $request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest') 
                && !$request->header('X-Inertia')) {
                $redirectUrl = $intendedUrl;
                
                if (!$redirectUrl && !$user->isAdmin()) {
                    $redirectUrl = route('student.dashboard');
                } elseif (!$redirectUrl) {
                    $redirectUrl = route('admin.dashboard');
                }
                
                return response()->json([
                    'success' => true,
                    'message' => 'Login successful',
                    'redirect' => $redirectUrl
                ]);
            }
            
            // If there's an intended URL, redirect there; otherwise redirect based on role
            if ($intendedUrl) {
                return redirect($intendedUrl);
            }
            
            // Redirect based on role
            if ($user->isAdmin()) {
                return redirect()->intended(route('admin.dashboard'));
            }

            // Session batch already set above when student has active admissions
            return redirect()->intended(route('student.dashboard'));
        }

        $message = 'The provided credentials do not match our records.';
        
        // Only return JSON for non-Inertia AJAX requests
        if (($request->expectsJson() || $request->ajax() || $request->header('X-Requested-With') === 'XMLHttpRequest') 
            && !$request->header('X-Inertia')) {
            return response()->json([
                'success' => false,
                'message' => $message
            ], 422);
        }

        throw ValidationException::withMessages([
            'email' => [$message],
        ]);
    }

    /**
     * Handle logout request
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect to homepage instead of login page
        return redirect()->route('home');
    }
}
