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
        Schema::create('jobs_revoic', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->unsignedBigInteger('team_id')->nullable();
            $table->string('type');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->integer('total_items')->nullable();
            $table->integer('successful_items')->nullable();
            $table->integer('failed_items')->nullable();
            $table->integer('credits_used')->nullable();
            $table->integer('status')->default(0);
            $table->timestamps();

            $table->foreign('team_id')->references('id')->on('teams')->nullOnDelete();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jobs_revoic');
    }
};
