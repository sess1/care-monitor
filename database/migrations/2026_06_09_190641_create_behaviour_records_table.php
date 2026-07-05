<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('behaviour_records', function (Blueprint $table) {
            $table->id();
            $table->string('studentID', 10);
            $table->string('teacherID', 10);
            $table->string('behaviourType', 50);
            $table->enum('severity', ['High', 'Medium', 'Low']);
            $table->text('description')->nullable();
            $table->date('date');
            $table->time('time')->nullable();
            $table->boolean('isUnusual')->default(false);
            $table->enum('status', ['PENDING', 'APPROVED', 'REJECTED'])->default('PENDING');
            $table->string('approvedBy', 10)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('behaviour_records');
    }
};