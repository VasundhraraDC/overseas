<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('candidates', function (Blueprint $table) {
        $table->string('national_work_experience')->nullable()->change();
        $table->string('international_work_experience')->nullable()->change();
        $table->string('languages_known')->nullable()->change();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
