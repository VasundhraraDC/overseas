<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin($role)
    {
        if (!in_array($role, ['user', 'recruiter', 'admin'])) {
            abort(404);
        }
        return view('auth.login', compact('role'));
    }
}
