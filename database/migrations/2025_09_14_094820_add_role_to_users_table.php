<?php use Illuminate\Database\Migrations\Migration; use 
Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema; 
return new class extends Migration {
    public function up(): void {
        // Only add the column if it doesn't exist yet
        if (!Schema::hasColumn('users', 'role')) { Schema::table('users', 
            function (Blueprint $table) {
                $table->enum('role', ['user', 'recruiter', 'admin']) 
                      ->default('user') ->after('password');
            });
        }
    }
    public function down(): void {
        // Only drop if it exists (keeps rollback safe)
        if (Schema::hasColumn('users', 'role')) { Schema::table('users', function 
            (Blueprint $table) {
                $table->dropColumn('role');
            });
        }
    }
};
