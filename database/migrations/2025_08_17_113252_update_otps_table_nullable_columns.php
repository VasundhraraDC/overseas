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
            $table->string('mobile_number', 15)->nullable()->change();
            $table->string('email_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('otps', function (Blueprint $table) {
            $table->string('mobile_number', 15)->nullable(false)->change();
            $table->string('email_id')->nullable(false)->change();
        });
    }
};
