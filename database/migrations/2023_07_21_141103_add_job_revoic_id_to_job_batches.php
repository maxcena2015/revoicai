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
            $table->unsignedBigInteger('job_revoic_id')->after('name')->nullable();
            $table->foreign('job_revoic_id')->references('id')->on('jobs_revoic')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_batches', function (Blueprint $table) {
            //
            $table->dropForeign(['job_revoic_id']);
            $table->dropColumn('job_revoic_id');
        });
    }
};
