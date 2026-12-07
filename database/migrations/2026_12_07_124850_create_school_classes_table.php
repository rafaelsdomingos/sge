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
        Schema::create('school_classes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained()->cascadeOnDelete(); // "só existe para"
            $table->foreignId('curriculum_id')->nullable()->constrained('curricula')->nullOnDelete();
            $table->foreignId('start_cycle_id')->nullable()->constrained('program_cycles')->nullOnDelete(); // ciclo inicial da turma
            $table->foreignId('academic_term_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');                    // 6º A | Cálculo I - T01 | Dança de salão 2027
            $table->string('code')->nullable();
            $table->string('shift')->nullable();       // morning|afternoon|evening|full
            $table->date('starts_on');
            $table->unsignedSmallInteger('periods_count')->default(1); // quantos ciclos a turma percorre
            $table->date('ends_on')->nullable();       // calculada, pode ser ajustada
            $table->unsignedSmallInteger('capacity')->nullable();
            $table->date('enrollment_opens_on')->nullable();
            $table->date('enrollment_closes_on')->nullable();
            $table->string('status')->default('planned'); // planned|open|in_progress|finished|cancelled
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['program_id', 'code']);
            $table->index(['program_id', 'status']);
            $table->index('academic_term_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('school_classes');
    }
};
