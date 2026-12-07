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
        Schema::create('offering_enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_enrollment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('class_offering_id')->constrained()->cascadeOnDelete();
            $table->foreignId('class_enrollment_id')->nullable()->constrained()->nullOnDelete();
            $table->date('starts_on')->nullable();    // modo "anytime": datas individuais
            $table->date('ends_on')->nullable();
            $table->string('status')->default('enrolled'); // enrolled|approved|failed|dropped|exempted
            $table->decimal('final_grade', 5, 2)->nullable();
            $table->decimal('attendance_percent', 5, 2)->nullable();
            $table->timestamps();
            $table->unique(['program_enrollment_id', 'class_offering_id'], 'offering_enroll_unique');
            $table->index(['class_offering_id', 'status']); // relatórios de frequência/notas por oferta
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offering_enrollments');
    }
};
