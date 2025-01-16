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
        Schema::create('amazon_credential_amazon_marketplace', function (Blueprint $table) {
            $table->id();
            $table->foreignId('credential_id');
            $table->foreignId('marketplace_id');
            $table->timestamps();

            $table->foreign('credential_id')->references('id')->on('amazon_credentials')->onDelete('cascade');
            $table->foreign('marketplace_id')->references('id')->on('amazon_marketplaces')->onDelete('cascade');

            $table->unique(['credential_id', 'marketplace_id'], 'amazon_credential_marketplace_unique_ids');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('amazon_credential_amazon_marketplace');
    }
};
