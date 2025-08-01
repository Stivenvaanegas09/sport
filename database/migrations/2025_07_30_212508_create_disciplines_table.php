<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('disciplines', function (Blueprint $table) {
            $table->id();
            $table->foreignId('escuela')->constrained('schools', 'escuelas_id')->onDelete('cascade');
            $table->foreignId('entrenador')->constrained('trainers', 'entrenador_id')->onDelete('cascade');
            $table->integer('deportistas');
            $table->integer('categoria');
            $table->string('nivel');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disciplines');
    }
};
