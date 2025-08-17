<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Otp extends Model
{
    protected $fillable = ['mobile_number',
        'email_id',
        'otp',
        'is_mobile_verified',
        'is_email_verified',
        'expires_at'];
}