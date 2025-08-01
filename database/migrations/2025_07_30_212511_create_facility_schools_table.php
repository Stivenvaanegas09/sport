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
        Schema::create('facility_schools', function (Blueprint $table) {
            $table->id();
            $table->foreignId('alumno_suscrito')->constrained('subscribed_students', 'alumno_id')->onDelete('cascade');
            $table->foreignId('instalacion')->constrained('facilities', 'instalacion_id')->onDelete('cascade');
            $table->foreignId('escuela_depo')->constrained('schools', 'escuelas_id')->onDelete('cascade');
            $table->foreignId('categorias')->constrained('categories', 'categoria_id')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('facility_schools');
    }
};
