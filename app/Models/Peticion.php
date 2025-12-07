<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peticion extends Model {

    protected $table = 'peticiones';
    protected $primaryKey = 'id_pet';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $fillable = [
        'fecha_pet',
        'hora_pet',
        'paciente_nhc',
        'peticionario_id',
        'tipo_via',
        'prioridad',
        'estado',
        'motivo_pet',
        'observaciones',
    ];
    
    public $timestamps = true;

    //Relación con el paciente
    public function paciente() {
        return $this->belongsTo(Paciente::class, 'paciente_nhc', 'nhc');
    }

    //Relación con el empleado que solicita la petición
    public function peticionario() {
        return $this->belongsTo(Empleado::class, 'peticionario_id', 'id_emple');
    }

    //Relación con intervenciones
    public function intervenciones() {
        return $this->hasMany(Intervencion::class, 'peticion_id', 'id_pet');
    }

    public function ultimaIntervencion() {
        return $this->hasOne(Intervencion::class, 'peticion_id', 'id_pet')->latestOfMany('id_int');
    }
}
