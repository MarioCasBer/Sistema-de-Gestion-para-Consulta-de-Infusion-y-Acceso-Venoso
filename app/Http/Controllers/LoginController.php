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
        $request->validate([
            'usuario' => 'required',
            'password' => 'required'
        ]);

        //Buscar en la BD por login
        $empleado = Empleado::where('login', $request->usuario)->first();

        if (!$empleado) {
            return back()->withErrors(['usuario' => 'Usuario no encontrado']);
        }

        //Comprobación de contraseña (sin cifrar)
        if ($empleado->password !== $request->password) {
            return back()->withErrors(['password' => 'Contraseña incorrecta']);
        }

        //Guardar info mínima en sesión
        session([
            'empleado_id' => $empleado->id_emple,
            'rol' => $empleado->rol,
            'nombre' => $empleado->nombre,
        ]);

        //Redirigir según rol del empleado
        if ($empleado->rol === 'enfermero') {
            return redirect()->route('agenda.index');
        }

        if ($empleado->rol === 'médico') {
            return redirect()->route('peticiones.create');
        }

        //Otros roles
        return redirect()->route('empleados.index');
    }
}
