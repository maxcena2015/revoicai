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
            $table->after('is_array', function ($table) {
                $table->boolean('no_commas')->default(false);
                $table->boolean('no_stop_words')->default(false);
                $table->boolean('no_duplicates')->default(false);
                $table->boolean('no_unicode')->default(false);
                $table->integer('max_bytes')->default(0);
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
            $table->dropColumn('no_commas');
            $table->dropColumn('no_stop_words');
            $table->dropColumn('no_duplicates');
            $table->dropColumn('no_unicode');
            $table->dropColumn('max_bytes');
        });
    }
};
