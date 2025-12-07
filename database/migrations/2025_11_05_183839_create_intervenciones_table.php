<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    public function up(): void {
        Schema::create('intervenciones', function (Blueprint $table) {

            // PRIMARY KEY
            $table->increments('id_int');   // Coincide con tu modelo
            // FOREIGN KEYS
            $table->unsignedInteger('peticion_id');
            $table->unsignedInteger('responsable_id');

            // CAMPOS PRINCIPALES
            $table->string('prestacion', 255);
            $table->text('informe')->nullable();
            $table->date('fecha_intervencion')->nullable();
            $table->string('hora_intervencion', 10)->nullable();
            $table->boolean('requiere_cura')->default(false);
            $table->date('proxima_revision')->nullable();

            // RELACIONES
            $table->foreign('peticion_id')
                    ->references('id_pet')->on('peticiones')
                    ->onDelete('cascade');

            $table->foreign('responsable_id')
                    ->references('id_emple')->on('empleados')
                    ->onDelete('cascade');
        });
    }

    public function down(): void {
        Schema::dropIfExists('intervenciones');
    }
};
