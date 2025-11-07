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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->string('slug');
            $table->string('short_content')->default('It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout.');
            $table->string('link')->default("https://mjcsalon.goasso.org");
            $table->string('color')->default("#00006e");
            $table->string('text_color')->default("#fcfbf7");
            $table->string('img');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
