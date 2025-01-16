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
        Schema::create('output_fields', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->unsignedBigInteger('output_format_id');
            $table->string('type');
            $table->text('description');
            $table->boolean('required')->default(false);
            $table->boolean('is_active')->default(false);
            $table->timestamps();

            $table->foreign('output_format_id')->references('id')->on('output_formats')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('output_fields');
    }
};
