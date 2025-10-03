<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Otp;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth; // ✅ add this

class EmailOtpController extends Controller
{
    /**
     * Send OTP to email
     */
    public function sendEmailOtp(Request $request)
    {
        $request->validate([
            'email_id' => 'required|email',
        ]);

        $otp = rand(1111, 9999);
        $msg = "Dear user, $otp is the OTP to verify your email. DATACD";

        // Save or update OTP for this email (Otp table has email_id column)
        Otp::updateOrCreate(
            ['email_id' => $request->email_id],
            [
                'otp'               => $otp,
                'is_email_verified' => false,
                'expires_at'        => Carbon::now()->addMinutes(5)
            ]
        );

        // Send OTP via Mail
        Mail::raw($msg, function ($message) use ($request) {
            $message->to($request->email_id)
                    ->subject("Your Email OTP Code");
        });

        return response()->json([
            'success' => true,
            'message' => 'OTP sent to email successfully'
        ]);
    }

    /**
     * Verify OTP for email
     */
   public function verifyEmailOtp(Request $request)
{
    $request->validate([
        'email_id' => 'required|email',
        'otp'      => 'required|digits:4',
        'role'     => 'nullable|string|in:user,recruiter,admin'
    ]);

    $otpRecord = Otp::where('email_id', $request->email_id)
                    ->where('otp', $request->otp)
                    ->first();

    if (!$otpRecord) {
        return response()->json(['success' => false, 'message' => 'Invalid OTP'], 400);
    }

    if (now()->greaterThan($otpRecord->expires_at)) {
        return response()->json(['success' => false, 'message' => 'OTP expired'], 400);
    }

    $otpRecord->update(['is_email_verified' => true]);

    // ✅ get role from request (default user)
    $role = $request->role ?? 'user';

    // find or create user
    $user = User::firstOrCreate(
        ['email' => $request->email_id],
        [
            'first_name'     => 'Guest',
            'last_name'      => 'User',
            'gender'         => 'N/A',
            'verified_email' => true,
            'role'           => $role,
            'password'       => bcrypt('otp_login_' . rand(1000, 9999))
        ]
    );

    // 🔑 Always sync role with request if different
    if ($user->role !== $role) {
        $user->update(['role' => $role]);
    }

    // 🚫 Recruiter must be approved
    if ($user->role === 'recruiter') {
        $recruiter = $user->recruiter;

        if (!$recruiter || $recruiter->status !== 'approved') {
            return response()->json([
                'success' => false,
                'message' => 'Your recruiter account is not approved yet. Current status: ' 
                             . ($recruiter->status ?? 'not found')
            ], 403);
        }
    }

    // ✅ log the user in
    Auth::login($user);

    // ✅ redirect based on saved role
    $redirectUrl = match ($user->role) {
        'admin'     => route('admin.dashboard'),
        'recruiter' => route('recruiters.dashboard'),
        default     => route('candidates.dashboard'),
    };

    return response()->json([
        'success'  => true,
        'message'  => 'Email OTP verified successfully',
        'user'     => $user,
        'redirect' => $redirectUrl
    ]);
}

}
