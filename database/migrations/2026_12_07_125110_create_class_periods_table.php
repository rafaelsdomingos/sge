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
        Schema::create('class_periods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_class_id')->constrained()->cascadeOnDelete();
            $table->foreignId('program_cycle_id')->nullable()->constrained()->nullOnDelete(); // ciclo que este período realiza
            $table->unsignedSmallInteger('number');
            $table->string('name')->nullable();        // 2027 (1º ano), Semana 3
            $table->date('starts_on');
            $table->date('ends_on');
            $table->unique(['school_class_id', 'number']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('class_periods');
    }
};
