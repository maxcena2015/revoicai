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
        Schema::create('amazon_marketplaces', function (Blueprint $table) {
            $table->id();
            $table->string('market')->index();
            $table->string('market_code')->index();
            $table->string('marketplace_id')->index();
            $table->string('region')->index();
            $table->text('description')->nullable();
            $table->string('seller_url')->nullable()->index();
            $table->string('vendor_url')->nullable()->index();
            $table->string('name')->nullable();
            $table->string('domain_name')->nullable()->index();
            $table->string('default_language_code')->nullable();
            $table->string('default_currency_code')->nullable();
            $table->boolean('active')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('amazon_marketplaces');
    }
};
