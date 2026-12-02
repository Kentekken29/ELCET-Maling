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
        Schema::table('certificates', function (Blueprint $table) {
            $table->boolean('is_archived')->default(false);
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->boolean('is_archived')->default(false);
        });

        Schema::table('enrollments', function (Blueprint $table) {
            $table->string('status')->default('active');
        });

        Schema::table('students', function (Blueprint $table) {
            $table->boolean('is_active')->default(true);
        });

        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_active')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });

        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });

        Schema::table('enrollments', function (Blueprint $table) {
            $table->dropColumn('status');
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn('is_archived');
        });

        Schema::table('certificates', function (Blueprint $table) {
            $table->dropColumn('is_archived');
        });
    }
};
