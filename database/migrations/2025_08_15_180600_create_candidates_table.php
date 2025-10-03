<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('candidates', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            
            $table->string('gender');
            $table->string('mobile_number');
            $table->string('whatsapp_number');
            $table->string('email_id');
            $table->string('date_of_birth');
            $table->integer('height_cms');

            // Address section
            $table->string('district');
            $table->string('tehsil');
            $table->text('detail_address');
            $table->string('passport');
            $table->string('aadhaar_details');
            $table->string('pincode')->nullable();

            // Driving license
            $table->string('driving_license');
            $table->boolean('tvl_lv_national')->default(false);
            $table->boolean('tvl_lv_international')->default(false);
            $table->boolean('tvl_hv_national')->default(false);
            $table->boolean('tvl_hv_international')->default(false);
            $table->boolean('ntvl_mc_national')->default(false);
            $table->boolean('ntvl_mc_international')->default(false);
            $table->boolean('ntvl_fw_national')->default(false);
            $table->boolean('ntvl_fw_international')->default(false);
            $table->text('license_details')->nullable();

            // Qualification
            $table->string('qualification');
            $table->string('grad_pg_details')->nullable();

            // Work Experience
            $table->string('previous_work_experience');
            $table->integer('total_work_experience');
            $table->text('national_work_experience');
            $table->text('international_work_experience');

            // Languages
            $table->text('languages_known')->nullable();
            $table->text('other_languages_certifications')->nullable();

            // Job role
            $table->string('preferred_job_role');
            $table->text('additional_skills')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('candidates');
    }
};
