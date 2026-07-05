<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('supervisors', function (Blueprint $table) {
            $table->id();
            $table->string('supervisorID', 10)->unique();
            $table->string('username', 50);
            $table->string('password', 255);
            $table->string('fullName', 100);
            $table->string('email', 100)->nullable();
            $table->string('phoneNumber', 15)->nullable();
            $table->string('position', 50)->nullable();
            $table->string('profilePicture', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('supervisors');
    }
};