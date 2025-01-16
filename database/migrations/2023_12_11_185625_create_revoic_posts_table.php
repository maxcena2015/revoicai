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
        Schema::create('revoic_posts', function (Blueprint $table) {
            $table->id();
            $table->string('title_en')->index();
            $table->string('title_de')->index();
            $table->string('type')->index();
            $table->unsignedBigInteger('category_id')->nullable()->index();
            $table->mediumText('content_en')->nullable();
            $table->mediumText('content_de')->nullable();
            $table->string('cover_path_en')->nullable();
            $table->string('cover_path_de')->nullable();
            $table->unsignedBigInteger('create_user_id')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamps();

            $table->foreign('category_id')->references('id')->on('revoic_post_categories')->nullOnDelete();
            $table->foreign('create_user_id')->references('id')->on('users')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('revoic_posts');
    }
};
