<?php

use App\Models\Curriculum;
use App\Models\Group;
use App\Models\Semester;
use App\Models\Subject;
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
        Schema::create('subgroup_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Curriculum::class)->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->foreignIdFor(Teacher::class)->nullable()->constrained()->nullOnDelete()->cascadeOnUpdate();
            $table->foreignIdFor(Semester::class)->nullable()->constrained()->nullOnDelete()->cascadeOnUpdate();
            $table->decimal("lab_practical_hours", 6, 1)->nullable();
            $table->decimal("of_which_term_paper_project", 6, 1)->nullable();
            $table->decimal("project_paper_review", 6, 1)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subgroup_assignments');
    }
};
