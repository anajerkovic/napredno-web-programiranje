<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prijave', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // student
            $table->unsignedTinyInteger('prioritet'); // 1 do 5
            $table->timestamps();

            $table->unique(['task_id', 'user_id']);   // jedna prijava po radu
            $table->unique(['user_id', 'prioritet']); // svaki prioritet samo jednom po studentu (max 5 prijava)
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prijave');
    }
};