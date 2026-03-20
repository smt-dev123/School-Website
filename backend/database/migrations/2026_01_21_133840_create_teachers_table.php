<?php

use App\Models\Image;
use App\Models\TeacherRole;
use App\Models\User;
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
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(TeacherRole::class)->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('gender');
            $table->string('phone');
            $table->string('email')->unique();
            $table->date('dob');
            $table->string('position');
            $table->string('about');
            $table->foreignIdFor(Image::class)->nullable()->constrained()->cascadeOnDelete();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};
