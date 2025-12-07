<?php

namespace App\Http\Controllers;

use App\Models\Paciente;
use Illuminate\Http\Request;

class PacienteController extends Controller {

    /**
     * Display a listing of the resource.
     */
    public function index() {
        $pacientes = Paciente::all();
        return view('pacientes.index', compact('pacientes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {
        return view('pacientes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {
        $validated = $request->validate([
            'nhc' => 'required|string|unique:pacientes,nhc',
            'nombre' => 'required|string',
            'apellidos' => 'required|string',
            'dni' => 'required|string|unique:pacientes,dni',
            'fecha_nac' => 'required|date',
            'direccion' => 'required|string',
            'telefono1' => 'required|string',
            'telefono2' => 'nullable|string',
            'cama' => 'nullable|string'
        ]);

        Paciente::create($validated);

        return redirect()
                        ->route('pacientes.index')
                        ->with('success', 'Paciente creado correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $nhc) {
        $paciente = Paciente::findOrFail($nhc);
        return view('pacientes.show', compact('paciente'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $nhc) {
        $paciente = Paciente::findOrFail($nhc);
        return view('pacientes.edit', compact('paciente'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $nhc) {
        $paciente = Paciente::findOrFail($nhc);

        $validated = $request->validate([
            'nhc' => 'required|string|unique:pacientes,nhc,' . $paciente->nhc . ',nhc',
            'nombre' => 'required|string',
            'apellidos' => 'required|string',
            'dni' => 'required|string|unique:pacientes,dni,' . $paciente->nhc . ',nhc',
            'fecha_nac' => 'required|date',
            'direccion' => 'required|string',
            'telefono1' => 'required|string',
            'telefono2' => 'nullable|string',
            'cama' => 'nullable|string'
        ]);

        $paciente->update($validated);

        return redirect()
                        ->route('pacientes.index')
                        ->with('success', 'Paciente actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $nhc) {
        try {
            $paciente = Paciente::findOrFail($nhc);
            $paciente->delete();
            return redirect()->route('pacientes.index')->with('success', 'Paciente eliminado correctamente');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->route('pacientes.index')->with('error', 'Paciente no encontrado');
        }
    }
}
