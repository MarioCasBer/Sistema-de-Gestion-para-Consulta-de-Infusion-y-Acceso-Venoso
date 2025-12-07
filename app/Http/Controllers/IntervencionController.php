<?php

namespace App\Http\Controllers;

use App\Models\Intervencion;
use App\Models\Peticion;
use App\Models\Empleado;
use Illuminate\Http\Request;
use Carbon\Carbon;
use DB;

class IntervencionController extends Controller {

    /**
     * Display a listing of the resource.
     */
    public function index() {
        $intervenciones = Intervencion::with(['peticion.paciente', 'responsable'])
                ->orderByDesc('fecha_intervencion')
                ->orderByDesc('hora_intervencion')
                ->get();

        return view('intervenciones.index', compact('intervenciones'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Peticion $peticion) {
        // Cargar relaciones necesarias
        $peticion->load('paciente', 'peticionario');

        $empleados = Empleado::orderBy('id_emple')->get();

        // Vista con el formulario
        //return view('intervenciones.create', compact('peticion', 'empleados'));
        return view('intervenciones.create', [
            'peticion' => $peticion,
            'empleados' => $empleados
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request) {
        $validated = $request->validate([
            'peticion_id' => 'required|integer|exists:peticiones,id_pet',
            'responsable_id' => 'required|integer|exists:empleados,id_emple',
            'prestacion' => 'required|string|max:255',
            'informe' => 'nullable|string',
            'fecha_intervencion' => 'nullable|date',
            'hora_intervencion' => 'nullable',
            'requiere_cura' => 'nullable|boolean',
            'proxima_revision' => 'nullable|date',
            'estado_peticion' => 'nullable|string',
        ]);

        $intervencion = Intervencion::create([
            'peticion_id' => $validated['peticion_id'],
            'responsable_id' => $validated['responsable_id'],
            'prestacion' => $validated['prestacion'],
            'informe' => $validated['informe'] ?? null,
            'fecha_intervencion' => $validated['fecha_intervencion'] ?? \Carbon\Carbon::today()->format('Y-m-d'),
            'hora_intervencion' => $validated['hora_intervencion'] ?? \Carbon\Carbon::now()->format('H:i'),
            'requiere_cura' => isset($validated['requiere_cura']) && $validated['requiere_cura'] ? 1 : 0,
            'proxima_revision' => $validated['proxima_revision'] ?? null
        ]);

        //dd($intervencion); // ver si se guarda y tiene ID
        
        // --- Actualizar estado de la petición ---
        $peticion = Peticion::find($validated['peticion_id']);

        if ($peticion) {
            // Si el usuario seleccionó un estado nuevo:
            if (!empty($validated['estado_peticion'])) {
                $peticion->estado = $validated['estado_peticion'];
            }

            // Si hay próxima revisión, la guardamos como fecha_agenda
            if (!empty($validated['proxima_revision'])) {
                $peticion->fecha_agenda = $validated['proxima_revision'];
            }

            $peticion->save();
        }


        return redirect()->route('agenda.index')->with('success', 'Intervención registrada correctamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id) {
        $intervencion = Intervencion::with(['peticion.paciente', 'peticion.peticionario', 'responsable'])
                ->findOrFail($id);

        return view('intervenciones.show', compact('intervencion'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $id) {
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update() {
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy() {
        
    }
}
