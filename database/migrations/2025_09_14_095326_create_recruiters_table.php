<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recruiters', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // relation with users table

            // Section A: Organization Details
            $table->string('agency_name');
            $table->enum('organization_type', ['Proprietorship','Partnership','Pvt Ltd','Govt Org','Other']);
            $table->string('registration_number')->nullable();
            $table->date('date_of_incorporation')->nullable();
            $table->string('pan_number')->nullable();
            $table->string('gst_number')->nullable();
            $table->text('registered_office_address')->nullable();
            $table->text('branch_offices')->nullable();

            // Section B: Contact Details
            $table->string('authorized_name');
            $table->string('designation')->nullable();
            $table->string('mobile_number');
            $table->string('email');
            $table->string('alternate_contact')->nullable();

            // Section C: Emigration Registration
            $table->string('ra_number')->nullable();
            $table->date('valid_till')->nullable();
            $table->string('ra_certificate')->nullable(); // file path

            // Section D: Nature of Recruitment
            $table->string('sectors')->nullable(); // comma separated
            $table->string('countries')->nullable();
            $table->integer('avg_candidates_per_year')->nullable();
            $table->boolean('partnering_with_foreign_employers')->default(false);
            $table->string('mou_contract')->nullable(); // file path

            // Section E: Document Checklist
            $table->string('company_registration_certificate')->nullable();
            $table->string('pan_card_file')->nullable();
            $table->string('gst_certificate_file')->nullable();
            $table->string('emigration_certificate_file')->nullable();
            $table->string('mou_agreement_file')->nullable();
            $table->string('company_profile_file')->nullable();
            $table->string('office_photos')->nullable();
            $table->string('authorized_signatory_id')->nullable();

            $table->timestamps();

            // foreign key
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recruiters');
    }
};
