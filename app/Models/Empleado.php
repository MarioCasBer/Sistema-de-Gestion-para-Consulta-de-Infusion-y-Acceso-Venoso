<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Empleado extends Model {

    protected $table = 'empleados';
    protected $primaryKey = 'id_emple';
    public $incrementing = true;
    protected $keyType = 'int';
    protected $fillable = ['nombre', 'apellidos', 'rol', 'servicio', 'telefono', 'email', 'login', 'password'];
    public $timestamps = true;

    public function peticiones() {
        return $this->hasMany(Peticion::class, 'peticionario_id', 'id_emple');
    }

    public function nombreCompleto() {
        return $this->apellidos . ', ' . $this->nombre;
    }
}
