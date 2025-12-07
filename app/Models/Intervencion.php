<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Intervencion extends Model {

    protected $table = 'intervenciones';
    protected $primaryKey = 'id_int';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $fillable = [
        'peticion_id',
        'responsable_id',
        'prestacion',
        'informe',
        'fecha_intervencion',
        'hora_intervencion',
        'estado',
        'requiere_cura',
        'proxima_revision',
    ];
    public $timestamps = false;

    public function peticion() {
        return $this->belongsTo(Peticion::class, 'peticion_id', 'id_pet');
    }

    public function responsable() {
        return $this->belongsTo(Empleado::class, 'responsable_id', 'id_emple');
    }
}
