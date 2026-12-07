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
        Schema::create('program_enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('program_id')->constrained()->cascadeOnDelete();
            $table->foreignId('curriculum_id')->nullable()->constrained('curricula')->nullOnDelete();
            $table->foreignId('program_track_id')->nullable()->constrained()->nullOnDelete(); // habilitação do aluno
            $table->foreignId('current_cycle_id')->nullable()->constrained('program_cycles')->nullOnDelete(); // ciclo/série atual
            $table->string('registration_number')->nullable();
            $table->date('enrolled_on');
            $table->date('expected_end_on')->nullable();
            $table->date('completed_on')->nullable();
            $table->string('status')->default('active'); // active|locked|graduated|dropped|transferred
            $table->timestamps();
            $table->softDeletes();
            $table->unique(['student_id', 'program_id', 'enrolled_on']);
            $table->unique(['program_id', 'registration_number']);
            $table->index(['program_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('program_enrollments');
    }
};
