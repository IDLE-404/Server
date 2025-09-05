<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('curricula', function (Blueprint $table) {
            // Добавляем новые связи (nullable, чтобы не упало на старых данных)
            $table->unsignedBigInteger('course_semester_plan_id')->nullable()->after('id');
            $table->unsignedBigInteger('by_curriculum_id')->nullable()->after('course_semester_plan_id');
            $table->unsignedBigInteger('current_academic_year_id')->nullable()->after('by_curriculum_id');
            // $table->unsignedBigInteger('semester_id')->nullable()->after('current_academic_year_id');

            // Определяем foreign keys
            $table->foreign('course_semester_plan_id')->references('id')->on('course_semester_plans')->nullOnDelete();
            $table->foreign('by_curriculum_id')->references('id')->on('by_curriculums')->nullOnDelete();
            $table->foreign('current_academic_year_id')->references('id')->on('current_academic_years')->nullOnDelete();
            // $table->foreign('semester_id')->references('id')->on('semesters')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('curricula', function (Blueprint $table) {
            $table->dropForeign(['course_semester_plan_id']);
            $table->dropForeign(['by_curriculum_id']);
            $table->dropForeign(['current_academic_year_id']);
            $table->dropForeign(['semester_id']);

            $table->dropColumn([
                'course_semester_plan_id',
                'by_curriculum_id',
                'current_academic_year_id',
                'semester_id',
            ]);
        });
    }
};
