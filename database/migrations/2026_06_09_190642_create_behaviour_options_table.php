<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('behaviour_options', function (Blueprint $table) {
            $table->id();
            $table->string('behaviourType', 50);
            $table->enum('severityLevel', ['Low', 'Medium', 'High'])->default('Medium');
            $table->string('applicableFor', 50)->nullable();
            $table->boolean('isActive')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('behaviour_options');
    }
};