<?php

namespace App\Http\Controllers;

use App\Models\OtpCode;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class OtpController extends Controller
{
    // POST /api/otp/send
    public function send(Request $request)
    {
        $request->validate([
            'email'   => 'required|email|exists:users,email',
            'channel' => 'in:email,sms',
        ]);

        $user    = User::where('email', $request->email)->firstOrFail();
        $code    = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $channel = $request->channel ?? 'email';

        // Invalidate previous unused OTPs for this user
        // Invalidate previous unused OTPs
        OtpCode::where('user_id', $user->id)
        ->where('is_used', 0)
        ->delete();

        OtpCode::create([
            'user_id'    => $user->id,
            'code_hash'  => Hash::make($code),
            'channel'    => $channel,
            'expires_at' => now()->addMinutes(10),
        ]);

        // Dispatch notification (Resend email or Africa's Talking SMS)
        if ($channel === 'sms') {
            // See Step 4 below
            \App\Jobs\SendOtpSms::dispatch($user->phone, $code);
        } else {
            $user->notify(new \App\Notifications\OtpNotification($code));
        }

        return response()->json(['message' => 'OTP sent', 'channel' => $channel]);
    }

    // POST /api/otp/verify
    public function verify(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'code'  => 'required|digits:6',
        ]);

        $user = User::where('email', $request->email)->firstOrFail();

        $otp = OtpCode::where('user_id', $user->id)
            ->where('is_used', false)
            ->where('expires_at', '>', now())
            ->latest()
            ->first();

        if (! $otp || ! Hash::check($request->code, $otp->code_hash)) {
            return response()->json(['message' => 'Invalid or expired OTP'], 422);
        }

        $otp->update(['is_used' => 1]);

        // Issue Sanctum token after successful OTP
        $token = $user->createToken('mobile')->plainTextToken;

        return response()->json(['token' => $token, 'user' => $user]);
    }
}