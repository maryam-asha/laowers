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
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('location_id');
            $table->foreign('location_id')->references('id')->on('locations')->cascadeOnDelete();
            $table->string('title_ar');
            $table->string('title_en');
            $table->string('title_tr');
            $table->string('short_description_ar');
            $table->string('short_description_en');
            $table->string('short_description_tr');
            $table->mediumText('description_ar');
            $table->mediumText('description_en');
            $table->mediumText('description_tr');
            $table->string('primary_image');
            $table->string('url')->nullable();
            $table->boolean('open')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
