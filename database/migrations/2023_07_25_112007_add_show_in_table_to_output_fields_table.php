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
        Schema::table('output_fields', function (Blueprint $table) {
            //
            $table->after('is_active', function ($table) {
                $table->boolean('show_in_table')->default(false);
                $table->boolean('predefined_job')->default(false);
            });
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('output_fields', function (Blueprint $table) {
            //
            $table->dropColumn('show_in_table');
            $table->dropColumn('predefined_job');
        });
    }
};
