<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('otps', function (Blueprint $table) {
            if (!Schema::hasColumn('otps', 'email_id')) {
                $table->string('email_id')->nullable()->after('mobile_number');
            }

            if (!Schema::hasColumn('otps', 'is_mobile_verified')) {
                $table->boolean('is_mobile_verified')->default(false)->after('otp');
            }

            if (!Schema::hasColumn('otps', 'is_email_verified')) {
                $table->boolean('is_email_verified')->default(false)->after('is_mobile_verified');
            }
        });
    }

    public function down(): void
    {
        Schema::table('otps', function (Blueprint $table) {
            $table->dropColumn(['email_id', 'is_mobile_verified', 'is_email_verified']);
        });
    }
};
