<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Otp;
use App\Models\User;   // ✅ using users table now
use Carbon\Carbon;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth; // ✅ add this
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

        $otp = rand(1111, 9999);

        // Save or update OTP
        Otp::updateOrCreate(
            ['mobile_number' => $request->mobile_number],
            [
                'otp' => $otp,
                'is_verified' => false,
                'expires_at' => Carbon::now()->addMinutes(5)
            ]
        );

        $msg = "Dear user, " . $otp . " is the OTP to verify your mobile number. DATACD";

        // 🔑 You already have these in .env (recommended)
        $username   = env('SMSGW_USERNAME', 'DATACODE');
        $password   = env('SMSGW_PASSWORD', '654654');
        $sender     = env('SMSGW_SENDER', 'DATACD');
        $peId       = env('SMSGW_PE_ID', '1701163730646150667');
        $templateId = env('SMSGW_TEMPLATE_ID', '1707170054336183594');

        $url = "http://web.smsgw.in/smsapi/httpapi.jsp?"
            . "username=" . urlencode($username)
            . "&password=" . urlencode($password)
            . "&from=" . urlencode($sender)
            . "&to=" . urlencode($request->mobile_number)
            . "&text=" . urlencode($msg)
            . "&coding=0"
            . "&pe_id=" . urlencode($peId)
            . "&template_id=" . urlencode($templateId);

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
     * Verify OTP and login user
     */
   // ✅ Verify OTP and login user
public function verifyOtp(Request $request)
{
    $request->validate([
        'mobile_number' => 'required|digits:10',
        'otp'           => 'required|digits:4',
        'role'          => 'required|in:user,recruiter,admin',
    ]);

    $otpRecord = Otp::where('mobile_number', $request->mobile_number)
        ->where('otp', $request->otp)
        ->first();

    if (!$otpRecord) {
        return response()->json(['success' => false, 'message' => 'Invalid OTP']);
    }

    if (now()->greaterThan($otpRecord->expires_at)) {
        return response()->json(['success' => false, 'message' => 'OTP expired']);
    }

    $otpRecord->update(['is_verified' => true]);

    $role = $request->role;

    // ✅ Check if user exists
    $user = User::where('mobile_number', $request->mobile_number)->first();

    if ($user) {
        // ❌ Prevent role mismatch login
        if ($user->role !== $role) {
            return response()->json([
                'success' => false,
                'message' => "This number is registered as '{$user->role}', not '{$role}'."
            ]);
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

    } else {
        // ✅ Create new user with selected role
        $user = User::create([
            'mobile_number' => $request->mobile_number,
            'first_name'    => 'Guest',
            'last_name'     => 'User',
            'verified'      => true,
            'role'          => $role,
            'email'         => $request->mobile_number . '@temp.local', // 👈 FIX added
            'password'      => bcrypt('otp_login_' . rand(1000, 9999))
        ]);
    }

    Auth::login($user);

    // ✅ Redirect based on real role
    $redirectUrl = match ($user->role) {
        'admin'     => route('admin.dashboard'),
        'recruiter' => route('recruiters.dashboard'),
        'user'      => route('candidates.dashboard'),
        default     => route('candidates.dashboard'),
    };

    return response()->json([
        'success'  => true,
        'message'  => 'OTP verified successfully',
        'user'     => $user,
        'redirect' => $redirectUrl
    ]);
}



}
