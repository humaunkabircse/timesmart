<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\SendPasswordMail;
use App\Models\User;
use App\Services\SmsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Inertia\Inertia;

class RegisterController extends Controller
{
    /**
     * Show the registration form
     */
    public function showRegistrationForm(Request $request)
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
        
        // Store enrollment flag if present
        if ($request->has('enroll')) {
            $request->session()->put('enroll_flag', true);
        }
        
        return view('auth.register', [
            'hasReturn' => $request->has('return') || $request->has('redirect'),
        ]);
    }

    /**
     * Handle registration request
     */
    public function register(Request $request)
    {
        // Check if user with this phone already exists
        $existingUser = User::where('phone', $request->phone)->first();
        
        // Prepare validation rules
        $validationRules = [
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
        ];
        
        // Email validation: if updating existing user, allow same email or unique new email
        if ($existingUser) {
            if ($request->email && $request->email !== $existingUser->email) {
                $validationRules['email'] = 'nullable|email|max:255|unique:users,email';
            } else {
                $validationRules['email'] = 'nullable|email|max:255';
            }
        } else {
            $validationRules['email'] = 'nullable|email|max:255|unique:users,email';
        }
        
        $request->validate($validationRules);

        // Auto-generate a random password for the user
        $autoPassword = \Illuminate\Support\Str::random(12);
        
        $isNewUser = false;
        
        if ($existingUser) {
            // Update existing user
            $existingUser->update([
                'name' => $request->name,
                'email' => $request->email ?? $existingUser->email,
                'address' => $request->address,
                'password' => Hash::make($autoPassword), // Update password
                'status' => 'active', // Ensure status is active
            ]);
            $user = $existingUser;
        } else {
            // Create new user
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'password' => Hash::make($autoPassword),
                'role' => 'student',
                'status' => 'active', 
                'address' => $request->address,
            ]);
            $isNewUser = true;
        }

        // Store password in session temporarily for SMS after purchase
        // This will be cleared after purchase SMS is sent
        $request->session()->put('user_temp_password_' . $user->id, $autoPassword);

        // Send password via email or SMS (only if not during purchase flow)
        // During purchase, SMS will be sent after payment completion
        if ($user->email && !$request->session()->has('enroll_flag')) {
            Mail::to($user->email)->send(new SendPasswordMail($user, $autoPassword));
        } elseif ($user->phone && !$request->session()->has('enroll_flag')) {
            $this->sendPasswordViaSms($user, $autoPassword);
        }

        // Preserve ALL session data before regeneration
        $allSessionData = $request->session()->all();
        $cart = $allSessionData['cart'] ?? [];
        $intendedUrl = $allSessionData['url.intended'] ?? null;
        $hasEnrollFlag = $allSessionData['enroll_flag'] ?? false;
        $userTempPassword = $allSessionData['user_temp_password_' . $user->id] ?? null;

        Auth::login($user);
        
        // Regenerate session for security (this will clear session data)
        $request->session()->regenerate();

        // Immediately restore all important session data
        if (!empty($cart)) {
            $request->session()->put('cart', $cart);
        }
        if ($intendedUrl) {
            $request->session()->put('url.intended', $intendedUrl);
        }
        if ($hasEnrollFlag) {
            $request->session()->put('enroll_flag', $hasEnrollFlag);
        }
        if ($userTempPassword) {
            $request->session()->put('user_temp_password_' . $user->id, $userTempPassword);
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

        // Prepare redirect URL
        $intendedUrl = $request->session()->pull('url.intended');
        $hasEnrollFlag = $request->session()->pull('enroll_flag', false);
        
        // Get current cart from session to check if it has items
        $currentCart = $request->session()->get('cart', []);
        
        // Only redirect to cart if cart actually has items
        // If coming from course details with enroll flag, respect the intended URL
        // (the frontend will handle adding items to cart from localStorage)
        if (!empty($currentCart) && count($currentCart) > 0) {
            // Cart has items, redirect to cart page
            $intendedUrl = route('cart.show');
        } elseif ($hasEnrollFlag && $intendedUrl) {
            // Coming from course details with enrollment, keep the intended URL
            // and add auto_enroll flag so frontend can process the enrollment
            $parsedUrl = parse_url($intendedUrl);
            $queryParams = [];
            if (isset($parsedUrl['query'])) {
                parse_str($parsedUrl['query'], $queryParams);
            }
            $queryParams['auto_enroll'] = 'true';
            $intendedUrl = ($parsedUrl['path'] ?? '') . '?' . http_build_query($queryParams);
        }
        
        $successMessage = $isNewUser 
            ? 'Registration successful! You have been logged in. '
            : 'Account information updated successfully! You have been logged in. ';
        $successMessage .= $user->email 
            ? 'Your password has been sent to your email address.'
            : 'Your password has been sent to your mobile number.';
        
        return redirect($intendedUrl ?? route('student.dashboard'))->with('success', $successMessage);
    }

    /**
     * Send password via SMS
     */
    private function sendPasswordViaSms(User $user, string $password): void
    {
        SmsService::sendFromTemplate($user->phone, SmsService::TEMPLATE_REGISTRATION, [
            'password' => $password,
            'phone' => $user->phone,
        ]);
    }
}
