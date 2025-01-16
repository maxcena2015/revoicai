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
        Schema::table('job_prompt', function (Blueprint $table) {
            //
            $table->after('job_id', function ($table) {
                $table->unsignedBigInteger('output_format_id')->nullable();
                $table->mediumText('output_fields_in_response')->nullable();
            });

            $table->foreign('output_format_id')->references('id')->on('output_formats')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_prompt', function (Blueprint $table) {
            //
            $table->dropForeign(['output_format_id']);
            $table->dropColumn('output_format_id');
            $table->dropColumn('output_fields_in_response');
        });
    }
};
