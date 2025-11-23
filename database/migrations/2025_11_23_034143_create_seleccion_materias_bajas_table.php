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
        Schema::create('seleccion_materias_bajas', function (Blueprint $table)
        {
            $table->id();
            $table->string("no_de_control",20);
            $table->char('periodo', 10);
            $table->char('materias', 10);
            $table->char('grupo', 11);
            $table->char('repeticion', 1)->nullable();
            $table->char('nopresento', 1)->nullable();
            $table->char('status_seleccion', 1)->nullable();
            $table->datetime('fecha_hora_seleccion');
            $table->string('calificacion', 30)->nullable();
            $table->char('tipo_evaluacion', 10)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('seleccion_materias_bajas');
    }
};
