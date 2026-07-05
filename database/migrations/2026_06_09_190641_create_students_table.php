<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('studentID', 10)->unique();
            $table->string('name', 100);
            $table->integer('age')->nullable();
            $table->date('dateOfBirth')->nullable();
            $table->enum('specialNeedType', ['Dyslexia', 'Autism', 'ADHD', 'Slow Learner'])->nullable();
            $table->enum('severityLevel', ['Mild', 'Moderate', 'Severe'])->nullable();
            $table->string('teacherID', 10)->nullable();
            $table->string('parentID', 10)->nullable();
            $table->date('enrollmentDate')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};