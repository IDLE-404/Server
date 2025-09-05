<?php

use App\Models\Teacher;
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
        Schema::create('teacher_degrees', function (Blueprint $table) {
            $table->id();
            // Связь с преподавателем
            $table->foreignIdFor(Teacher::class)->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            
            $table->string('degree_title');        // Например: "Информатика"
            $table->string('institution_name');    // Где учился (опционально)
            $table->year('graduation_year')->nullable(); // Год окончания
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teacher_degrees');
    }
};
