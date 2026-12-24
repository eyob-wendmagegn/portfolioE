<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AdminLoginRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Mail\AdminPasswordResetOtpMail;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Admin login with rate limiting and Sanctum token generation.
     */
    public function login(AdminLoginRequest $request): JsonResponse
    {
        $request->ensureIsNotRateLimited();

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            RateLimiter::hit($request->throttleKey(), 60);

            throw ValidationException::withMessages([
                'email' => ['The provided credentials do not match our records.'],
            ]);
        }

        if (!$user->is_admin) {
            RateLimiter::hit($request->throttleKey(), 60);

            return response()->json([
                'message' => 'Unauthorized access. Only administrators may log in.'
            ], 403);
        }

        RateLimiter::clear($request->throttleKey());

        // Create Sanctum personal access token
        $token = $user->createToken('admin_auth_token', ['admin'])->plainTextToken;

        return response()->json([
            'message' => 'Authentication successful.',
            'token' => $token,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'is_admin' => (bool) $user->is_admin,
            ],
        ]);
    }

    /**
     * Logout and revoke current token.
     */
    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();
        if ($user && $user->currentAccessToken()) {
            $user->currentAccessToken()->delete();
        }

        return response()->json([
            'message' => 'Logged out successfully.'
        ]);
    }

    /**
     * Get authenticated admin user.
     */
    public function me(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'is_admin' => (bool) $user->is_admin,
            ],
        ]);
    }

    /**
     * Update admin profile information and password.
     */
    public function updateProfile(UpdateProfileRequest $request): JsonResponse
    {
        $user = $request->user();

        $user->name = $request->name;
        $user->email = $request->email;

        if ($request->filled('new_password')) {
            $user->password = Hash::make($request->new_password);
        }

        $user->save();

        return response()->json([
            'message' => 'Profile updated successfully.',
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'is_admin' => (bool) $user->is_admin,
            ],
        ]);
    }

    /**
     * Step 1: Generate and email a 6-digit OTP for admin password reset.
     */
    public function sendPasswordResetOtp(Request $request): JsonResponse
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $email = strtolower(trim((string) $request->input('email')));

        $user = User::whereRaw('LOWER(email) = ?', [$email])
            ->where('is_admin', true)
            ->first();

        // Always return generic success message to prevent email enumeration
        if (!$user) {
            return response()->json([
                'message' => 'If an administrator account matches that email, a 6-digit OTP code has been sent.',
            ]);
        }

        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiresMinutes = 10;
        $now = now();

        DB::table('password_reset_otps')->updateOrInsert(
            ['email' => $email],
            [
                'otp_hash' => Hash::make($otp),
                'attempts' => 0,
                'expires_at' => $now->copy()->addMinutes($expiresMinutes),
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

        try {
            Mail::to($user->email)->send(new AdminPasswordResetOtpMail($user->name, $otp, $expiresMinutes));
        } catch (\Throwable $e) {
            DB::table('password_reset_otps')->where('email', $email)->delete();
            Log::error('Failed sending admin password reset OTP email: ' . $e->getMessage());

            return response()->json([
                'message' => 'Failed to send OTP email. Please verify your SMTP mail settings (MAIL_MAILER, MAIL_HOST, MAIL_USERNAME, MAIL_PASSWORD).',
            ], 500);
        }

        return response()->json([
            'message' => 'A 6-digit OTP verification code has been sent to your email. It expires in 10 minutes.',
        ]);
    }

    /**
     * Step 2: Verify the 6-digit OTP and reset the admin password.
     */
    public function resetPasswordWithOtp(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'otp' => ['required', 'digits:6'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $email = strtolower(trim($validated['email']));
        $record = DB::table('password_reset_otps')->where('email', $email)->first();

        if (!$record) {
            return response()->json([
                'message' => 'No active OTP request found for this email. Please request a new OTP.',
            ], 422);
        }

        if (Carbon::parse($record->expires_at)->isPast()) {
            DB::table('password_reset_otps')->where('email', $email)->delete();

            return response()->json([
                'message' => 'This OTP has expired. Please request a new verification code.',
            ], 422);
        }

        if ($record->attempts >= 5) {
            DB::table('password_reset_otps')->where('email', $email)->delete();

            return response()->json([
                'message' => 'Too many invalid OTP attempts. Please request a new OTP.',
            ], 422);
        }

        if (!Hash::check($validated['otp'], $record->otp_hash)) {
            $newAttempts = $record->attempts + 1;

            if ($newAttempts >= 5) {
                DB::table('password_reset_otps')->where('email', $email)->delete();
                return response()->json([
                    'message' => 'Too many invalid OTP attempts. Please request a new OTP.',
                ], 422);
            }

            DB::table('password_reset_otps')
                ->where('email', $email)
                ->update(['attempts' => $newAttempts, 'updated_at' => now()]);

            $remaining = 5 - $newAttempts;
            return response()->json([
                'message' => "Invalid OTP code. {$remaining} attempt(s) remaining.",
            ], 422);
        }

        $user = User::whereRaw('LOWER(email) = ?', [$email])
            ->where('is_admin', true)
            ->first();

        if (!$user) {
            DB::table('password_reset_otps')->where('email', $email)->delete();

            return response()->json([
                'message' => 'Administrator account not found.',
            ], 404);
        }

        DB::transaction(function () use ($user, $validated, $email) {
            $user->password = Hash::make($validated['password']);
            $user->save();

            // Revoke all previous Sanctum tokens for security
            $user->tokens()->delete();

            // Delete used OTP record
            DB::table('password_reset_otps')->where('email', $email)->delete();
        });

        return response()->json([
            'message' => 'Password reset successfully! You can now sign in with your new password.',
        ]);
    }
}
