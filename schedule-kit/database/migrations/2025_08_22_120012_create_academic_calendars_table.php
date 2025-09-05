<?php

use App\Models\Group;
use App\Models\Specialty;
use App\Models\Subject;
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
        Schema::create('academic_calendars', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Group::class)->constrained()->cascadeOnDelete()->cascadeOnUpdate(); 
            $table->foreignIdFor(Specialty::class)->constrained()->cascadeOnDelete()->cascadeOnUpdate();
            $table->date('week_start'); 
            $table->date('week_end');  

            $table->string('code', 10); 
            // пример значения: "Т", "4.1", "5.3", "К", "АА", "ПА", "ҚА", "МК" и т.п.

            $table->enum('type', [
                'theory', 
                'final_certification', 
                'exam_intermediate', 
                'professional_practice',
                'educational_practice',
                'exam_final', 
                'diploma', 
                'holiday',
                'pre_dip_practice', 
                'dip_practice',
                'field fees',
                'technological practice',
                'vacation'
            ])->nullable();
            // тип учебного процесса (для удобства фильтрации)

            $table->foreignIdFor(Subject::class)->nullable()->constrained()->nullOnDelete(); 
            // если code = "4.1" и это практика по модулю, сюда можно связать с таблицей modules

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('academic_calendars');
    }
};
