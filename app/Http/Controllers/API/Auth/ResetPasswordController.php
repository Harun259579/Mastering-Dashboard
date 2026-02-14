<?php

namespace App\Http\Controllers\API\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class ResetPasswordController extends Controller
{
    public function forgotPassword(Request $request)
    {
        $validator = Validator::make(
            $request->all(),
            [
                'email' => 'required|email|exists:users,email',
            ],
            [
                'email.required' => 'The email field is required.',
                'email.email' => 'The email format is invalid.',
                'email.exists' => 'The provided email is not found.',
            ]
        );

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'code' => 422,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $user = User::where('email', $request->email)->first();

        // OTP generate
        $otp = rand(1000, 9999);
        $user->otp = $otp;
        $user->otp_expiration = now()->addMinutes(30);
        $user->save();


        try {
            Mail::send('emails.otp', ['otp' => $otp], function ($message) use ($user) {
                $message->to($user->email);
                $message->subject('Reset Password OTP');
            });
        } catch (\Exception $e) {
            \Log::error('Forgot password mail error: ' . $e->getMessage());
        }

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'OTP sent to your email.',
            'otp' => $otp,
            'email' => $user->email,
        ], 200);
    }

    /// New
    public function verifyOtp(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:users,email',
            'otp' => 'required|digits:4',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'code' => 422,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $user = User::where('email', $request->email)->first();

        if (!$user->otp || !$user->otp_expiration) {
            return response()->json([
                'status' => false,
                'code' => 403,
                'message' => 'OTP expired. Please request again.',
            ], 403);
        }

        if ((string)$user->otp !== (string)$request->otp) {
            return response()->json([
                'status' => false,
                'code' => 403,
                'message' => 'Invalid OTP.',
            ], 403);
        }

        if (now()->gt($user->otp_expiration)) {
            return response()->json([
                'status' => false,
                'code' => 403,
                'message' => 'OTP expired.',
            ], 403);
        }

        $resetToken = Str::random(60);

        $user->reset_token = Hash::make($resetToken);
        $user->otp = null;
        $user->otp_expiration = null;
        $user->save();

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'OTP verified successfully.',
            'reset_token' => $resetToken,
        ], 200);
    }

    // new
    public function resetPassword(Request $request)
    {
        // Validator
        $validator = Validator::make($request->all(), [
            'reset_token' => 'required|string',
            'password' => 'required|string|min:6|confirmed', // password + password_confirmation
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'code' => 422,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        // Find user who has a reset_token
        $user = User::whereNotNull('reset_token')->first();

        // Check token validity
        if (!$user || !Hash::check($request->reset_token, $user->reset_token)) {
            return response()->json([
                'status' => false,
                'code' => 403,
                'message' => 'Invalid or expired reset token.',
            ], 403);
        }

        // Update password
        $user->password = Hash::make($request->password);

        // Clear reset token
        $user->reset_token = null;
        $user->save();

        return response()->json([
            'status' => true,
            'code' => 200,
            'message' => 'Password reset successfully. Please login.',
        ], 200);
    }
}
