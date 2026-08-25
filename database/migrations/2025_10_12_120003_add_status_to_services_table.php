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
        Schema::table('paid_services', function (Blueprint $table) {
            $table->boolean('status')->default(1)->after('price');
        });
        Schema::table('human_resource_services', function (Blueprint $table) {
            $table->boolean('status')->default(1)->after('job_advantages_en');
        });
        Schema::table('subscription_services', function (Blueprint $table) {
            $table->boolean('status')->default(1)->after('period_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('paid_services', function (Blueprint $table) {
            //
        });
    }
};
