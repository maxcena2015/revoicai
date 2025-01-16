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
        Schema::table('job_batches', function (Blueprint $table) {
            //
            $table->unsignedBigInteger('free_listing_id')->after('job_revoic_id')->nullable();
            $table->foreign('free_listing_id')->references('id')->on('free_listings')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_batches', function (Blueprint $table) {
            //
            $table->dropForeign(['free_listing_id']);
            $table->dropColumn('free_listing_id');
        });
    }
};
