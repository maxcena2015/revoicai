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
        Schema::table('job_items', function (Blueprint $table) {
            //
            $table->after('row', function ($table) {
                $table->integer('prompt_tokens')->nullable();
                $table->integer('completion_tokens')->nullable();
                $table->integer('total_tokens')->nullable();
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_items', function (Blueprint $table) {
            //
            $table->dropColumn('prompt_tokens');
            $table->dropColumn('completion_tokens');
            $table->dropColumn('total_tokens');
        });
    }
};
