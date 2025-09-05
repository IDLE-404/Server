<?php

use App\Models\Group;
use App\Models\Specialty;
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
        Schema::create('students', function (Blueprint $table) {
            $table->id();

            // ФИО
            $table->string('last_name');
            $table->string('first_name');
            $table->string('middle_name')->nullable(); // отчество

            // Связь с пользователем (аккаунтом)
            $table->foreignIdFor(User::class)->constrained()->cascadeOnDelete()->cascadeOnUpdate();

            // Специальность
            $table->foreignIdFor(Specialty::class)->constrained()->cascadeOnDelete()->cascadeOnUpdate();

            // Группа
            $table->foreignIdFor(Group::class)->nullable()->constrained()->nullOnDelete()->cascadeOnUpdate();

            // Курс (1, 2, 3, 4)
            $table->unsignedTinyInteger('year');

            // Дата поступления
            $table->date('admission_date');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
