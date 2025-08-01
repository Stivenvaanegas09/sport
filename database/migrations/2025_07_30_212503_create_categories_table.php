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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('entrenador_id')->constrained('trainers', 'entrenador_id')->onDelete('cascade');
            $table->time('horario_inicio');
            $table->time('horario_fin');
            $table->string('dias_semana');
            $table->foreignId('instalacion_id')->constrained('facilities', 'instalacion_id')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
