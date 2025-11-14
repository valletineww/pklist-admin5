<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('logbooks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('internship_id')->constrained('internships')->cascadeOnDelete();
            $table->date('date');
            $table->string('summary', 500);
            $table->string('attachment_url')->nullable();
            $table->timestamps();
            
            $table->unique(['internship_id', 'date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('logbooks');
    }
};