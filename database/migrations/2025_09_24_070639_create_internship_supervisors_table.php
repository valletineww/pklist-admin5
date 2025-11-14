<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('internship_supervisors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('internship_id')->constrained('internships')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users');
            $table->enum('role', ['PL', 'DOSEN']);
            $table->timestamps();
            
            $table->unique(['internship_id', 'user_id', 'role']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('internship_supervisors');
    }
};