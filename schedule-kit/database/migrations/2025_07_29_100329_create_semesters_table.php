<?php

use App\Models\Curriculum;
use App\Models\SubgroupAssignments;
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
        Schema::create('semesters', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Curriculum::class)->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->unsignedTinyInteger("number_semester");
            $table->decimal("weeks_count", 6, 1)->nullable();
            $table->decimal("weekly_hours", 6, 1)->nullable();
            $table->decimal("total_hours", 6, 1)->nullable();
            $table->decimal("theoretical_hours", 6, 1)->nullable();
            $table->decimal("lab_practical_hours", 6, 1)->nullable();
            $table->decimal("of_which_term_paper_project", 6, 1)->nullable();
            $table->decimal("project_paper_review", 6, 1)->nullable();
            $table->decimal("internship", 6, 1)->nullable();
            $table->decimal("consultations", 6, 1)->nullable();
            $table->decimal("exams", 6, 1)->nullable();

            // вычисляемое поле
            $table->decimal('hours_by_semester', 8, 1)
            ->storedAs('
                (COALESCE(weeks_count,0) * COALESCE(weekly_hours,0)) +
                COALESCE(total_hours,0) +
                COALESCE(theoretical_hours,0) +
                COALESCE(lab_practical_hours,0) +
                COALESCE(of_which_term_paper_project,0) +
                COALESCE(project_paper_review,0) +
                COALESCE(internship,0) +
                COALESCE(consultations,0) +
                COALESCE(exams,0)
            ')->nullable();


            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('semesters');
    }
};
