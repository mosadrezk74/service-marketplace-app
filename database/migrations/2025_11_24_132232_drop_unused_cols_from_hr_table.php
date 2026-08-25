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
        Schema::table('human_resource_services', function (Blueprint $table) {
            $table->dropColumn('job_title');
            $table->dropColumn('location');
            $table->dropColumn('job_type');
            $table->dropColumn('job_description');
            $table->dropColumn('job_responsibilities_ar');
            $table->dropColumn('job_responsibilities_en');
            $table->dropColumn('job_requirements_ar');
            $table->dropColumn('job_requirements_en');
            $table->dropColumn('job_advantages_ar');
            $table->dropColumn('job_advantages_en');
            $table->dropColumn('salary');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('human_resource_services', function (Blueprint $table) {
            $table->string('job_title');
            $table->string('location');
            $table->string('job_type');
            $table->string('job_description');
            $table->string('job_responsibilities_ar');
            $table->string('job_responsibilities_en');
            $table->string('job_requirements_ar');
            $table->string('job_requirements_en');
            $table->string('job_advantages_ar');
            $table->string('job_advantages_en');
            $table->string('salary');
        });
    }
};
