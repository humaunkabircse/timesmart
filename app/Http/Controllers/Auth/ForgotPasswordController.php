<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\SmsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use App\Models\SiteSetting;

class ForgotPasswordController extends Controller
{
    /**
     * Show the forgot password form
     */
    public function showForgotPasswordForm(Request $request)
    {
        $siteSettings = SiteSetting::getAll();
        $logo = isset($siteSettings['logo']) && $siteSettings['logo'] ? asset('storage/' . $siteSettings['logo']) : null;
        
        return view('auth.forgot-password', [
            'logo' => $logo,
            'step' => $request->get('step', 1), // 1: Phone, 2: OTP, 3: Password
            'phone' => $request->get('phone', ''),
            'verification_token' => $request->get('token', ''),
        ]);
    }

    /**
     * Send OTP to user's phone
     */
    public function sendOtp(Request $request)
    {
        try {
            $request->validate([
                'phone' => 'required|string|regex:/^[0-9]{11}$/',
            ], [
                'phone.required' => 'Phone number is required.',
                'phone.regex' => 'Phone number must be 11 digits.',
            ]);

            $phone = $request->input('phone');

            // Find user by phone
            $user = User::where('phone', $phone)->first();

            if (!$user) {
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'No account found with this phone number.',
                        'errors' => ['phone' => ['No account found with this phone number.']]
                    ], 422);
                }
                throw ValidationException::withMessages([
                    'phone' => ['No account found with this phone number.'],
                ]);
            }

            // Check if user is active
            if (!$user->isActive()) {
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Your account is inactive. Please contact administrator.',
                        'errors' => ['phone' => ['Your account is inactive. Please contact administrator.']]
                    ], 422);
                }
                throw ValidationException::withMessages([
                    'phone' => ['Your account is inactive. Please contact administrator.'],
                ]);
            }

            // Generate 6-digit OTP
            $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

            // Store OTP in cache for 5 minutes
            $cacheKey = 'password_reset_otp_' . $phone;
            Cache::put($cacheKey, [
                'otp' => $otp,
                'user_id' => $user->id,
                'phone' => $phone,
            ], now()->addMinutes(5));

            // Send SMS via editable admin template (logs only if SMS is disabled)
            SmsService::sendFromTemplate($phone, SmsService::TEMPLATE_PASSWORD_RESET, [
                'otp' => $otp,
            ]);
        } catch (ValidationException $e) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed.',
                    'errors' => $e->errors()
                ], 422);
            }
            throw $e;
        }

        // Handle AJAX requests
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'OTP has been sent to your phone number.',
            ]);
        }

        // Handle form submission - redirect to OTP step
        return redirect()->route('forgot-password', ['step' => 2, 'phone' => $phone])
            ->with('success', 'OTP has been sent to your phone number.');
    }

    /**
     * Verify OTP
     */
    public function verifyOtp(Request $request)
    {
        $verificationToken = null;
        
        try {
            $request->validate([
                'phone' => 'required|string|regex:/^[0-9]{11}$/',
                'otp' => 'required|string|size:6',
            ], [
                'phone.required' => 'Phone number is required.',
                'phone.regex' => 'Phone number must be 11 digits.',
                'otp.required' => 'OTP is required.',
                'otp.size' => 'OTP must be 6 digits.',
            ]);

            $phone = $request->input('phone');
            $otp = $request->input('otp');

            // Get OTP from cache
            $cacheKey = 'password_reset_otp_' . $phone;
            $otpData = Cache::get($cacheKey);

            if (!$otpData) {
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'OTP has expired. Please request a new one.',
                        'errors' => ['otp' => ['OTP has expired. Please request a new one.']]
                    ], 422);
                }
                throw ValidationException::withMessages([
                    'otp' => ['OTP has expired. Please request a new one.'],
                ]);
            }

            if ($otpData['otp'] !== $otp) {
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid OTP. Please try again.',
                        'errors' => ['otp' => ['Invalid OTP. Please try again.']]
                    ], 422);
                }
                throw ValidationException::withMessages([
                    'otp' => ['Invalid OTP. Please try again.'],
                ]);
            }

            // Store verification token in session for password reset step
            $verificationToken = bin2hex(random_bytes(32));
            $request->session()->put('password_reset_token_' . $verificationToken, [
                'user_id' => $otpData['user_id'],
                'phone' => $phone,
                'verified_at' => now(),
            ]);

            // Remove OTP from cache after successful verification
            Cache::forget($cacheKey);

            // Handle AJAX requests
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'OTP verified successfully.',
                    'verification_token' => $verificationToken,
                ]);
            }

            // Handle form submission - redirect to password reset step
            return redirect()->route('forgot-password', ['step' => 3, 'token' => $verificationToken])
                ->with('success', 'OTP verified successfully. Please set your new password.');
        } catch (ValidationException $e) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed.',
                    'errors' => $e->errors()
                ], 422);
            }
            throw $e;
        }
    }

    /**
     * Reset password
     */
    public function resetPassword(Request $request)
    {
        try {
            $request->validate([
                'verification_token' => 'required|string',
                'password' => ['required', 'confirmed', Password::defaults()],
            ], [
                'verification_token.required' => 'Verification token is required.',
                'password.required' => 'Password is required.',
                'password.confirmed' => 'Password confirmation does not match.',
            ]);

            $verificationToken = $request->input('verification_token');
            $sessionKey = 'password_reset_token_' . $verificationToken;
            $verificationData = $request->session()->get($sessionKey);

            if (!$verificationData) {
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Verification token is invalid or expired. Please start over.',
                        'errors' => ['verification_token' => ['Verification token is invalid or expired. Please start over.']]
                    ], 422);
                }
                throw ValidationException::withMessages([
                    'verification_token' => ['Verification token is invalid or expired. Please start over.'],
                ]);
            }

            // Check if verification is not older than 30 minutes
            $verifiedAt = \Carbon\Carbon::parse($verificationData['verified_at']);
            if ($verifiedAt->diffInMinutes(now()) > 30) {
                $request->session()->forget($sessionKey);
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Verification token has expired. Please start over.',
                        'errors' => ['verification_token' => ['Verification token has expired. Please start over.']]
                    ], 422);
                }
                throw ValidationException::withMessages([
                    'verification_token' => ['Verification token has expired. Please start over.'],
                ]);
            }

            // Find user and update password
            $user = User::find($verificationData['user_id']);

            if (!$user) {
                $request->session()->forget($sessionKey);
                if ($request->expectsJson() || $request->ajax()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'User not found. Please start over.',
                        'errors' => ['verification_token' => ['User not found. Please start over.']]
                    ], 422);
                }
                throw ValidationException::withMessages([
                    'verification_token' => ['User not found. Please start over.'],
                ]);
            }

            // Update password
            $user->update([
                'password' => Hash::make($request->input('password')),
            ]);

            // Remove verification token from session
            $request->session()->forget($sessionKey);
        } catch (ValidationException $e) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed.',
                    'errors' => $e->errors()
                ], 422);
            }
            throw $e;
        }

        // Handle AJAX requests
        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Password has been reset successfully. You can now login with your new password.',
            ]);
        }

        // Handle form submission - redirect to login with success message
        return redirect()->route('login')
            ->with('success', 'Password has been reset successfully. You can now login with your new password.');
    }
}

