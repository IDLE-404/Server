<?php

use App\Models\Curriculum;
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
        Schema::create('by_curricula', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Curriculum::class)->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->decimal('credits', 6, 1)->nullable();
            $table->decimal('total_hours', 6, 1)->nullable();
            $table->decimal('theory_hours', 6, 1)->nullable();
            $table->decimal('lab_practical_hours', 6, 1)->nullable();
            $table->decimal('coursework', 6, 1)->nullable();
            $table->decimal('internship', 6, 1)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('by_curriculums');
    }
};
