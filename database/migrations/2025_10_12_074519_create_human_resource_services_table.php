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
        Schema::create('human_resource_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained()->cascadeOnDelete();
            $table->json('name');
            $table->json('description')->nullable();
            $table->string('image')->nullable();
            $table->json('job_title')->nullable();
            $table->json('location')->nullable();
            $table->enum('job_type', ['part_time', 'full_time','remotely'])->default('full_time');
            $table->json('job_description')->nullable();
            $table->json('job_responsibilities_ar')->nullable();
            $table->json('job_responsibilities_en')->nullable();
            $table->json('job_requirements_ar')->nullable();
            $table->json('job_requirements_en')->nullable();
            $table->json('job_advantages_ar')->nullable();
            $table->json('job_advantages_en')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('human_resource_services');
    }
};
