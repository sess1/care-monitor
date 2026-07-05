<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->string('teacherID', 10)->unique();
            $table->string('username', 50);
            $table->string('password', 255);
            $table->string('fullName', 100);
            $table->string('email', 100)->nullable();
            $table->string('phoneNumber', 15)->nullable();
            $table->string('department', 50)->nullable();
            $table->string('profilePicture', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};