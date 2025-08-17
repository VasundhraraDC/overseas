<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AadhaarController;
use App\Http\Controllers\RegistrationController;

//use App\Http\Controllers\OtpController;



Route::get('/', function () {
    return view('welcome');
});

// Route::get('/login', function () {
//     return view('auth.login');
// })->name('login');

// Route::get('/register', [AadhaarController::class, 'showForm'])
//     ->name('register.form');

// Route::post('/register', [RegistrationController::class, 'store'])
//     ->name('register.store');

// // AJAX endpoints for decoding
// Route::post('/parse-qr-image', [AadhaarController::class, 'parseQrImage'])
//     ->name('aadhaar.parseQrImage'); // ✅ match Blade name
// Route::post('/parse-xml', [AadhaarController::class, 'parseXml'])
//     ->name('aadhaar.parseXml'); // ✅ match Blade name


/////////////////////////////////////////////////////////////////////////////////////////////


// use Illuminate\Support\Facades\Route;
// use App\Http\Controllers\AadhaarController;
// use App\Http\Controllers\RegistrationController;

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', [AadhaarController::class, 'showForm'])
    ->name('register.form');

Route::post('/register', [RegistrationController::class, 'store'])
    ->name('register.store');

Route::post('/parse-qr-image', [AadhaarController::class, 'parseQrImage'])
    ->name('aadhaar.parseQrImage');

Route::post('/parse-xml', [AadhaarController::class, 'parseXml'])
    ->name('aadhaar.parseXml');
