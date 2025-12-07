<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('pacientes', function (Blueprint $table) {
            $table->string('nhc')->primary();
            $table->string('nombre');
            $table->string('apellidos');
            $table->string('dni');
            $table->date('fecha_nac');
            $table->string('direccion');
            $table->string('telefono1');
            $table->string('telefono2')->nullable();
            $table->string('cama')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('pacientes');
    }
};
