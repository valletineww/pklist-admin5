<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('approvals', function (Blueprint $table) {
            $table->id();
            $table->string('entity_type'); // 'logbook' | 'week_recap'
            $table->unsignedBigInteger('entity_id');
            $table->foreignId('approver_user_id')->constrained('users');
            $table->enum('role', ['PL', 'DOSEN']);
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->string('note', 500)->nullable();
            $table->timestamps();
            
            $table->index(['entity_type', 'entity_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('approvals');
    }
};