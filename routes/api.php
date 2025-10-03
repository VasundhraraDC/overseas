<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OtpController;
use App\Http\Controllers\EmailOtpController;

// Route::post('/send-otp', [OtpController::class, 'sendOtp']);
// Route::post('/verify-otp', [OtpController::class, 'verifyOtp']);

// // Email OTP
// Route::post('/send-email-otp', [EmailOtpController::class, 'sendEmailOtp']);
// Route::post('/verify-email-otp', [EmailOtpController::class, 'verifyEmailOtp']);

Route::get('/test-api', function () {
    return response()->json(['message' => 'API routes working!']);
});
