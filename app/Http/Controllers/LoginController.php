<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Empleado;

class LoginController extends Controller {

//Mostrar el formulario
    public function index() {
        return view('login.index');
    }

//Autentificar el usuario
    public function autentificar(Request $request) {
        $rol = $request->input('rol');

        if ($rol === 'enfermero')
            return redirect()->route('agenda.index');
        if ($rol === 'medico')
            return redirect()->route('peticiones.create');
        if ($rol === 'otro') {
            return redirect()->route('empleados.index');
        }
    }    
}
