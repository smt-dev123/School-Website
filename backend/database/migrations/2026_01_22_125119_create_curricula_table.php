<?php

use App\Models\AdditionalSubject;
use App\Models\CoreSubject;
use App\Models\GradeLevel;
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
        Schema::create('curricula', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description')->nullable();
            $table->foreignIdFor(model: CoreSubject::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(model: AdditionalSubject::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(model: GradeLevel::class)->constrained()->cascadeOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('curricula');
    }
};
