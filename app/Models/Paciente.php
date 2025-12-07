<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paciente extends Model {

    protected $table = 'pacientes';
    protected $primaryKey = 'nhc';
    public $incrementing = false;  //NHC no es autoincremental
    protected $keyType = 'string';
    protected $fillable = ['nhc', 'nombre', 'apellidos', 'dni', 'fecha_nac', 'direccion', 'telefono1', 'telefono2', 'cama'];
    public $timestamps = true;

    public function peticiones() {
        return $this->hasMany(Peticion::class, 'paciente_nhc', 'nhc');
    }

    public function intervenciones() {
        // Ajuste: se usa paciente_nhc en Peticion y peticion_id en Intervencion
        return $this->hasManyThrough(
            Intervencion::class, // modelo final
            Peticion::class, // modelo intermedio
            'paciente_nhc', // clave foránea en Peticion que apunta a Paciente
            'peticion_id', // clave foránea en Intervencion que apunta a Peticion
            'nhc', // clave local Paciente
            'id_pet'                 // clave local Peticion
        )->with(['responsable', 'peticion.peticionario']); // eager load
    }
}
