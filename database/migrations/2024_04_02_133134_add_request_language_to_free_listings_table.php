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
        Schema::table('free_listings', function (Blueprint $table) {
            $table->string('request_lang')->after('ip_address')->default('en');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('free_listings', function (Blueprint $table) {
            $table->dropColumn('request_lang');
        });
    }
};
