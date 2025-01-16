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
            $table->boolean('apply_blacklist')->default(false)->after('no_unicode');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('output_fields', function (Blueprint $table) {
            //
            $table->dropColumn('apply_blacklist');
        });
    }
};
