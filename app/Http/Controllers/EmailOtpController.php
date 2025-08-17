<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Otp;
use App\Models\Candidate;
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;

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

        // Save or update OTP for this email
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
            'otp'      => 'required|digits:4'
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

        // Find or create candidate
        $candidate = Candidate::firstOrCreate(
            ['email_id' => $request->email_id],
            [
                'name'   => 'Guest User',
                'gender' => 'N/A'
            ]
        );

        $candidate->update(['verified_email' => true]);

        return response()->json([
            'success'   => true,
            'message'   => 'Email OTP verified successfully',
            'candidate' => $candidate
        ]);
    }
}
