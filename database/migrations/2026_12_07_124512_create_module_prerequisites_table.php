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
        Schema::create('module_prerequisites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('curriculum_module_id')->constrained()->cascadeOnDelete();
            $table->foreignId('required_module_id')->constrained('curriculum_modules')->cascadeOnDelete();
            $table->string('type')->default('prerequisite'); // prerequisite|corequisite
            $table->unique(['curriculum_module_id', 'required_module_id'], 'prereq_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('module_prerequisites');
    }
};
