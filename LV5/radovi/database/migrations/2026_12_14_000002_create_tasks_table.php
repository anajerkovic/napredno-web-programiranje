<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // nastavnik koji je dodao rad
            $table->string('naziv_rada');
            $table->string('naziv_rada_en');
            $table->text('zadatak_rada');
            $table->string('tip_studija'); // strucni, preddiplomski, diplomski
            // student kojeg je nastavnik prihvatio (null dok nije prihvaćen nitko)
            $table->foreignId('accepted_student_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};