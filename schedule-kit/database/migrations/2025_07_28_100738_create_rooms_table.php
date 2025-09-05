<?php

use App\Models\Teacher;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(Teacher::class)->nullable()->constrained()->nullOnDelete()->cascadeOnUpdate();
            $table->string('number')->unique(); // Номер аудитории: 101, A-23
            $table->string('name')->nullable(); // Название: "Лаборатория Cisco"
            $table->enum('type', ['Кабинет', 'Лаборатория', 'Лекционная', 'Компьютерный класс', 'Прочее']);
            $table->enum('building', ['Главный', 'IT-HUB', 'Общежитие']); // Корпус
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
