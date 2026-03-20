<?php

use App\Models\Image;
use App\Models\LatestNewTag;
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
        Schema::create('latest_news', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(LatestNewTag::class)->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description');
            $table->string('slug')->unique();
            $table->boolean('is_active')->default(true);
            $table->foreignIdFor(Image::class)->nullable()->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('latest_news');
    }
};
