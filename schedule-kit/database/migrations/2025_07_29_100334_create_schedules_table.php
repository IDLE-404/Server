<?php

use App\Models\CurrentAcademicYear;
use App\Models\Group;
use App\Models\Holiday;
use App\Models\Room;
use App\Models\Semester;
use App\Models\SubgroupAssignments;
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
        Schema::create('schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Subject::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Teacher::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Group::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Room::class)->nullable()->constrained()->nullOnDelete();
            $table->foreignIdFor(Semester::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(Holiday::class)->constrained()->cascadeOnDelete();
            $table->foreignIdFor(SubgroupAssignments::class)->nullable()->constrained()->nullOnDelete();
            $table->foreignIdFor(CurrentAcademicYear::class)->constrained()->cascadeOnDelete();

            $table->enum('day_of_week', ['Пн', 'Вт', 'Ср', 'Чт', 'Пт']);
            $table->unsignedTinyInteger('lesson_number'); // 1-я пара, 2-я и т.д.
            $table->time('start_time');
            $table->time('end_time');

            // индексы
            $table->index('day_of_week'); 
            $table->index('lesson_number');
            $table->index(['group_id', 'semester_id']); 
            
            $table->unique(
                ['group_id', 'day_of_week', 'lesson_number', 'semester_id', 'current_academic_year_id'],
                'unique_schedule_slot'
            );


            $table->timestamps();
            $table->softDeletes();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('schedules');
    }
};
