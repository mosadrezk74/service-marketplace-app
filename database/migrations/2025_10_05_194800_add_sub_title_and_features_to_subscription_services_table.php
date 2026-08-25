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
        Schema::table('subscription_services', function (Blueprint $table) {
            $table->json('sub_title')->after('description')->nullable();
            $table->json('features_ar')->after('sub_title')->nullable();
            $table->json('features_en')->after('features_ar')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subscription_services', function (Blueprint $table) {
            //
        });
    }
};
