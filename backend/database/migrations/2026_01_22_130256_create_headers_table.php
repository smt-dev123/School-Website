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
        Schema::create('headers', function (Blueprint $table) {
            $table->id();
            $table->string('home');
            $table->string('curriculum');
            $table->string('exam');
            $table->string('club');
            $table->string('blog');
            $table->string('contact');
            $table->string('about');
            $table->text('footer');
            $table->text('home_description')->nullable();
            $table->text('curriculum_description')->nullable();
            $table->text('exam_description')->nullable();
            $table->text('club_description')->nullable();
            $table->text('blog_description')->nullable();
            $table->text('contact_description')->nullable();
            $table->text('about_description')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('headers');
    }
};
