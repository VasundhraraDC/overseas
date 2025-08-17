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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('gender')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('mobile_number')->nullable();
            $table->string('whatsapp_number')->nullable();
            $table->string('email')->unique();
            $table->integer('height_in_cms')->nullable();
            $table->string('address_of_candidate')->nullable();
            $table->string('district')->nullable();
            $table->string('tehsil')->nullable();
            $table->string('detail_address_for_communication')->nullable();
            $table->string('passport')->nullable();
            $table->text('aadhaar_details')->nullable();
            $table->string('driving_license')->nullable();
            $table->string('qualification')->nullable();
            $table->text('graduation_post_graduation_details')->nullable();
            $table->text('previous_work_experience')->nullable();
            $table->string('total_work_experience')->nullable();
            $table->text('national_work_experience_details')->nullable();
            $table->text('international_work_experience_details')->nullable();
            $table->text('languages_known')->nullable();
            $table->text('other_languages_and_certifications')->nullable();
            $table->string('preferred_job_role')->nullable();
            $table->text('additional_skills')->nullable();
            $table->string('pincode')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
