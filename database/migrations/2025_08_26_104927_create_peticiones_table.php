<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {

    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::create('peticiones', function (Blueprint $table) {
            $table->id('id_pet');
            $table->date('fecha_pet')->default(DB::raw('CURRENT_DATE'));
            $table->time('hora_pet')->default(DB::raw('CURRENT_TIME'));
            $table->string('paciente_nhc');
            $table->unsignedBigInteger('peticionario_id');
            $table->foreign('peticionario_id')
                    ->references('id_emple')
                    ->on('empleados')
                    ->onDelete('cascade');
            $table->string('tipo_via');
            $table->string('prioridad')->default('normal');
            $table->string('estado'); // pendiente, aceptada, citada, realizada, cancelada
            $table->string('motivo_pet');
            $table->string('observaciones')->nullable();
            $table->date('fecha_agenda')->nullable();
            $table->time('hora_agenda')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::dropIfExists('peticiones');
    }
};
