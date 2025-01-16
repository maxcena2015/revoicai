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
            $table->after('trim_end', function ($table) {
                $table->integer('listing_min_bytes')->default(0);
                $table->integer('listing_max_bytes')->default(0);
                $table->boolean('listing_each_item')->default(false);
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
            $table->dropColumn('listing_min_bytes');
            $table->dropColumn('listing_max_bytes');
            $table->dropColumn('listing_each_item');
        });
    }
};
