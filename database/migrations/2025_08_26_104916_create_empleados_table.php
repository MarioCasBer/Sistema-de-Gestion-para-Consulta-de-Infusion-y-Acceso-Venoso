<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('empleados', function (Blueprint $table) {
            $table->bigIncrements('id_emple');
            $table->string('nombre');
            $table->string('apellidos');
            $table->string('rol');
            $table->string('servicio');
            $table->string('telefono', 15);
            $table->string('email')->unique();
            $table->string('login')->unique();
            $table->string('password');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('empleados');
    }
};
