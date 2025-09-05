<?php

use App\Models\Group;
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
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(User::class)->nullable()->constrained()->nullOnDelete()->cascadeOnUpdate();
            $table->foreignIdFor(Group::class)->nullable()->constrained()->nullOnDelete()->cascadeOnUpdate();
            $table->string('full_name')->nullable();
            $table->string('initials');
            $table->string('education_level')->nullable(); // Например: магистр
            $table->boolean('is_curator')->default(false);
            $table->unique(['initials'], 'teachers_initials_unique');
            $table->timestamps();
            $table->softDeletes();
            
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};
