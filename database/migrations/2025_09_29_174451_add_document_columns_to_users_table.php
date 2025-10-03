<?php use Illuminate\Database\Migrations\Migration; use 
Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema; 
return new class extends Migration {
    public function up(): void {
        // ---- role (guarded) ----
       
        // ---- profile_image (optional; add only if missing) ----
        if (!Schema::hasColumn('users', 'profile_image')) { 
            Schema::table('users', function (Blueprint $table) {
                $table->string('profile_image', 2048)->nullable();
            });
        }
        // ---- document path columns (each guarded) ----
        if (!Schema::hasColumn('users', 'resume_file')) { Schema::table('users', 
            function (Blueprint $table) {
                // store relative paths like 'candidates/abc.pdf'
                $table->string('resume_file', 2048)->nullable();
            });
        }
        if (!Schema::hasColumn('users', 'passport_copy')) { 
            Schema::table('users', function (Blueprint $table) {
                $table->string('passport_copy', 2048)->nullable();
            });
        }
        if (!Schema::hasColumn('users', 'visa_or_work_permit')) { 
            Schema::table('users', function (Blueprint $table) {
                $table->string('visa_or_work_permit', 2048)->nullable();
            });
        }
        if (!Schema::hasColumn('users', 'education_certificates')) { 
            Schema::table('users', function (Blueprint $table) {
                $table->string('education_certificates', 2048)->nullable();
            });
        }
        if (!Schema::hasColumn('users', 'photograph')) { Schema::table('users', 
            function (Blueprint $table) {
                $table->string('photograph', 2048)->nullable();
            });
        }
    }
    public function down(): void {
        // Drop columns only if they exist (keeps rollback safe)
        if (Schema::hasColumn('users', 'photograph')) { Schema::table('users', 
            function (Blueprint $table) {
                $table->dropColumn('photograph');
            });
        }
        if (Schema::hasColumn('users', 'education_certificates')) { 
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('education_certificates');
            });
        }
        if (Schema::hasColumn('users', 'visa_or_work_permit')) { 
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('visa_or_work_permit');
            });
        }
        if (Schema::hasColumn('users', 'passport_copy')) { Schema::table('users', 
            function (Blueprint $table) {
                $table->dropColumn('passport_copy');
            });
        }
        if (Schema::hasColumn('users', 'resume_file')) { Schema::table('users', 
            function (Blueprint $table) {
                $table->dropColumn('resume_file');
            });
        }
        if (Schema::hasColumn('users', 'profile_image')) { Schema::table('users', 
            function (Blueprint $table) {
                $table->dropColumn('profile_image');
            });
        }
       
    }
};
