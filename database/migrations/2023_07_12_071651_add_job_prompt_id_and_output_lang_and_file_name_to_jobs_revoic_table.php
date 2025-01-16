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
        Schema::table('jobs_revoic', function (Blueprint $table) {
            //
            $table->string('output_lang')->nullable()->after('total_items');
            $table->string('file_name')->nullable()->after('output_lang');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jobs_revoic', function (Blueprint $table) {
            //
            $table->dropColumn('output_lang');
            $table->dropColumn('file_name');
        });
    }
};
