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
        Schema::create('course_semester_plans', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Curriculum::class)->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->decimal('exams', 6, 1)->nullable();
            $table->decimal('pass', 6, 1)->nullable();
            $table->decimal('coursework', 6, 1)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_semester_plans');
    }
};
