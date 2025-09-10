<?php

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
        Schema::create('vacations', function (Blueprint $table) {
            $table->id(); // bigint, unsigned, auto_increment
            $table->string('name'); // varchar(255), название каникул
            $table->date('start_date'); // дата начала каникул
            $table->date('end_date'); // дата окончания каникул
            $table->text('description')->nullable(); // описание, опционально
            $table->boolean('is_recurring')->default(0); // повторяются ли ежегодно
            $table->foreignId('academic_year_id')->nullable()->constrained('current_academic_years')->onDelete('set null'); // связь с учебным годом
            $table->timestamps(); // created_at, updated_at
            $table->softDeletes(); // deleted_at для мягкого удаления
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vacations');
    }
};
