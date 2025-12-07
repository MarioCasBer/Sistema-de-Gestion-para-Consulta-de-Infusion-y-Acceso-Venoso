<?php

namespace App\Http\Controllers;

use App\Models\Empleado;
use Illuminate\Http\Request;

class EmpleadoController extends Controller {
    /**
     * Display a listing of the resource.
     */
    public function index() {
        $empleados = Empleado::all();
        return view('empleados.index', compact('empleados'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {
        return view('empleados.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {
        $validated = $request->validate([
            'nombre'   => 'required|string',
            'apellidos'=> 'required|string',
            'rol'      => 'required|string',
            'servicio' => 'required|string',
            'telefono' => 'required|string',
            'email'    => 'required|email|unique:empleados,email',
            'login'    => 'required|string|unique:empleados,login',
            'password' => 'required|string',
        ]);

        Empleado::create($validated);

        return redirect()
            ->route('empleados.index')
            ->with('success', 'Empleado creado correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(int $id) {
        $empleado = Empleado::findOrFail($id);
        return view('empleados.show', compact('empleado'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id) {
        $empleado = Empleado::findOrFail($id);
        return view('empleados.edit', compact('empleado'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $id) {
        $empleado = Empleado::findOrFail($id);

        $validated = $request->validate([
            'nombre'   => 'required|string',
            'apellidos'=> 'required|string',
            'rol'      => 'required|string',
            'servicio' => 'required|string',
            'telefono' => 'required|string',
            'email'    => 'required|email|unique:empleados,email,' . $empleado->id_emple . ',id_emple',
            'login'    => 'required|string|unique:empleados,login,' . $empleado->id_emple . ',id_emple',
            'password' => 'required|string',
        ]);

        $empleado->update($validated);

        return redirect()
            ->route('empleados.index')
            ->with('success', 'Empleado actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id) {
        try {
            $empleado = Empleado::findOrFail($id);
            $empleado->delete();

            return redirect()
                ->route('empleados.index')
                ->with('success', 'Empleado eliminado correctamente');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()
                ->route('empleados.index')
                ->with('error', 'Empleado no encontrado');
        }
    }
}
