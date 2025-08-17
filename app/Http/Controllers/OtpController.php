<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Otp;
use App\Models\Candidate;
use Carbon\Carbon;

class OtpController extends Controller
{
    /**
     * Send OTP to mobile number
     */
    public function sendOtp(Request $request)
    {
        $request->validate([
            'mobile_number' => 'required|digits:10'
        ]);

        $otp = rand(1111, 9999); // 4 digit OTP like reference code

        // Save or update OTP
        Otp::updateOrCreate(
            ['mobile_number' => $request->mobile_number],
            [
                'otp' => $otp,
                'is_verified' => false,
                'expires_at' => Carbon::now()->addMinutes(5)
            ]
        );

        // SMS content
        $msg = "Dear user, " . $otp . " is the OTP to verify your mobile number. DATACD";

        // SMS Gateway credentials (store in .env file)
        $username   = env('SMSGW_USERNAME', 'DATACODE');
        $password   = env('SMSGW_PASSWORD', '654654');
        $sender     = env('SMSGW_SENDER', 'DATACD');
        $peId       = env('SMSGW_PE_ID', '1701163730646150667');
        $templateId = env('SMSGW_TEMPLATE_ID', '1707170054336183594');

        // Build query string
        $url = "http://web.smsgw.in/smsapi/httpapi.jsp?"
            . "username=" . urlencode($username)
            . "&password=" . urlencode($password)
            . "&from=" . urlencode($sender)
            . "&to=" . urlencode($request->mobile_number)
            . "&text=" . urlencode($msg)
            . "&coding=0"
            . "&pe_id=" . urlencode($peId)
            . "&template_id=" . urlencode($templateId);

        // Send request using cURL
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($ch);
        curl_close($ch);

        return response()->json([
            'success' => true,
            'message' => 'OTP sent successfully',
            'gateway_response' => $response
        ]);
    }

    /**
     * Verify OTP and login candidate
     */
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'mobile_number' => 'required|digits:10',
            'otp' => 'required|digits:4'
        ]);

        $otpRecord = Otp::where('mobile_number', $request->mobile_number)
                        ->where('otp', $request->otp)
                        ->first();

        if (!$otpRecord) {
            return response()->json(['success' => false, 'message' => 'Invalid OTP'], 400);
        }

        if (now()->greaterThan($otpRecord->expires_at)) {
            return response()->json(['success' => false, 'message' => 'OTP expired'], 400);
        }

        $otpRecord->update(['is_verified' => true]);

        // Find or create candidate
        $candidate = Candidate::firstOrCreate(
            ['mobile_number' => $request->mobile_number],
            ['name' => 'Guest User']
        );

        $candidate->update(['verified' => true]);

        return response()->json([
            'success' => true,
            'message' => 'OTP verified successfully',
            'candidate' => $candidate
        ]);
    }
}
