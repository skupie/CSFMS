<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Mail\PasswordResetOtp;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Throwable;

class AuthController extends Controller
{
    protected const OTP_LENGTH = 6;

    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
            'device_name' => ['nullable', 'string', 'max:255'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => [__('The provided credentials are incorrect.')],
            ]);
        }

        $deviceName = $validated['device_name']
            ?? Str::limit($request->userAgent() ?: 'mobile-app', 255, '');

        $token = $user->createToken($deviceName)->plainTextToken;

        $user->load('member');

        return response()->json([
            'token' => $token,
            'token_type' => 'Bearer',
            'user' => new UserResource($user),
        ]);
    }

    public function forgotPassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::where('email', $validated['email'])->first();
        $expiresInMinutes = (int) config('auth.passwords.users.expire', 60);

        if ($user) {
            $otp = $this->generateOtp();

            DB::table('password_reset_tokens')->updateOrInsert(
                ['email' => $user->email],
                [
                    'token' => Hash::make($otp),
                    'created_at' => now(),
                ]
            );

            try {
                Mail::to($user->email)->queue(new PasswordResetOtp($otp, $expiresInMinutes));
            } catch (Throwable $exception) {
                report($exception);
            }
        }

        return response()->json([
            'message' => __('If the email exists, a password reset OTP has been sent.'),
        ]);
    }

    public function resetPassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'otp' => ['required', 'digits:' . self::OTP_LENGTH],
            'password' => ['required', 'confirmed', Password::default()],
        ]);

        $record = DB::table('password_reset_tokens')
            ->where('email', $validated['email'])
            ->first();

        $expiresInMinutes = (int) config('auth.passwords.users.expire', 60);

        $isExpired = ! $record
            || ! $record->created_at
            || Carbon::parse($record->created_at)->addMinutes($expiresInMinutes)->isPast();

        if ($isExpired || ! Hash::check($validated['otp'], $record->token)) {
            throw ValidationException::withMessages([
                'otp' => [__('Invalid or expired OTP.')],
            ]);
        }

        $user = User::where('email', $validated['email'])->first();

        if (! $user) {
            throw ValidationException::withMessages([
                'email' => [__('No user found for this email address.')],
            ]);
        }

        $user->forceFill([
            'password' => Hash::make($validated['password']),
        ])->save();

        $user->tokens()->delete();

        DB::table('password_reset_tokens')
            ->where('email', $validated['email'])
            ->delete();

        return response()->json([
            'message' => __('Password reset successful. Please log in again.'),
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user()->load('member');

        return response()->json([
            'user' => new UserResource($user),
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()?->currentAccessToken()?->delete();

        return response()->json([
            'message' => __('Logged out successfully.'),
        ]);
    }

    protected function generateOtp(): string
    {
        $max = (10 ** self::OTP_LENGTH) - 1;

        return str_pad((string) random_int(0, $max), self::OTP_LENGTH, '0', STR_PAD_LEFT);
    }
}
